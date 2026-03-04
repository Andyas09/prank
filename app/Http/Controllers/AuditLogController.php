<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('admin');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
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

        // Date filter
        $start = $request->start_date ? \Carbon\Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay() : null;
        $end = $request->end_date ? \Carbon\Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay() : null;

        if ($start && $end) {
            if ($start->gt($end)) {
                [$start, $end] = [$end, $start];
            }
            $query->whereBetween('created_at', [$start, $end]);
        } elseif ($start) {
            $query->where('created_at', '>=', $start);
        } elseif ($end) {
            $query->where('created_at', '<=', $end);
        }

        $logs = $query->orderBy('created_at', 'desc')->paginate(15);
        $totalLogs = $query->count();

        // Parameter filter untuk pagination & export
        $queryParams = [
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'search' => $request->search,
        ];

        return view('audit_logs.index', compact('logs', 'queryParams', 'totalLogs'));
    }

    public function exportExcel(Request $request)
    {
        $startDate = $request->start_date ? \Carbon\Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay() : null;
        $endDate = $request->end_date ? \Carbon\Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay() : null;
        $search = $request->search;

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\AuditLogExport($startDate, $endDate, $search),
            'log_audit.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        ini_set('memory_limit', '512M');
        set_time_limit(300);

        $startDate = $request->start_date ? \Carbon\Carbon::createFromFormat('Y-m-d', $request->start_date)->startOfDay() : null;
        $endDate = $request->end_date ? \Carbon\Carbon::createFromFormat('Y-m-d', $request->end_date)->endOfDay() : null;
        $search = $request->search;

        $query = AuditLog::with('admin');

        // Search
        if ($search) {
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
        if ($startDate && $endDate) {
            if ($startDate > $endDate) {
                [$startDate, $endDate] = [$endDate, $startDate];
            }
            $query->whereBetween('created_at', [$startDate, $endDate]);
        } elseif ($startDate) {
            $query->where('created_at', '>=', $startDate);
        } elseif ($endDate) {
            $query->where('created_at', '<=', $endDate);
        }

        $logs = $query->orderBy('created_at', 'desc')->get();
        $dataChunks = $logs->chunk(50); // Mencegah server kehabisan memori jika data sangat banyak

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.audit_logs_pdf', [
            'dataChunks' => $dataChunks,
            'tanggal_awal' => $request->start_date,
            'tanggal_akhir' => $request->end_date,
            'search' => $search
        ])->setPaper('A4', 'landscape');

        return $pdf->download('log_audit.pdf');
    }
}
