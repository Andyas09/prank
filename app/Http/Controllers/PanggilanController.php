<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Laporan;
use App\Models\Panggilan;
use Smalot\PdfParser\Parser;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Carbon\Carbon;

class PanggilanController extends Controller
{

    public function index()
    {
        $panggilan = \App\Models\Panggilan::latest()->get();
        return view('kelola_tel', compact('panggilan'));
    }
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,pdf',
        ]);

        $file = $request->file('file');
        $ext = $file->getClientOriginalExtension();

        if (in_array($ext, ['xlsx', 'xls'])) {
            return $this->importFromExcel($file);
        } elseif ($ext === 'pdf') {
            return $this->importFromPdf($file);
        }

        return back()->with('error', 'Format file tidak didukung.');
    }

    private function importFromExcel($file)
    {
        $data = Excel::toArray([], $file)[0];

        // Ambil header & rapikan spasi
        $header = array_map('trim', $data[0]);

        $cleaned = [];

        // Gabungkan header dan isi data ke dalam array asosiatif
        foreach (array_slice($data, 1) as $row) {
            if (empty($row[0]) || empty($row[3])) continue; // skip data kosong

            $item = [];
            foreach ($header as $i => $col) {
                $item[trim($col)] = $row[$i] ?? null;
            }
            $cleaned[] = $item;
        }

        // Group by nomor telepon untuk menghitung jumlah panggilan
        $grouped = collect($cleaned)->groupBy('NomorHp')->map(function ($group) {
            $jumlah = $group->count();
            $kategori = $jumlah >= 5 ? 'Prank' : 'Pengaduan';

            // Konversi tanggal: deteksi apakah format angka (serial Excel)
            $excelDate = $group->first()['TanggalLaporan'];
            $carbonDate = is_numeric($excelDate)
                ? Carbon::instance(ExcelDate::excelToDateTimeObject($excelDate))
                : Carbon::parse($excelDate);

            return [
                'no_laporan'       => $group->first()['NoLaporan'],
                'nama_pelapor'     => $group->first()['NamaPelapor'],
                'nomor_telepon'    => trim($group->first()['NomorHp']),
                'diterima'         => $group->first()['Diterima'],
                'kategori'         => $kategori,
                'waktu_laporan'    => $carbonDate->format('Y-m-d H:i:s'),
                'status'           => $group->first()['Status'] ?? 'Belum Ditangani',
                'jumlah_panggilan' => $jumlah,
                'dokumentasi'      => '-',
                'keterangan'       => '',
            ];
        });

        // Simpan hasil bersih ke DB
        foreach ($grouped as $data) {
            Panggilan::create($data);
        }

        return back()->with('success', 'Data berhasil diproses dan disimpan ke database.');
    }




    private function importFromPdf($file)
    {
        $parser = new Parser();
        $pdf = $parser->parseFile($file->getPathname());
        $text = $pdf->getText();

        // Parsing manual dari teks PDF, sesuaikan dengan format PDF Anda
        // Misal per baris: NoLaporan | NoTelp | Jumlah | Nama | Tanggal | Kategori | Status | Keterangan

        $rows = explode("\n", $text);
        foreach ($rows as $line) {
            $data = preg_split('/\s{2,}/', trim($line)); // Pisahkan berdasar banyak spasi

            if (count($data) < 6 || $data[0] === "No Laporan") continue;

            Panggilan::create([
                'no_laporan'     => $data[0],
                'nomor_telepon'  => $data[1],
                'jumlah_panggilan' => $data[2],
                'nama_pelapor'   => $data[3],
                'waktu_laporan'  => date('Y-m-d H:i:s', strtotime($data[4])),
                'kategori'       => $data[5],
                'status'         => $data[6] ?? 'Belum Ditanggapi',
                'dokumentasi'     => $data[8] ?? null,
                'keterangan'     => $data[7] ?? null,
            ]);
        }

        return back()->with('success', 'Data berhasil diimpor dari PDF.');
    }


    public function update(Request $request, $id)
    {
        $panggilan = Panggilan::findOrFail($id);
        $panggilan->update($request->all());

        return back()->with('success', 'Data berhasil diperbarui.');
    }
}
