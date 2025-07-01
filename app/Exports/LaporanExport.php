<?php

namespace App\Exports;

use App\Models\Panggilan;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Events\AfterSheet;

class LaporanExport implements FromCollection, WithHeadings, WithDrawings, WithEvents
{
    protected $kategori;
    protected $startDate;
    protected $endDate;
    public $data;

    public function __construct($kategori = 'Prank', $startDate = null, $endDate = null)
    {
        $this->kategori = $kategori;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = Panggilan::query();

        if (is_array($this->kategori)) {
            $query->whereIn('kategori', $this->kategori);
        } else {
            $query->where('kategori', $this->kategori);
        }

        if ($this->startDate && $this->endDate) {
            if ($this->startDate > $this->endDate) {
                [$this->startDate, $this->endDate] = [$this->endDate, $this->startDate];
            }
            $query->whereBetween('waktu_laporan', [$this->startDate, $this->endDate]);
        } elseif ($this->startDate) {
            $query->whereDate('waktu_laporan', $this->startDate);
        } elseif ($this->endDate) {
            $query->whereDate('waktu_laporan', $this->endDate);
        }

        $this->data = $query->orderByDesc('waktu_laporan')->get();

        return $this->data->map(function ($item, $index) {
            return [
                $index + 1,
                $item->no_laporan,
                $item->nomor_telepon,
                $item->jumlah_panggilan,
                $item->nama_pelapor,
                $item->petugas ?? '-',
                $item->waktu_laporan,
                $item->kategori,
                $item->status,
                '',
                $item->keterangan,
            ];
        });
    }


    public function headings(): array
    {
        return [
            'No',
            'No Laporan',
            'Nomor Telepon',
            'Jumlah Panggilan',
            'Nama Pelapor',
            'Petugas',
            'Waktu Laporan',
            'Kategori',
            'Status',
            'Dokumentasi',
            'Keterangan',
        ];
    }

    public function drawings(): array
    {
        $drawings = [];

        foreach ($this->data as $index => $item) {
            if (!$item->dokumentasi || $item->dokumentasi === '-') continue;

            $path = public_path('dokumentasi/' . $item->dokumentasi);
            if (!file_exists($path)) continue;

            $drawing = new Drawing();
            $drawing->setName('Dokumentasi');
            $drawing->setDescription('Dokumentasi Panggilan');
            $drawing->setPath($path);
            $drawing->setHeight(80);
            $drawing->setCoordinates('J' . ($index + 2)); // Kolom J (10)
            $drawing->setOffsetX(5);
            $drawing->setOffsetY(5);

            $drawings[] = $drawing;
        }

        return $drawings;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                foreach ($this->data as $index => $item) {
                    $sheet->getRowDimension($index + 2)->setRowHeight(80);
                }

                $columns = [
                    'A' => 6,   // No
                    'B' => 14,  // No Laporan
                    'C' => 20,  // Nomor Telepon
                    'D' => 18,  // Jumlah Panggilan
                    'E' => 20,  // Nama Pelapor
                    'F' => 18,  // Petugas
                    'G' => 20,  // Waktu Laporan
                    'H' => 14,  // Kategori
                    'I' => 18,  // Status
                    'J' => 25,  // Dokumentasi
                    'K' => 20,  // Keterangan
                ];

                foreach ($columns as $col => $width) {
                    $sheet->getColumnDimension($col)->setWidth($width);
                }

                $sheet->getStyle('A1:K1')->getFont()->setBold(true);
                $sheet->getStyle('A1:K1')->getAlignment()->setHorizontal('center');
            },
        ];
    }
}
