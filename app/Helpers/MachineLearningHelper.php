<?php

namespace App\Helpers;

use App\Models\Panggilan;
use Phpml\Classification\KNearestNeighbors;
use Phpml\Classification\NaiveBayes;
use Phpml\Exception\InvalidArgumentException;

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
}
