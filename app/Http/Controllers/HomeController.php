<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Panggilan;
use Illuminate\Support\Facades\DB;
use App\Helpers\MachineLearningHelper;

class HomeController extends Controller
{
    public function welcome()
    {
        // Ambil data terakhir
        $data = Panggilan::latest()->first();

        if (!$data) {
            return view('welcome', [
                'prediksiKNN' => 'Tidak ada data',
                'prediksiNaive' => 'Tidak ada data',
                'frekuensiPelapor' => 0,
                'labelPelapor' => [],
                'dataFrekuensi' => [],
                'data' => null
            ]);
        }

        // Prediksi kategori
        $jumlah = (int) $data->jumlah_panggilan;
        $prediksiKNN = MachineLearningHelper::predictKategori($jumlah, 'knn');
        $prediksiNaive = MachineLearningHelper::predictKategori($jumlah, 'naive');

        // Hitung frekuensi pelapor terakhir
        $nomor = $data->nomor_telepon;
        $frekuensiPelapor = Panggilan::where('nomor_telepon', $nomor)->count();

        // Hitung total prank & pengaduan
        $jumlahPrank = Panggilan::where('kategori', 'Prank')->count();
        $jumlahPengaduan = Panggilan::where('kategori', 'Pengaduan')->count();

        // Data tren bulanan
        $monthlyData = DB::table('panggilan')
            ->select(DB::raw('MONTH(waktu_laporan) as bulan'), 'kategori', DB::raw('count(*) as jumlah'))
            ->groupBy('bulan', 'kategori')
            ->orderBy('bulan')
            ->get();

        $bulanList = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des'
        ];

        $dataPrankBulanan = array_fill(1, 12, 0);
        $dataPengaduanBulanan = array_fill(1, 12, 0);

        foreach ($monthlyData as $item) {
            if ($item->kategori === 'Prank') {
                $dataPrankBulanan[(int)$item->bulan] = $item->jumlah;
            } elseif ($item->kategori === 'Pengaduan') {
                $dataPengaduanBulanan[(int)$item->bulan] = $item->jumlah;
            }
        }

        $labels = array_values($bulanList);
        $dataPrank = array_values($dataPrankBulanan);
        $dataPengaduan = array_values($dataPengaduanBulanan);

        // ===== Tambahan: Frekuensi Semua Pelapor =====
        $semuaPelapor = Panggilan::select('nomor_telepon', DB::raw('count(*) as total'))
            ->groupBy('nomor_telepon')
            ->orderByDesc('total')
            ->get();

        $labelPelapor = [];
        $dataFrekuensi = [];

        foreach ($semuaPelapor as $pelapor) {
            $labelPelapor[] = '****' . substr($pelapor->nomor_telepon, -4); // disamarkan
            $dataFrekuensi[] = $pelapor->total;
        }

        return view('welcome', compact(
            'data',
            'prediksiKNN',
            'prediksiNaive',
            'frekuensiPelapor',
            'jumlahPrank',
            'jumlahPengaduan',
            'labels',
            'dataPrank',
            'dataPengaduan',
            'labelPelapor',
            'dataFrekuensi'
        ));
    }
}
