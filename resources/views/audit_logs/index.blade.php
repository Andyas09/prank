<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Audit</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('img/Logo.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background-color: #F8FAFC;
        }

        .main-content {
            margin-left: 200px;
            padding: 40px;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            height: 100%;
        }

        table {
            text-align: center;
            font-size: 13px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 12px;
        }

        tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        tbody tr:nth-child(even) {
            background-color: #ffffff;
        }

        th {
            background-color: #809DD9;
            color: white;
        }

        .profile {
            position: relative;
            bottom: 5rem;
            left: 98%;
            color: #4665A4;
        }

        .logo-2 {
            display: none;
            width: 2rem;
            object-fit: cover;
        }

        @media screen and (max-width: 768px) {

            body {
                height: 200vh;
            }

            .main-content {
                margin-left: 0;
                padding: 20px 10px;
                margin-top: 2rem;
            }

            .table-container {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                margin-top: 5rem;
            }

            table {
                min-width: 800px;
            }

            .profile {
                bottom: 0;
                left: 0;
            }

            .kelola-head {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                background-color: white;
                z-index: 50;
            }

            .title {
                position: relative;
                top: 0.5rem;
            }

            .logo-2 {
                display: block;
            }

            .header {
                font-size: 20px;
                font-weight: bold;
                color: #45649d;
            }
        }

        @media screen and (min-width: 769px) {
            .header {
                font-size: 24px;
                font-weight: bold;
                text-align: center;
                color: #45649d;
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>

    <x-sidebar />
    <div class="main-content">
        <div class="kelola-head z-10 shadow-md md:shadow-none">
            <img src="{{ asset('img/Logo.png') }}" alt="" class="object-cover w-12 logo-2">
            <div class="header title">Log Audit</div>
            <a class="profile text-3xl" href="{{ asset('/profile') }}"><i class="bi bi-person"></i></a>
        </div>
        <div class="table-container">
            <p class="text-[#4665A4] relative left-4 italic text-[13px] text-fw-bold">Total Data :
                <b>{{ $totalLogs }}</b></p>
            <div class="top-bar w-full px-4 py-2 flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center">
                <form method="GET" action="{{ route('audit_logs.index') }}" class="w-full sm:w-1/2 relative mb-4">
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari aksi, modul, admin..."
                        class="cari w-full pl-4 pr-10 py-2 rounded shadow text-sm border border-gray-300 focus:outline-none" />
                    <button class="absolute right-0 top-0 mt-2 mr-3">
                        <span class="text-gray-400">
                            <i class="bi bi-search"></i>
                        </span>
                    </button>
                </form>
                <form method="GET"
                    class="w-full mb-4 sm:w-auto flex flex-col sm:flex-row gap-2 items-start sm:items-center">
                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full sm:w-auto">
                    <span class="text-gray-500">-</span>
                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full sm:w-auto">
                    <button type="submit"
                        class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-lg text-sm w-full sm:w-auto">
                        Filter
                    </button>
                </form>
            </div>
            <div class="overflow-x-auto">
                <table class="mb-2 min-w-full">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Waktu</th>
                            <th>Admin</th>
                            <th>Aksi</th>
                            <th>Modul</th>
                            <th>Nilai Lama</th>
                            <th>Nilai Baru</th>
                            <th>IP Address</th>
                            <th>User Agent</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td>{{ $loop->iteration + $logs->firstItem() - 1 }}</td>
                                <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</td>
                                <td>{{ $log->admin ? $log->admin->username : 'System' }}</td>
                                <td>{{ $log->action }}</td>
                                <td>{{ $log->module }} (ID: {{ $log->record_id ?? '-' }})</td>
                                <td>
                                    @if($log->old_values)
                                        <div class="truncate w-32 text-xs text-left" title="{{ $log->old_values }}">
                                            {{ $log->old_values }}</div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($log->new_values)
                                        <div class="truncate w-32 text-xs text-left" title="{{ $log->new_values }}">
                                            {{ $log->new_values }}</div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $log->ip_address ?? '-' }}</td>
                                <td>
                                    <div class="truncate w-40" title="{{ $log->user_agent }}">{{ $log->user_agent ?? '-' }}
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-gray-500 py-4 bg-gray-100">
                                    Tidak ada data log audit.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div
                class="sm:overflow-x-none justify-content-end w-[11rem] flex mt-4 gap-2 relative left-24 sm:left-[82%]">
                {{ $logs->appends(request()->query())->links('pagination::tailwind') }}
            </div>
            
            <div class="mt-2 flex flex-wrap items-start gap-6 sm:gap-10 py-3 relative bottom-6">
                <div class="relative top-2 md-top-6 flex flex-row sm:items-end gap-3 sm:gap-4">
                    <a href="{{ route('audit_logs.export.pdf', [
                            'start_date' => request('start_date'),
                            'end_date' => request('end_date'),
                            'search' => request('search')
                        ]) }}"
                        class="bg-red-400 px-4 py-2 text-white text-center rounded text-sm shadow-lg flex items-center justify-center"
                        target="_blank">
                        <i class="bi bi-filetype-pdf mr-2"></i> Unduh PDF
                    </a>
                    <a href="{{ route('audit_logs.export.excel', [
                            'start_date' => request('start_date'),
                            'end_date' => request('end_date'),
                            'search' => request('search')
                        ]) }}"
                        class="bg-green-600 px-4 py-2 text-white text-center rounded text-sm shadow-lg flex items-center justify-center">
                        <i class="bi bi-file-spreadsheet-fill mr-2"></i> Unduh Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>

</html>