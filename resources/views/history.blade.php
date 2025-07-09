<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Laporan</title>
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

        .sidebar {
            width: 200px;
            background-color: #7a9bd7;
            position: fixed;
            top: 0;
            bottom: 0;
            padding: 20px;
            color: white;
        }

        .sidebar .button,
        .logout-btn {
            display: block;
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            background-color: white;
            color: #7a9bd7;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-btn {
            background-color: #45649d;
            color: white;
            position: absolute;
            bottom: 20px;
            width: calc(100% - 40px);
        }

        .main-content {
            margin-left: 200px;
            padding: 40px;
        }

        .header {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            color: #45649d;
            margin-bottom: 20px;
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

        .aksi-icon {
            color: red;
            font-weight: bold;
            cursor: pointer;
            padding: 5px;
            border-radius: 7px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }



        .search-input {
            padding: 8px;
            width: 200px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .bi-pencil-square {
            padding: 5px;
            border-radius: 7px;
        }

        .bi-pencil-square:hover {
            background-color: rgb(166, 190, 216);
            color: white;
        }

        .aksi-icon:hover {
            background-color: rgb(219, 201, 236);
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

        .input-serch {
            width: 80%;
        }

        @media screen and (max-width: 768px) {

            body {
                height: 2000vh;
            }

            .sidebar {
                width: 95%;
                height: 10%;
                top: 87%;
                left: 2.5%;
                padding: 15px;
                display: flex;
                justify-content: space-between;
                flex-direction: column;
                align-items: center;
                z-index: 50;
                border-radius: 15px;
            }

            .main-content {
                margin-left: 0;
                padding: 20px 10px;
                margin-top: 2rem;

            }

            .navigasi {
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 30px;
                background-color: transparent;
                position: absolute;
                bottom: -2px;

            }

            .navigasi a {
                font-size: 12px;
                position: relative;
                bottom: 0.4rem;

            }

            .logo-polda-head {
                display: none;
            }

            .button {
                width: 90%;
            }

            .logout-btn {
                position: relative;
                width: 90%;
                bottom:6.5px !important;
                font-size: 12px;

            }

            .laporan-btn {
                width: 20% !important;
                font-size: 13px !important;
            }

            .panggilan-btn {
                margin-top: 0;
                margin-bottom: 14px;
                font-size: 12px !important;
            }


            #dropdown-menu {
                bottom: 3rem !important;
            }



            .logo-polda-head {
                display: none;
            }

            .button {
                width: 90%;
            }

            .logout-btn {
                position: relative;
                width: 90%;
                bottom: 0;
            }

            .table-container {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
                margin-top: 5rem;
            }

            table {
                min-width: 800px;
                /* atur minimal agar scroll horizontal aktif jika layar sempit */
            }

            .top-bar {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }

            .search-input {
                width: 100%;
            }

            .profile {
                bottom: 0;
                left: 0;
            }

            a.bg-\[\#7a9bd7\] {
                display: block;
                margin-top: 20px;
                text-align: center;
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
            }

            .title {
                position: relative;
                top: 0.5rem;
            }

            .logo-2 {
                display: block;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar ">
        <div class="flex align-items-center flex-col logo-polda-head">
            <img src="{{ asset('img/logo.png') }}" alt="" class="object-cover w-12 logo">
            <p class="font-bold text-sm ">BID TIK</p>
        </div>
        <div class="mt-20 navigasi">
            <div class="relative inline-block text-left mt-6 panggilan-btn" x-data="{ open: false }">
                <!-- Button -->
                <button onclick="toggleDropdownNav()"
                    class="inline-flex bg-white items-center gap-2 px-4 md:px-11 py-2.5 md:py-3 text-[13px] md:text-sm text-[#7a9bd7] font-bold rounded-lg shadow focus:outline-none text-center  transition-all w-[8rem] md:w-[10rem] relative">
                    Panggilan
                    <svg id="dropdown-icon" class="w-5 h-5 transition-transform absolute right-4 " xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Menu -->
                <div id="dropdown-menu"
                    class="absolute z-50 left-0 mt-2 w-64 bg-white border border-gray-200 rounded-xl shadow-lg scale-95 opacity-0 pointer-events-none transform transition-all duration-200 origin-top-left">
                    <ul class="py-3">
                        <li>
                            <a href="{{ route('panggilan.prank') }}"
                                class="block px-5 py-2 text-sm text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition-all rounded-md">
                                📞 Prank
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('panggilan.pengaduan') }}"
                                class="block px-5 py-2 text-sm text-gray-700 hover:bg-yellow-100 hover:text-yellow-700 transition-all rounded-md">
                                📝 Pengaduan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('panggilan.informasi') }}"
                                class="block px-5 py-2 text-sm text-gray-700 hover:bg-green-100 hover:text-green-700 transition-all rounded-md">
                                ℹ️ Informasi
                            </a>
                        </li>
                    </ul>
                </div>
            </div>


            <a href="{{ asset('/laporan') }}" class="button laporan-btn  text-center text-decoration-none ">Laporan</a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn text-center text-decoration-none">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="kelola-head z-10 shadow-md md:shadow-none">
            <img src="{{ asset('img/logo.png') }}" alt="" class="object-cover w-12 logo-2">
            <div class="header title">Kelola Laporan </div>
            <a class="profile text-3xl" href="{{ asset('/profile') }}"><i class="bi bi-person"></i></a>
        </div>
        <div class="table-container">
            <p class="text-[#4665A4] relative left-4 italic text-[13px] text-fw-bold">Total Data : <b>{{ $totalLaporan}}</b></p>
            <div class="top-bar w-full px-4 py-2 flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center">

                <!-- Search Input -->
                <form method="GET" action="{{ route('laporan.index') }}" class="w-full sm:w-1/2 relative mb-4">
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search..."
                        class="cari w-full pl-4 pr-10 py-2 rounded shadow text-sm border border-gray-300 focus:outline-none" />
                    <span class="absolute top-2 right-3 text-gray-400">
                        <i class="bi bi-search"></i>
                    </span>
                </form>


                <!-- Date Filter Form -->
                <form method="GET" class="w-full mb-4 sm:w-auto flex flex-col sm:flex-row gap-2 items-start sm:items-center">
                    <input
                        type="date"
                        name="start_date"
                        value="{{ request('start_date') }}"
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full sm:w-auto">

                    <span class="text-gray-500">-</span>

                    <input
                        type="date"
                        name="end_date"
                        value="{{ request('end_date') }}"
                        class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-full sm:w-auto">

                    <button
                        type="submit"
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
                            <th>No Laporan</th>
                            <th>Nomor Telepon</th>
                            <th>Nama Pelapor</th>
                            <th>Waktu Laporan</th>
                            <th>Kategori</th>
                            <th>Dokumentasi</th>
                            <th>Petugas</th>
                            <th>Status Laporan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($panggilans as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->no_laporan }}</td>
                            <td>{{ $item->nomor_telepon }}</td>
                            <td>{{ $item->nama_pelapor }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->waktu_laporan)->format('d/m/Y H:i') }}</td>
                            <td>{{ $item->kategori }}</td>

                            <td>
                                @if($item->dokumentasi && $item->dokumentasi !== '-')
                                <img
                                    src="{{ asset('dokumentasi/' . $item->dokumentasi) }}"
                                    alt="bukti"
                                    class="w-20 h-20 object-cover cursor-pointer rounded shadow"
                                    onclick="showImageModal('{{ asset('dokumentasi/' . $item->dokumentasi) }}')">
                                @else
                                <span class="text-gray-400">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                {{ $item->petugas }}
                            </td>
                            <td>
                                <span class="text-green-500">{{ $item->status }}</span>

                            </td>
                            <td>
                                <div class="flex justify-center items-center gap-2">
                                    <a href="#" onclick="hapusLaporan({{ $item->id }})" class="text-red-500 hover:text-red-700" title="Hapus">
                                        <i class="bi bi-trash-fill"></i>
                                    </a>
                                    <a href="#" class="text-green-500 hover:text-green-700" title="Edit"
                                        onclick="openEditModal(this)"
                                        data-id="{{ $item->id }}"
                                        data-no_laporan="{{ $item->no_laporan }}"
                                        data-nomor_telepon="{{ $item->nomor_telepon }}"
                                        data-jumlah_panggilan="{{ $item->jumlah_panggilan }}"
                                        data-nama_pelapor="{{ $item->nama_pelapor }}"
                                        data-waktu_laporan="{{ \Carbon\Carbon::parse($item->waktu_laporan)->format('Y-m-d\TH:i') }}"
                                        data-kategori="{{ $item->kategori }}"
                                        data-status="{{ $item->status }}"
                                        data-petugas="{{ $item->petugas }}"
                                        data-dokumentasi="{{ $item->dokumentasi }}"
                                        data-keterangan="{{ $item->keterangan }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center text-gray-500 py-4 bg-gray-100">
                                Tidak ada data laporan.
                            </td>
                        </tr>

                        @endforelse
                    </tbody>
                </table>

            </div>

            <div class="sm:overflow-x-none justify-content-end  w-[11rem] flex  mt-4 gap-2 relative left-24 sm:left-[82%]">
                {{ $panggilans->appends(request()->query())->links('pagination::tailwind') }}
            </div>





            <div class="mt-2 flex flex-wrap items-start gap-6 sm:gap-10 py-3 relative bottom-6">

                <!-- Tombol Unduh -->
                <div class="relative top-2 md-top-6 flex flex-row sm:items-end gap-3 sm:gap-4">
                    <a href="{{ route('laporan_pdf.exportPdf', [
                            'start_date' => request('start_date'),
                            'end_date' => request('end_date'),
                            'kategori' => ['Pengaduan', 'Informasi']
                        ]) }}"
                        class="bg-red-400 px-4 py-2 text-white text-center rounded text-sm shadow-lg flex items-center justify-center"
                        target="_blank">
                        <i class="bi bi-filetype-pdf mr-2"></i> Unduh PDF
                    </a>


                    <a href="{{ route('laporan.exportExcel', [
                        'kategori' => ['Pengaduan', 'Informasi'],
                        'start_date' => request('start_date'),
                        'end_date' => request('end_date')
                    ]) }}"
                        class="bg-green-600 px-4 py-2 text-white text-center rounded text-sm shadow-lg flex items-center justify-center">
                        <i class="bi bi-file-spreadsheet-fill mr-2"></i> Unduh Excel
                    </a>
                </div>
            </div>
        </div>


        <!-- Modal edit -->
        <div id="editModal" class="fixed inset-0 p-4 sm:p-20 overflow-y-auto bg-black bg-opacity-40 backdrop-blur-sm flex items-center justify-center z-50 hidden">
            <div class="bg-white p-6 rounded shadow-lg w-full max-w-lg relative top-16 mt-96">
                <h2 class="text-xl font-bold mb-4">Edit Laporan</h2>

                <form id="editForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="id" id="edit-id">

                    <!-- No Laporan -->
                    <div class="mb-3">
                        <label class="block mb-1">No Laporan</label>
                        <input type="text" name="no_laporan" id="edit-no_laporan" class="w-full border px-3 py-2 rounded">
                    </div>

                    <!-- Nomor Telepon -->
                    <div class="mb-3">
                        <label class="block mb-1">Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" id="edit-nomor_telepon" class="w-full border px-3 py-2 rounded">
                    </div>

                    <!-- Jumlah Panggilan -->
                    <div class="mb-3">
                        <label class="block mb-1">Jumlah Panggilan</label>
                        <input type="number" name="jumlah_panggilan" id="edit-jumlah_panggilan" class="w-full border px-3 py-2 rounded">
                    </div>

                    <!-- Nama Pelapor -->
                    <div class="mb-3">
                        <label class="block mb-1">Nama Pelapor</label>
                        <input type="text" name="nama_pelapor" id="edit-nama_pelapor" class="w-full border px-3 py-2 rounded">
                    </div>

                    <!-- Waktu Laporan -->
                    <div class="mb-3">
                        <label class="block mb-1">Waktu Laporan</label>
                        <input type="datetime-local" name="waktu_laporan" id="edit-waktu_laporan" class="w-full border px-3 py-2 rounded">
                    </div>

                    <!-- Kategori -->
                    <div class="mb-3">
                        <label class="block mb-1">Kategori</label>
                        <select name="kategori" id="edit-kategori" class="w-full border px-3 py-2 rounded">
                            <option value="Prank">Prank</option>
                            <option value="Pengaduan">Pengaduan</option>
                            <option value="Informasi">Informasi</option>
                        </select>

                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label class="block mb-1">Status</label>
                        <input type="text" name="status" id="edit-status" class="w-full border px-3 py-2 rounded">
                    </div>

                    <!-- Petugas -->
                    <div class="mb-3">
                        <label class="block mb-1">Petugas</label>
                        <input type="text" name="petugas" id="edit-petugas" class="w-full border px-3 py-2 rounded">
                    </div>

                    <!-- Upload Dokumentasi -->
                    <div class="mb-3">
                        <label class="block mb-1">Upload Dokumentasi</label>
                        <input type="file" name="dokumentasi" class="w-full border px-3 py-2 rounded">
                    </div>

                    <!-- Dokumentasi Preview -->
                    <div class="mb-3">
                        <label class="block mb-1">Dokumentasi</label>
                        <img id="edit-dokumentasi-preview" src="" alt="Dokumentasi" class="w-20 h-20 object-cover rounded">

                    </div>
                    <!-- Blokir -->
                    <div class="mb-3">
                        <label class="block mb-1">Blokir</label>
                        <a href="#" id="btn-blokir" onclick="blokirLaporan()" class="inline-block text-stone-500 bg-stone-200 p-2 rounded-lg hover:bg-stone-300" title="Blokir">
                            <i class="bi bi-ban"></i> Blokir
                        </a>
                        <span id="blokir-terblokir" class="hidden inline-block text-red-600 font-semibold">Sudah Diblokir</span>
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-3">
                        <label class="block mb-1">Keterangan</label>
                        <textarea name="keterangan" id="edit-keterangan" class="w-full border px-3 py-2 rounded"></textarea>
                    </div>

                    <!-- Tombol -->
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded hover:text-white">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white hover:bg-blue-700 rounded">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>


        <!-- Modal Preview Gambar -->
        <div id="imageModal" class="fixed backdrop-blur-sm inset-0 z-50 hidden  bg-opacity-40 bg-black flex items-center justify-center">
            <div class="relative">
                <img id="modalImage" src="" class="max-w-3xl max-h-[90vh] rounded shadow-lg">
                <button onclick="closeImageModal()" class="absolute h-8 w-8 top-2 right-2 text-white bg-red-600 rounded-full p-1 hover:bg-red-500">
                    ✕
                </button>
            </div>
        </div>



        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


        <script>
            function showImageModal(src) {
                const modal = document.getElementById('imageModal');
                const image = document.getElementById('modalImage');
                image.src = src;
                modal.classList.remove('hidden');
            }

            function closeImageModal() {
                const modal = document.getElementById('imageModal');
                modal.classList.add('hidden');
                document.getElementById('modalImage').src = '';
            }

            document.getElementById('imageModal').addEventListener('click', function(e) {
                if (e.target.id === 'imageModal') {
                    closeImageModal();
                }
            });
        </script>

        <script>
            const modal = document.getElementById('modal');
            const modalCard = document.getElementById('modalCard');

            function toggleModal() {
                modal.classList.toggle('hidden');
            }

            // Tutup modal jika klik di luar modalCard
            document.addEventListener('mousedown', function(e) {
                if (!modal.classList.contains('hidden') && !modalCard.contains(e.target) && modal.contains(e.target)) {
                    toggleModal();
                }
            });
        </script>


        <script>
            const menu = document.getElementById("dropdown-menu");
            const icon = document.getElementById("dropdown-icon");
            const button = document.querySelector('button[onclick="toggleDropdownNav()"]');

            let isDropdownOpen = false;

            function toggleDropdownNav() {
                menu.classList.toggle("opacity-0");
                menu.classList.toggle("pointer-events-none");
                menu.classList.toggle("scale-95");
                icon.classList.toggle("rotate-180");
                isDropdownOpen = !isDropdownOpen;
            }

            // Tutup dropdown jika klik di luar
            window.addEventListener('click', function(e) {
                if (isDropdownOpen && !menu.contains(e.target) && !button.contains(e.target)) {
                    toggleDropdownNav();
                }
            });
        </script>


        <script>
            function openEditModal(button) {
                const modal = document.getElementById('editModal');
                modal.classList.remove('hidden');

                document.getElementById('edit-id').value = button.dataset.id;
                document.getElementById('edit-no_laporan').value = button.dataset.no_laporan;
                document.getElementById('edit-nomor_telepon').value = button.dataset.nomor_telepon;
                document.getElementById('edit-jumlah_panggilan').value = button.dataset.jumlah_panggilan;
                document.getElementById('edit-nama_pelapor').value = button.dataset.nama_pelapor;
                document.getElementById('edit-waktu_laporan').value = button.dataset.waktu_laporan;
                document.getElementById('edit-kategori').value = button.dataset.kategori;
                document.getElementById('edit-status').value = button.dataset.status;
                document.getElementById('edit-petugas').value = button.dataset.petugas;
                document.getElementById('edit-keterangan').value = button.dataset.keterangan;

                const dokumentasi = button.dataset.dokumentasi;
                const imgPreview = document.getElementById('edit-dokumentasi-preview');

                if (dokumentasi && dokumentasi !== '-') {
                    imgPreview.src = `/dokumentasi/${dokumentasi}`;
                    imgPreview.classList.remove('hidden');
                } else {
                    imgPreview.src = '';
                    imgPreview.classList.add('hidden');
                }

                const form = document.getElementById('editForm');
                form.action = `/panggilan/${button.dataset.id}`;

                const btnBlokir = document.getElementById('btn-blokir');
                const textBlokir = document.getElementById('blokir-terblokir');

                if (button.dataset.keterangan?.toLowerCase() === 'diblokir') {
                    btnBlokir.classList.add('hidden');
                    textBlokir.classList.remove('hidden');
                } else {
                    btnBlokir.classList.remove('hidden');
                    textBlokir.classList.add('hidden');
                }
            }

            function closeEditModal() {
                document.getElementById('editModal').classList.add('hidden');
            }

            function blokirLaporan() {
                Swal.fire({
                    title: 'Yakin ingin memblokir laporan ini?',
                    text: "Tindakan ini akan menetapkan keterangan sebagai 'diblokir'.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#aaa',
                    confirmButtonText: 'Ya, Blokir'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const keteranganField = document.getElementById('edit-keterangan');
                        keteranganField.value = 'diblokir';

                        const btnBlokir = document.getElementById('btn-blokir');
                        btnBlokir.classList.add('hidden');

                        const textBlokir = document.getElementById('blokir-terblokir');
                        textBlokir.classList.remove('hidden');

                        Swal.fire({
                            icon: 'success',
                            title: 'Laporan diblokir!',
                            text: 'Keterangan telah diatur ke "diblokir".',
                            timer: 1800,
                            showConfirmButton: false
                        });
                    }
                });
            }
        </script>


        <script>
            function hapusLaporan(id) {
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#e3342f',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus'
                }).then((result) => {
                    if (result.isConfirmed) {
                        fetch(`/panggilan/${id}`, {
                                method: 'DELETE',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Content-Type': 'application/json',
                                }
                            })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Gagal menghapus');
                                }
                                return response.json();
                            })
                            .then(data => {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    text: data.message,
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => location.reload());
                            })
                            .catch(error => {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal',
                                    text: 'Terjadi kesalahan saat menghapus data.',
                                });
                            });
                    }
                });
            }
        </script>

    </div>


    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    @endif



</body>

</html>