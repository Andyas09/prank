<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laravel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        /* header {
            background-image: url('{{ asset(' img/image.png') }}');
            height: 15rem;
            background-position: center;
            background-repeat: no-repeat;
            background-size: 100%;
        } */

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
            background-color: white;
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
            left: 3%;
            font-size: 20px;
        }

        .judul-statistik {
            position: relative;
            left: 5%;
            font-size: 20px;
        }

        .login {
            position: relative;
            bottom: 10rem;
            z-index: 4;
            left: 45%;
            pointer-events: visible;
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
                left: 26.5rem;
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
                bottom: 1.1rem;

            }

            .logo-bidtik {
                width: 2rem;
            }

            .bidtik-title {
                font-size: 0.6rem;
            }

            .title-welcome {
                font-size: 1.4rem;
                position: relative;
                bottom: 0.5rem;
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
            <img class="logo-bidtik mb-2" src="{{ asset('img/logo.png') }}" alt="">
            <h6 class="text-white bidtik-title fw-bold ">BIDTIK</h6>
            <h1 class="text-white title-welcome mt-3 fw-bold ">Selamat Datang Di PrankBuster</h1>

            <a href="{{ route('admin.login') }}" class="text-white fw-bold login">
                <i class="bi bi-door-open-fill"></i>Masuk
            </a>
        </div>
    </header>

    <section class="p-4 section-1 ">
        <div class="">
            <div class="ranking ">
                <h2 class="fw-bold text-startjudul-rangking" style="color: #4665A4; ">Rangking Telepon Prank</h2>
                <div class="cards">
                    <div class="card d-flex flex-column justify-content-center gap-2  align-items-center">
                        <i class="bi bi-person-circle text-white "></i>

                        <div class="d-flex justify-content-center align-items-center p-2 gap-2" style="background-color: #4665A4; border-radius: 10px; height: 2.5rem;">
                            <i class="bi bi-telephone-fill "></i>
                            <p class="text-white telepon-user">0812xxxxxxx<span class="jumlah-panggilan"> (5x)</span></p>

                        </div>
                    </div>
                    <div class="card d-flex flex-column justify-content-center gap-2  align-items-center">
                        <i class="bi bi-person-circle text-white "></i>

                        <div class="d-flex justify-content-center align-items-center p-2 gap-2" style="background-color: #4665A4; border-radius: 10px; height: 2.5rem;">
                            <i class="bi bi-telephone-fill "></i>
                            <p class="text-white telepon-user">0812xxxxxxx<span class="jumlah-panggilan"> (5x)</span></p>

                        </div>
                    </div>
                    <div class="card d-flex flex-column justify-content-center gap-2  align-items-center">
                        <i class="bi bi-person-circle text-white "></i>

                        <div class="d-flex justify-content-center align-items-center p-2 gap-2" style="background-color: #4665A4; border-radius: 10px; height: 2.5rem;">
                            <i class="bi bi-telephone-fill "></i>
                            <p class="text-white telepon-user">0812xxxxxxx<span class="jumlah-panggilan"> (5x)</span></p>

                        </div>
                    </div>
                    <div class="card d-flex flex-column justify-content-center gap-2  align-items-center">
                        <i class="bi bi-person-circle text-white "></i>

                        <div class="d-flex justify-content-center align-items-center p-2 gap-2" style="background-color: #4665A4; border-radius: 10px; height: 2.5rem;">
                            <i class="bi bi-telephone-fill "></i>
                            <p class="text-white telepon-user">0812xxxxxxx<span class="jumlah-panggilan"> (5x)</span></p>

                        </div>
                    </div>
                    <div class="card d-flex flex-column justify-content-center gap-2  align-items-center">
                        <i class="bi bi-person-circle text-white "></i>

                        <div class="d-flex justify-content-center align-items-center p-2 gap-2" style="background-color: #4665A4; border-radius: 10px; height: 2.5rem;">
                            <i class="bi bi-telephone-fill "></i>
                            <p class="text-white telepon-user">0812xxxxxxx<span class="jumlah-panggilan"> (5x)</span></p>

                        </div>
                    </div>

                </div>
            </div>
    </section>

    <section class="p-3 overflow-x-hidden">
        <h2 class="fw-bold text-start judul-statistik" style="color: #4665A4;">Statistik Panggilan Prank</h2>

        <!-- Container khusus chart -->
        <div class="chart-container">
            <canvas id="kategoriChart"></canvas>
        </div>
    </section>

    <section class="p-3 overflow-x-hidden">
        <h2 class="fw-bold text-start judul-statistik" style="color: #4665A4;">Tren Bulanan Panggilan</h2>

        <div class="chart-container">
            <canvas id="trenBulananChart"></canvas>
        </div>
    </section>

    <div class="row mt-4">
        <h4 class="fw-bold text-primary text-center mb-4">Hasil Prediksi Kategori (2 Metode)</h4>

        <div class="col-md-6 mb-3">
            <div class="p-4 shadow-sm rounded bg-white">
                <h6 class="text-secondary">K-Nearest Neighbors</h6>
                <h5 class="fw-bold text-{{ $prediksiKNN === 'Prank' ? 'primary' : 'success' }}">{{ $prediksiKNN }}</h5>
                <p class="mb-0 small text-muted">
                    @if ($prediksiKNN === 'Prank')
                    Berdasarkan pola data terdekat, jumlah panggilan terbaru mirip dengan kategori Prank.
                    @elseif ($prediksiKNN === 'Pengaduan')
                    Berdasarkan pola data terdekat, jumlah panggilan terbaru cenderung mirip Pengaduan.
                    @else
                    {{ $prediksiKNN }}
                    @endif
                </p>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="p-4 shadow-sm rounded bg-white">
                <h6 class="text-secondary">Naive Bayes</h6>
                <h5 class="fw-bold text-{{ $prediksiNaive === 'Prank' ? 'primary' : 'success' }}">{{ $prediksiNaive }}</h5>
                <p class="mb-0 small text-muted">
                    @if ($prediksiNaive === 'Prank')
                    Berdasarkan probabilitas data historis, panggilan ini kemungkinan besar adalah Prank.
                    @elseif ($prediksiNaive === 'Pengaduan')
                    Berdasarkan distribusi historis, model mengklasifikasikan sebagai Pengaduan.
                    @else
                    {{ $prediksiNaive }}
                    @endif
                </p>
            </div>
        </div>
    </div>
    <section class="p-3 overflow-x-hidden">
        <h2 class="fw-bold text-start judul-statistik" style="color: #4665A4;">
            Frekuensi Semua Pelapor
        </h2>

        <div class="chart-container">
            <canvas id="chartFrekuensiSemuaPelapor"></canvas>
        </div>
    </section>





    <!-- Chart.js CDN harus diletakkan sebelum semua script yang menggunakan Chart -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctxSemua = document.getElementById('chartFrekuensiSemuaPelapor').getContext('2d');

        new Chart(ctxSemua, {
            type: 'bar',
            data: {
                labels: @json($labelPelapor),
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: @json($dataFrekuensi),
                    backgroundColor: '#60a5fa', // biru
                    borderColor: '#1d4ed8',
                    borderWidth: 1
                }]
            },
            options: {
                indexAxis: 'y', // horizontal bar chart
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Frekuensi Laporan per Nomor Telepon'
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>
    <script>
        const trenCtx = document.getElementById('trenBulananChart').getContext('2d');
        new Chart(trenCtx, {
            type: 'line',
            data: {
                labels: @json($labels),
                datasets: [{
                        label: 'Prank',
                        data: @json($dataPrank),
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.2)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Pengaduan',
                        data: @json($dataPengaduan),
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
    </script>

    <script>
        const ctx = document.getElementById('kategoriChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Prank', 'Pengaduan'],
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: @json([$jumlahPrank ?? 0, $jumlahPengaduan ?? 0]),
                    backgroundColor: ['#f87171', '#34d399'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    title: {
                        display: true,
                        text: 'Distribusi Kategori Panggilan'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>


</body>

</html>