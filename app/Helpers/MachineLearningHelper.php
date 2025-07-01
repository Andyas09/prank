<?php

namespace App\Helpers;

use App\Models\Panggilan;
use Phpml\Classification\KNearestNeighbors;
use Phpml\Classification\NaiveBayes;
use Phpml\Exception\InvalidArgumentException;
use Phpml\Classification\DecisionTree;
use Phpml\Metric\Accuracy;

class MachineLearningHelper
{
    /**
     * @param int $jumlah
     * @param string $metode 'knn' | 'naive'
     * @return string
     */
    public static function predictKategori(int $jumlah, string $metode = 'knn'): string
    {
        $data = Panggilan::whereIn('kategori', ['Prank', 'Pengaduan'])->get();

        if ($data->count() < 2) {
            return 'Data training tidak cukup';
        }

        $samples = [];
        $labels = [];

        foreach ($data as $row) {
            // Hitung frekuensi pelapor berdasarkan nomor telepon
            $freq = Panggilan::where('nomor_telepon', $row->nomor_telepon)->count();

            // Gunakan jumlah_panggilan dan frekuensi pelapor sebagai fitur
            $samples[] = [
                (int) $row->jumlah_panggilan,
                (int) $freq
            ];
            $labels[] = $row->kategori;
        }

        try {
            $classifier = match (strtolower($metode)) {
                'naive' => new NaiveBayes(),
                default => new KNearestNeighbors(3),
            };

            // Hitung frekuensi pelapor untuk input saat ini
            $lastCaller = Panggilan::latest()->first()->nomor_telepon ?? '';
            $freqCurrent = Panggilan::where('nomor_telepon', $lastCaller)->count();

            $classifier->train($samples, $labels);

            $result = $classifier->predict([[
                intval($jumlah),
                intval($freqCurrent)
            ]]);

            return is_array($result) ? (string) ($result[0] ?? 'Gagal: Kosong') : (string) $result;
        } catch (\Throwable $e) {
            return 'Gagal Prediksi: ' . $e->getMessage();
        }
    }

    // public static function evaluateNaiveBayes(): array
    // {
    //     $data = Panggilan::whereIn('kategori', ['Prank', 'Pengaduan'])->get();

    //     if ($data->count() < 5) {
    //         return ['akurasi' => 0, 'total' => 0, 'benar' => 0];
    //     }

    //     $samples = [];
    //     $labels = [];

    //     foreach ($data as $row) {
    //         $freq = Panggilan::where('nomor_telepon', $row->nomor_telepon)->count();
    //         $samples[] = [(int) $row->jumlah_panggilan, (int) $freq];
    //         $labels[] = $row->kategori;
    //     }

    //     $total = count($samples);
    //     $correct = 0;

    //     $classifier = new NaiveBayes();
    //     $classifier->train($samples, $labels);

    //     foreach ($samples as $i => $sample) {
    //         $predicted = $classifier->predict([$sample]);
    //         if (is_array($predicted)) $predicted = $predicted[0] ?? 'X';

    //         if ($predicted === $labels[$i]) {
    //             $correct++;
    //         }
    //     }

    //     $accuracy = round(($correct / $total) * 100, 2);

    //     return ['akurasi' => $accuracy, 'total' => $total, 'benar' => $correct];
    // }

    public static function evaluateDecisionTree(): array
    {
        $data = Panggilan::whereIn('kategori', ['Prank', 'Pengaduan'])->get();

        if ($data->count() < 5) {
            return [
                'akurasi' => 0,
                'benar' => 0,
                'salah' => 0,
            ];
        }

        $samples = [];
        $labels = [];

        foreach ($data as $row) {
            $freq = Panggilan::where('nomor_telepon', $row->nomor_telepon)->count();

            $samples[] = [
                (int) $row->jumlah_panggilan,
                (int) $freq
            ];
            $labels[] = $row->kategori;
        }

        // Split 80% training, 20% testing
        $splitIndex = (int) round(count($samples) * 0.8);
        $trainSamples = array_slice($samples, 0, $splitIndex);
        $trainLabels = array_slice($labels, 0, $splitIndex);
        $testSamples = array_slice($samples, $splitIndex);
        $testLabels = array_slice($labels, $splitIndex);

        // Train & Predict
        $classifier = new DecisionTree();
        $classifier->train($trainSamples, $trainLabels);

        $predicted = $classifier->predict($testSamples);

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
        $data = Panggilan::whereIn('kategori', ['Prank', 'Pengaduan'])->get();

        if ($data->count() < 2) {
            return ['Prank' => 0, 'Pengaduan' => 0];
        }

        $samples = [];
        $labels = [];

        foreach ($data as $row) {
            $freq = Panggilan::where('nomor_telepon', $row->nomor_telepon)->count();
            $samples[] = [(int) $row->jumlah_panggilan, (int) $freq];
            $labels[] = $row->kategori;
        }

        $classifier = new \Phpml\Classification\DecisionTree();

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
