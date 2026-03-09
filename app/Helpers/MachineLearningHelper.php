<?php

namespace App\Helpers;

use App\Models\Panggilan;
use Phpml\Classification\KNearestNeighbors;
use Phpml\Classification\NaiveBayes;
use Phpml\Classification\DecisionTree;
use Phpml\Metric\Accuracy;
use Phpml\CrossValidation\RandomSplit;
use Phpml\Dataset\ArrayDataset;

class MachineLearningHelper
{
    /**
     * @param int $jumlah
     * @param string $nomor
     * @param string $metode 'knn' | 'naive' | 'decisiontree'
     * @return string
     */
    public static function predictKategori(int $jumlah, string $nomor, string $metode = 'decisiontree'): string
    {
        // Optmize: Get only required columns
        $data = Panggilan::whereIn('kategori', ['Prank', 'Pengaduan'])
            ->select('nomor_telepon', 'jumlah_panggilan', 'kategori')
            ->get();

        if ($data->count() < 2) {
            return 'Data training tidak cukup';
        }

        // Optimize: Calculate all frequencies at once using countBy
        $frekuensiNomor = $data->countBy('nomor_telepon')->toArray();

        $samples = [];
        $labels = [];

        foreach ($data as $row) {
            $freq = $frekuensiNomor[$row->nomor_telepon] ?? 1;

            $samples[] = [
                (int) $row->jumlah_panggilan,
                (int) $freq
            ];
            $labels[] = $row->kategori;
        }

        // Handle case where only one distinct label exists (prevent algorithm splitting errors)
        $uniqueLabels = array_unique($labels);
        if (count($uniqueLabels) === 1) {
            return array_values($uniqueLabels)[0];
        }

        try {
            $classifier = match (strtolower($metode)) {
                'naive' => new NaiveBayes(),
                'knn' => new KNearestNeighbors(3),
                default => new DecisionTree(),
            };

            // Hitung frekuensi pelapor untuk input saat ini, dipfilter hanya kategori yang relevan
            $freqCurrent = Panggilan::where('nomor_telepon', $nomor)
                ->whereIn('kategori', ['Prank', 'Pengaduan'])
                ->count();

            $classifier->train($samples, $labels);

            $result = $classifier->predict([
                [
                    intval($jumlah),
                    intval($freqCurrent)
                ]
            ]);

            return is_array($result) ? (string) ($result[0] ?? 'Gagal: Kosong') : (string) $result;
        } catch (\Throwable $e) {
            return 'Gagal Prediksi: ' . $e->getMessage();
        }
    }

    public static function evaluateDecisionTree(): array
    {
        // Optmize: Get only required columns
        $data = Panggilan::whereIn('kategori', ['Prank', 'Pengaduan'])
            ->select('nomor_telepon', 'jumlah_panggilan', 'kategori')
            ->get();

        if ($data->count() < 5) {
            return [
                'akurasi' => 0,
                'benar' => 0,
                'salah' => 0,
            ];
        }

        // Optimize: Calculate all frequencies at once using countBy
        $frekuensiNomor = $data->countBy('nomor_telepon')->toArray();

        $samples = [];
        $labels = [];

        foreach ($data as $row) {
            $freq = $frekuensiNomor[$row->nomor_telepon] ?? 1;

            $samples[] = [
                (int) $row->jumlah_panggilan,
                (int) $freq
            ];
            $labels[] = $row->kategori;
        }

        // Handle case where only one distinct label exists
        // RandomSplit & Accuracy validation will behave unexpectedly otherwise
        $uniqueLabels = array_unique($labels);
        if (count($uniqueLabels) === 1) {
            return [
                'akurasi' => 1.0,
                'benar' => count($labels),
                'salah' => 0,
            ];
        }

        // Optimize: Use RandomSplit for unbiased evaluation
        $dataset = new ArrayDataset($samples, $labels);
        // Split 80% training, 20% testing randomly
        $split = new RandomSplit($dataset, 0.2);

        // Train & Predict
        $classifier = new DecisionTree();
        $classifier->train($split->getTrainSamples(), $split->getTrainLabels());

        $predicted = $classifier->predict($split->getTestSamples());
        $testLabels = $split->getTestLabels();

        // Hitung akurasi
        $akurasi = Accuracy::score($testLabels, $predicted);
        $benar = 0;
        $salah = 0;

        foreach ($testLabels as $i => $label) {
            if ($predicted[$i] === $label) {
                $benar++;
            } else {
                $salah++;
            }
        }

        return [
            'akurasi' => $akurasi,
            'benar' => $benar,
            'salah' => $salah
        ];
    }

    public static function predictDistribusiDecisionTree(): array
    {
        // Optmize: Get only required columns
        $data = Panggilan::whereIn('kategori', ['Prank', 'Pengaduan'])
            ->select('nomor_telepon', 'jumlah_panggilan', 'kategori')
            ->get();

        if ($data->count() < 2) {
            return ['Prank' => 0, 'Pengaduan' => 0];
        }

        // Optimize: Calculate all frequencies at once
        $frekuensiNomor = $data->countBy('nomor_telepon')->toArray();

        $samples = [];
        $labels = [];

        foreach ($data as $row) {
            $freq = $frekuensiNomor[$row->nomor_telepon] ?? 1;
            $samples[] = [(int) $row->jumlah_panggilan, (int) $freq];
            $labels[] = $row->kategori;
        }

        // Handle case where only one distinct label exists
        $uniqueLabels = array_unique($labels);
        if (count($uniqueLabels) === 1) {
            $label = array_values($uniqueLabels)[0];
            return [
                'Prank' => $label === 'Prank' ? count($samples) : 0,
                'Pengaduan' => $label === 'Pengaduan' ? count($samples) : 0
            ];
        }

        $classifier = new DecisionTree();

        $classifier->train($samples, $labels);

        $predicted = ['Prank' => 0, 'Pengaduan' => 0];

        foreach ($samples as $sample) {
            $prediction = $classifier->predict([$sample]);
            $hasil = is_array($prediction) ? ($prediction[0] ?? 'X') : $prediction;

            if (isset($predicted[$hasil])) {
                $predicted[$hasil]++;
            }
        }

        return $predicted;
    }
}
