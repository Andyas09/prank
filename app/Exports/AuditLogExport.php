<?php

namespace App\Exports;

use App\Models\AuditLog;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class AuditLogExport implements FromCollection, WithHeadings, WithEvents
{
    protected $startDate;
    protected $endDate;
    protected $search;

    public function __construct($startDate = null, $endDate = null, $search = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->search = $search;
    }

    public function collection()
    {
        $query = AuditLog::with('admin');

        // Search
        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%")
                    ->orWhere('record_id', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%")
                    ->orWhereHas('admin', function ($adminQuery) use ($search) {
                        $adminQuery->where('username', 'like', "%{$search}%");
                    });
            });
        }

        // Date Filter
        if ($this->startDate && $this->endDate) {
            if ($this->startDate > $this->endDate) {
                [$this->startDate, $this->endDate] = [$this->endDate, $this->startDate];
            }
            $query->whereBetween('created_at', [$this->startDate, $this->endDate]);
        } elseif ($this->startDate) {
            $query->where('created_at', '>=', $this->startDate);
        } elseif ($this->endDate) {
            $query->where('created_at', '<=', $this->endDate);
        }

        $logs = $query->orderBy('created_at', 'desc')->get();

        return $logs->map(function ($item, $index) {
            return [
                $index + 1,
                \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i:s'),
                $item->admin ? $item->admin->username : 'System',
                $item->action,
                $item->module . ' (ID: ' . ($item->record_id ?? '-') . ')',
                $item->old_values ?? '-',
                $item->new_values ?? '-',
                $item->ip_address ?? '-',
                $item->user_agent ?? '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'No',
            'Waktu',
            'Admin',
            'Aksi',
            'Modul',
            'Nilai Lama',
            'Nilai Baru',
            'IP Address',
            'User Agent',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                $columns = [
                    'A' => 6,   // No
                    'B' => 20,  // Waktu
                    'C' => 15,  // Admin
                    'D' => 15,  // Aksi
                    'E' => 20,  // Modul
                    'F' => 30,  // Nilai Lama
                    'G' => 30,  // Nilai Baru
                    'H' => 15,  // IP Address
                    'I' => 35,  // User Agent
                ];

                foreach ($columns as $col => $width) {
                    $sheet->getColumnDimension($col)->setWidth($width);
                }

                $sheet->getStyle('A1:I1')->getFont()->setBold(true);
                $sheet->getStyle('A1:I1')->getAlignment()->setHorizontal('center');
            },
        ];
    }
}
