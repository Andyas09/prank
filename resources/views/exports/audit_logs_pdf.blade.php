<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Log Audit</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .header img {
            position: absolute;
            left: 0;
            top: 0;
            width: 60px;
        }

        .header h2 {
            margin: 0;
            padding: 0;
            font-size: 16px;
        }

        .header p {
            margin: 2px 0;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 5px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .filter-info {
            margin-bottom: 10px;
            font-size: 12px;
        }

        /* Word break for long JSON strings */
        .wrap-text {
            word-wrap: break-word;
            word-break: break-all;
            max-width: 150px;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>REKAPITULASI LOG AUDIT SISTEM</h2>
        <p>Aplikasi Prank Buster</p>
    </div>

    <div class="filter-info">
        <strong>Periode:</strong>
        {{ $tanggal_awal ? \Carbon\Carbon::parse($tanggal_awal)->format('d/m/Y') : 'Awal' }}
        s/d
        {{ $tanggal_akhir ? \Carbon\Carbon::parse($tanggal_akhir)->format('d/m/Y') : 'Sekarang' }}
        <br>
        @if($search)
            <strong>Pencarian:</strong> {{ $search }}
        @endif
    </div>

    @foreach($dataChunks as $index => $chunk)
        <table>
            <thead>
                <tr>
                    <th style="width: 3%">No</th>
                    <th style="width: 10%">Waktu</th>
                    <th style="width: 7%">Admin</th>
                    <th style="width: 7%">Aksi</th>
                    <th style="width: 10%">Modul</th>
                    <th style="width: 23%">Nilai Lama</th>
                    <th style="width: 23%">Nilai Baru</th>
                    <th style="width: 7%">IP Address</th>
                    <th style="width: 10%">User Agent</th>
                </tr>
            </thead>
            <tbody>
                @foreach($chunk as $log)
                    <tr>
                        <td class="text-center">{{ $loop->iteration + ($index * 50) }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</td>
                        <td class="text-center">{{ $log->admin ? $log->admin->username : 'System' }}</td>
                        <td class="text-center">{{ $log->action }}</td>
                        <td>{{ $log->module }} ({{ $log->record_id ?? '-' }})</td>
                        <td class="wrap-text">{{ $log->old_values ?? '-' }}</td>
                        <td class="wrap-text">{{ $log->new_values ?? '-' }}</td>
                        <td class="text-center">{{ $log->ip_address ?? '-' }}</td>
                        <td class="wrap-text">{{ $log->user_agent ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach

</body>

</html>