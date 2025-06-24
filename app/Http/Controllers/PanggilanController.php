<?php


namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Laporan;
use App\Models\Panggilan;
use Illuminate\Http\Request;
use Smalot\PdfParser\Parser;
use App\Exports\PanggilanExport;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Writer\Pdf;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class PanggilanController extends Controller
{

    public function index(Request $request)
    {
        $query = Panggilan::where('kategori', 'Prank');

        if ($request->filled('end_date')) {
            $query->whereDate('waktu_laporan', $request->end_date);
        }

        $panggilan = $query->orderByDesc('waktu_laporan')->paginate(20);

        return view('kelola_tel', compact('panggilan'));
    }

    public function pengaduan(Request $request)
    {
        $query = Panggilan::where('kategori', 'Pengaduan');

        if ($request->filled('end_date')) {
            $query->whereDate('waktu_laporan', $request->end_date);
        }

        $panggilan = $query->orderByDesc('waktu_laporan')->paginate(20);

        return view('kelola_tel_pengaduan', compact('panggilan'));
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

        // Ambil header dari baris kedua (index 1)
        $header = array_map(function ($col) {
            $col = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $col); // bersihkan karakter tak terlihat
            $col = strtolower(str_replace([' ', '.', '-'], '_', trim($col))); // ubah jadi snake_case
            return $col;
        }, $data[1]); // Baris header

        $cleaned = [];

        // Gabungkan data dari baris ketiga (index 2)
        foreach (array_slice($data, 2) as $row) {
            if (empty($row[1]) || empty($row[3])) continue; // validasi no_laporan & nomor hp

            $item = [];
            foreach ($header as $i => $col) {
                $item[$col] = $row[$i] ?? null;
            }
            $cleaned[] = $item;
        }

        // Validasi header
        if (!isset($cleaned[0]['tanggal_laporan'])) {
            return back()->withErrors(['error' => 'Kolom "Tanggal Laporan" tidak ditemukan. Pastikan header berada di baris ke-2 dan sesuai.']);
        }

        // Kelompokkan dan simpan data
        $grouped = collect($cleaned)->groupBy('nomor_hp')->map(function ($group) {
            $jumlah = $group->count();

            $excelDate = $group->first()['tanggal_laporan'];
            try {
                $carbonDate = is_numeric($excelDate)
                    ? Carbon::instance(ExcelDate::excelToDateTimeObject($excelDate))
                    : Carbon::createFromFormat('d/m/Y H:i', $excelDate);
            } catch (\Exception $e) {
                try {
                    $carbonDate = Carbon::createFromFormat('d/m/Y', $excelDate)->startOfDay();
                } catch (\Exception $e2) {
                    $carbonDate = now(); // fallback jika semua gagal
                }
            }

            return [
                'no_laporan'       => $group->first()['no_laporan'],
                'nama_pelapor'     => $group->first()['nama_pelapor'],
                'nomor_telepon'    => trim($group->first()['nomor_hp']),
                'diterima'         => $group->first()['diterima'],
                'kategori'         => $group->first()['kategori'],
                'waktu_laporan'    => $carbonDate->format('Y-m-d H:i:s'),
                'status'           => $group->first()['status'] ?? 'Belum Ditangani',
                'jumlah_panggilan' => $jumlah,
                'dokumentasi'      => '-', // default
                'keterangan'       => '',  // default
            ];
        });

        // Simpan atau update ke DB
        foreach ($grouped as $data) {
            Panggilan::updateOrCreate(
                ['no_laporan' => $data['no_laporan']],
                $data
            );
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

    // public function exportPDF(Request $request)
    // {
    //     $query = Panggilan::query();

    //     if ($request->filled('end_date')) {
    //         $query->whereDate('waktu_laporan', $request->end_date);
    //     }

    //     $panggilan = $query->orderByDesc('waktu_laporan')->get();

    //     $pdf = Pdf::loadView('exports.panggilan_pdf', compact('panggilan'));

    //     return $pdf->download('laporan-panggilan.pdf');
    // }

    public function exportExcel(Request $request)
    {
        $kategori = $request->kategori ?? 'Prank'||'Pengaduan';
        return Excel::download(new PanggilanExport($request->end_date, $kategori), 'laporan-panggilan-' . strtolower($kategori) . '.xlsx');

       
    }
}
