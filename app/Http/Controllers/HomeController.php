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
        // Ranking pelapor prank terbanyak
        $rankingPrank = Panggilan::select(
            'nomor_telepon',
            DB::raw('SUM(jumlah_panggilan) as total'),
            DB::raw('MAX(waktu_laporan) as latest_waktu'),
            DB::raw('MAX(nama_pelapor) as nama_terakhir'),
            DB::raw('MAX(kategori) as kategori')
        )
            ->where('kategori', 'Prank')
            ->groupBy('nomor_telepon')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $data = Panggilan::latest()->first();

        if (!$data) {
            return view('welcome', [
                'prediksiKNN' => 'Tidak ada data',
                'frekuensiPelapor' => 0,
                'labelPelapor' => [],
                'dataFrekuensi' => [],
                'data' => null,
                'rankingPrank' => collect(), // ← kosong tapi terdefinisi
                'periode' => 'Tidak Ada Data',
                'labels' => [],
                'dataPrank' => [],
                'dataPengaduan' => [],
                'labelsJam' => [],
                'dataJam' => [],
                'benarDecisionTree' => 0,
                'salahDecisionTree' => 0,
                'akurasiDecisionTree' => 0,
                'jumlahPrediksiPrank' => 0,
                'jumlahPrediksiPengaduan' => 0,
                'totalPanggilan' => 0,
                'jumlahPrank' => 0,
                'jumlahPengaduan' => 0,
                'jumlahInformasi' => 0,
            ]);
        }


        $jumlah = (int) $data->jumlah_panggilan;
        $prediksiKNN = MachineLearningHelper::predictKategori($jumlah, 'knn');

        $nomor = $data->nomor_telepon;
        $frekuensiPelapor = Panggilan::where('nomor_telepon', $nomor)->count();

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

        // Semua pelapor untuk chart frekuensi pelapor
        $semuaPelapor = Panggilan::select('nomor_telepon', DB::raw('count(*) as total'))
            ->groupBy('nomor_telepon')
            ->orderByDesc('total')
            ->get();

        $labelPelapor = [];
        $dataFrekuensi = [];

        foreach ($semuaPelapor as $pelapor) {
            $labelPelapor[] = '****' . substr($pelapor->nomor_telepon, -4);
            $dataFrekuensi[] = $pelapor->total;
        }

        // Waktu rawan
        $waktuRawan = DB::table('panggilan')
            ->select(DB::raw('HOUR(waktu_laporan) as jam'), DB::raw('count(*) as total'))
            ->groupBy('jam')
            ->orderBy('jam')
            ->get();

        $labelsJam = [];
        $dataJam = [];

        foreach ($waktuRawan as $item) {
            $labelsJam[] = str_pad($item->jam, 2, '0', STR_PAD_LEFT) . ':00';
            $dataJam[] = $item->total;
        }

        // ===== Evaluasi Decision Tree =====
        $evaluasiDecisionTree = MachineLearningHelper::evaluateDecisionTree();
        $benarDecisionTree = $evaluasiDecisionTree['benar'];
        $salahDecisionTree = $evaluasiDecisionTree['salah'];
        $akurasiDecisionTree = $evaluasiDecisionTree['akurasi'];

        // ===== Distribusi Kategori Hasil Prediksi Decision Tree =====
        $distribusiPrediksi = MachineLearningHelper::predictDistribusiDecisionTree();
        $jumlahPrediksiPrank = $distribusiPrediksi['Prank'];
        $jumlahPrediksiPengaduan = $distribusiPrediksi['Pengaduan'];

        $totalPanggilan = Panggilan::count();
        $jumlahPrank = Panggilan::where('kategori', 'Prank')->count();
        $jumlahPengaduan = Panggilan::where('kategori', 'Pengaduan')->count();
        $jumlahInformasi = Panggilan::where('kategori', 'Informasi')->count();

        $latest = Panggilan::orderByDesc('waktu_laporan')->first();

        $periode = $latest
            ? \Carbon\Carbon::parse($latest->waktu_laporan)->translatedFormat('F Y') // contoh: Juli 2025
            : 'Tidak Ada Data';


        return view('welcome', compact(
            'data',
            'frekuensiPelapor',
            'labels',
            'dataPrank',
            'dataPengaduan',
            'labelPelapor',
            'dataFrekuensi',
            'rankingPrank',
            'labelsJam',
            'dataJam',
            'benarDecisionTree',
            'salahDecisionTree',
            'akurasiDecisionTree',
            'jumlahPrediksiPrank',
            'jumlahPrediksiPengaduan',
            'totalPanggilan',
            'jumlahPrank',
            'jumlahPengaduan',
            'jumlahInformasi',
            'periode'
        ));
    }
}
