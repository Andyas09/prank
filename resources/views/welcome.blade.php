<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PrankBuster</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="icon" type="image/png" href="{{ asset('img/Logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body {
            background-color: #F8FAFC;
        }

        .logo-bidtik {
            width: 4rem;
            object-fit: cover;
        }

        .welcome-header {
            position: absolute;
            top: 20px;
            left: 0;
            width: 100%;
            z-index: 10;
            pointer-events: none;
        }

        header {
            height: 40%;
        }

        .ranking h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .cards {
            display: flex;
            justify-content: center;
            gap: 35px;
            flex-wrap: wrap;
            width: 100%;
        }

        .card {
            background: #809DD9;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 12.5rem;
            border: none;

        }


        .card img {
            width: 40px;
            margin-bottom: 10px;
        }

        .section-1 {
            border-top-right-radius: 40px;
            border-top-left-radius: 40px;
            width: 100%;
            height: 100%;
            position: relative;
            bottom: 5rem;
            z-index: 2;
            background-color: #F8FAFC;
            overflow-x: hidden;
        }

        .rangking {
            width: 100%;
        }

        .jumlah-panggilan {
            color: #F7F39B;
        }

        .bi-telephone-fill {
            color: #EB6868;
            font-size: 17px;
        }

        .bi-person-circle {
            font-size: 3.5rem;
        }

        .telepon-user {
            position: relative;
            top: 5px;
        }

        .judul-rangking {
            position: relative;
            left: 3.2rem;
            font-size: 20px;
        }

        .judul-statistik {
            position: relative;
            left: 5rem;
            font-size: 20px;
        }

        .login {
            position: absolute;
            top: 0.3rem;
            right: 2rem;
            z-index: 10;
            pointer-events: auto;
        }

        .bidtik-title {
            font-size: 1.5rem;
        }

        .title-welcome {
            font-size: 2.5rem;
        }

        #chartContainer {
            width: 50%;
            height: 300px;
        }

        #chartContainer2 {
            width: 50%;
            height: 300px;
        }

        @media screen and (max-width: 768px) {

            .login {
                position: absolute;
                top: -0.5rem;
                left: 80%;
                font-size: 0.7rem;
            }

            .bi-door-open-fill {
                font-size: 13px;
            }

            body {
                overflow-x: hidden;
            }

            .section-1 {
                border-top-right-radius: 20px;
                border-top-left-radius: 20px;
                bottom: 1rem;
            }

            .logo-bidtik {
                width: 1rem;
                position: relative;
            }

            .bidtik-title {
                font-size: 0.6rem;
            }

            .title-welcome {
                font-size: 0.8rem;
                position: relative;
                bottom: 1rem !important;
            }

            .chart-container {
                flex-direction: column;
            }

            #chartContainer {
                width: 80%;
                height: 300px;
            }

            #chartContainer2 {
                width: 80%;
                height: 300px;
                margin-top: 5rem;
            }

        }
    </style>

</head>

<body class="">

    <header class="position-relative">
        <div id="carouselExampleFade" class="carousel slide carousel-fade relative" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('img/image.png') }}" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('img/image 3.png') }}" class="d-block w-100" alt="...">
                </div>


                <div class="carousel-item">
                    <img src="{{ asset('img/image 4.png') }}" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <div class="welcome-header d-flex flex-column align-items-center justify-content-center text-center">
            <img class="logo-bidtik mb-2" src="{{ asset('img/Logo.png') }}" alt="">
            <h6 class="text-white bidtik-title fw-bold ">BIDTIK</h6>
            <h1 class="text-white title-welcome mt-3 fw-bold ">Selamat Datang Di PrankBuster</h1>

            <a href="{{ route('admin.login') }}" class="text-white fw-bold login">
                <i class="bi bi-door-open-fill"></i>Masuk
            </a>
        </div>
    </header>

    <section class="p-4 section-1">
        <div>
            <div class="ranking">
                @if ($rankingPrank->isNotEmpty())
                <h2 class="fw-bold text-center sm:text-[12px] md:text-start judul-rangking" style="color: #4665A4;">
                    Rangking Telepon Prank Periode {{ $periode }}
                </h2>
                @else
                <h2 class="fw-bold sm:text-center md:text-start judul-rangking" style="color: #4665A4;">
                    Rangking Telepon Prank Periode -
                </h2>
                @endif
                <div class="cards grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                    @forelse ($rankingPrank as $index => $item)
                    <div
                        class="card flex flex-col justify-center items-center gap-2 cursor-pointer relative"
                        data-nomor="{{ $item->nomor_telepon }}"
                        data-total="{{ $item->total }}"
                        data-nama="{{ $item->nama_terakhir }}"
                        data-kategori="{{ $item->kategori }}"
                        data-waktu="{{ $item->latest_waktu }}">
                        <p class="text-white text-lg font-bold absolute top-1 left-2">{{ $index + 1 }}</p>
                        <i class="bi bi-person-circle text-white text-4xl p-2"></i>
                        <div class="flex items-center gap-2 p-2 bg-[#4665A4] rounded-md h-10">
                            <i class="bi bi-telephone-fill text-[#EB6868] text-sm"></i>
                            <p class="text-white text-sm">
                                {{ substr($item->nomor_telepon, 0, 4) . '****' . substr($item->nomor_telepon, -3) }}
                                <span class="text-[#F7F39B] text-sm"> ({{ $item->total }}x)</span>
                            </p>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center p-5 bg-[#809DD9] rounded-lg">
                        <p class="text-gray-700">Tidak ada data prank tersedia untuk periode ini.</p>
                    </div>
                    @endforelse
                </div>
            </div>

        </div>
    </section>



    <section class="p-4 overflow-x-hidden">
        <!-- Judul Utama -->
        <h2 class="text-2xl relative left-8 font-bold text-[#4665A4] mb-6">Statistik Panggilan</h2>

        <div class="p-6 rounded-2xl ">

            <!-- Statistik Ringkas -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-center mb-8">
                <div class="bg-gray-300 shadow-sm border border-gray-200 p-5 rounded-lg">
                    <h4 class="text-sm text-gray-500 mb-1">Total Panggilan</h4>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalPanggilan }}</p>
                </div>

                <div class="bg-red-50 border shadow-sm border-red-200 p-5 rounded-lg">
                    <h4 class="text-sm text-gray-500 mb-1">Panggilan Prank </h4>
                    <p class="text-xl font-bold text-red-700">
                        {{ $jumlahPrank }} ({{ number_format(($jumlahPrank / max($totalPanggilan, 1)) * 100, 2) }}%)
                    </p>
                </div>

                <div class="bg-green-50 border shadow-sm border-green-200 p-5 rounded-lg">
                    <h4 class="text-sm text-gray-500 mb-1">Panggilan Pengaduan </h4>
                    <p class="text-xl font-bold text-green-700">
                        {{ $jumlahPengaduan }} ({{ number_format(($jumlahPengaduan / max($totalPanggilan, 1)) * 100, 2) }}%)
                    </p>
                </div>
                <div class="bg-blue-100 border shadow-sm border-red-200 p-5 rounded-lg">
                    <h4 class="text-sm text-gray-500 mb-1">Panggilan Informasi </h4>
                    <p class="text-xl font-bold ">
                        {{ $jumlahInformasi }} ({{ number_format(($jumlahInformasi / max($totalPanggilan, 1)) * 100, 2) }}%)
                    </p>
                </div>
            </div>


        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white shadow-md rounded-2xl p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Distribusi Kategori Panggilan</h3>
                <div class="h-64">
                    <canvas id="kategoriChart"></canvas>
                </div>
            </div>

            <!-- Tren Bulanan -->
            <div class="bg-white shadow-md rounded-2xl p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Tren Bulanan Panggilan</h3>
                <div class="h-64">
                    <canvas id="trenBulananChart"></canvas>
                </div>
            </div>

            <!-- Waktu Rawan -->
            <div class="bg-white shadow-md rounded-2xl p-5">
                <h3 class="text-sm font-semibold text-gray-700 mb-3">Analisis Waktu Rawan Panggilan</h3>
                <div class="h-64">
                    <canvas id="jamChart"></canvas>
                </div>
            </div>
        </div>

    </section>

    <!-- POPUP -->
    <div id="popupCard" class="fixed inset-0 bg-black/30 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <div class="bg-[#809DD9] p-6 rounded-xl w-[300px] shadow-xl text-white flex flex-col items-center gap-4 relative">

            <!-- Tombol Tutup -->
            <button id="closePopup" class="absolute top-2 right-2 text-white text-xl">&times;</button>

            <!-- ICON -->
            <div class="text-5xl">
                <i class="bi bi-person-circle"></i>
            </div>

            <!-- NAMA -->
            <h2 class="text-xl font-semibold" id="popupName">Pelapor</h2>

            <!-- NOMOR TELEPON -->
            <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-md w-full justify-start">
                <i class="bi bi-telephone-fill text-green-600"></i>
                <span class="font-medium text-[#4665A4]" id="popupPhone">0824xxxxx</span>
            </div>

            <!-- JUMLAH PANGGILAN -->
            <div class="flex items-center gap-2 bg-white text-red-600 px-4 py-2 rounded-md w-full justify-start">
                <i class="bi bi-telephone-x-fill"></i>
                <span class="font-medium text-[#4665A4]" id="popupCount">5 Panggilan</span>
            </div>

            <!-- KATEGORI -->
            <div class="flex items-center gap-2 bg-white text-gray-700 px-4 py-2 rounded-md w-full justify-start">
                <i class="bi bi-card-text"></i>
                <span class="font-medium text-[#4665A4]" id="popupKategori">Prank</span>
            </div>

            <!-- TANGGAL -->
            <div class="flex items-center gap-2 bg-white text-gray-700 px-4 py-2 rounded-md w-full justify-start">
                <i class="bi bi-calendar-event-fill"></i>
                <span class="font-medium text-[#4665A4]" id="popupDate">-</span>
            </div>
        </div>
    </div>

    <footer class="bg-[#809DD9] text-center text-white p-4">
        <p class="fw-bold">&copy; 2025 BIDTIK. All Rights Reserved.</p>
    </footer>



    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- popup js -->
    <script>
        const popup = document.getElementById('popupCard');
        const closeBtn = document.getElementById('closePopup');

        const popupPhone = document.getElementById('popupPhone');
        const popupCount = document.getElementById('popupCount');
        const popupName = document.getElementById('popupName');
        const popupDate = document.getElementById('popupDate');
        const popupKategori = document.getElementById('popupKategori');

        document.querySelectorAll('.card').forEach(card => {
            card.addEventListener('click', () => {
                popupPhone.textContent = card.getAttribute('data-nomor');
                popupCount.textContent = card.getAttribute('data-total') + ' Panggilan';
                popupName.textContent = card.getAttribute('data-nama') || 'Pelapor';
                popupDate.textContent = card.getAttribute('data-waktu') || '-';
                popupKategori.textContent = card.getAttribute('data-kategori') || '-';

                popup.classList.remove('hidden');
            });
        });

        closeBtn.addEventListener('click', () => {
            popup.classList.add('hidden');
        });

        // Tutup jika klik di luar popup box
        popup.addEventListener('click', e => {
            if (!e.target.closest('.bg-[#809DD9]')) {
                popup.classList.add('hidden');
            }
        });
    </script>


    <script>
        const ctxDecisionTree = document.getElementById('decisionTreeChart')?.getContext('2d');
        if (ctxDecisionTree) {
            new Chart(ctxDecisionTree, {
                type: 'doughnut',
                data: {
                    labels: ['Benar', 'Salah'],
                    datasets: [{
                        data: [@json($benarDecisionTree), @json($salahDecisionTree)],
                        backgroundColor: ['#10b981', '#f87171'],
                        borderWidth: 1
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        title: {
                            display: true,
                            text: 'Hasil Evaluasi Model Decision Tree'
                        }
                    }
                }
            });
        }
    </script>


    <!-- TREN BULANAN -->
    <script>
        const trenCtx = document.getElementById('trenBulananChart')?.getContext('2d');
        if (trenCtx) {
            new Chart(trenCtx, {
                type: 'line',
                data: {
                    labels: @json($labels ?? []),
                    datasets: [{
                            label: 'Prank',
                            data: @json($dataPrank ?? []),
                            borderColor: '#ef4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.2)',
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Pengaduan',
                            data: @json($dataPengaduan ?? []),
                            borderColor: '#10b981',
                            backgroundColor: 'rgba(16, 185, 129, 0.2)',
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        title: {
                            display: true,
                            text: 'Tren Bulanan Jumlah Panggilan'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            precision: 0
                        }
                    }
                }
            });
        }


        const ctxKategori = document.getElementById('kategoriChart')?.getContext('2d');
        if (ctxKategori) {
            new Chart(ctxKategori, {
                type: 'pie',
                data: {
                    labels: ['Prank', 'Pengaduan'],
                    datasets: [{
                        label: 'Prediksi Kategori oleh Decision Tree',
                        data: @json([$jumlahPrediksiPrank ?? 0, $jumlahPrediksiPengaduan ?? 0]),
                        backgroundColor: ['#f87171', '#34d399'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: false,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        title: {
                            display: true,
                            text: 'Distribusi Prediksi Kategori (Decision Tree)'
                        }
                    }
                }
            });
        }
    </script>

    <script>
        const ctxJam = document.getElementById('jamChart').getContext('2d');
        new Chart(ctxJam, {
            type: 'bar',
            data: {
                labels: @json($labelsJam),
                datasets: [{
                    label: 'Jumlah Panggilan',
                    data: @json($dataJam),
                    backgroundColor: 'rgba(255, 99, 132, 0.7)',
                    borderRadius: 6
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Jam (24 Jam)'
                        }
                    }
                }
            }
        });
    </script>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @if (session('logout_success'))
    <script>
        Swal.fire({
            icon: 'info',
            title: 'Logout Berhasil!',
            text: '{{ session("logout_success") }}',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true
        });
    </script>
    @endif
</body>

</html>