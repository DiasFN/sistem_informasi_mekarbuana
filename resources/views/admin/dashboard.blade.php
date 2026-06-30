<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assetss/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assetss/vendors/iconly/bold.css') }}">
    <link rel="stylesheet" href="{{ asset('assetss/vendors/perfect-scrollbar/perfect-scrollbar.css') }}">
    <link rel="stylesheet" href="{{ asset('assetss/vendors/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assetss/css/app.css') }}">
    <link rel="shortcut icon" href="{{ asset('assetss/images/favicon.svg') }}" type="image/x-icon">
</head>

<body>
    <div id="app">
        @include('partials.sidebar')

        <div id="main">
            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
            </header>

            <div class="page-heading">
                <h3>Dashboard</h3>
            </div>

            <div class="page-content">
                <section class="row">
                    <!-- KIRI -->
                    <div class="col-12 col-lg-9">
                        <div class="row">
                            <!-- Box UMKM -->
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon purple">
                                                    <i class="iconly-boldShow"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h6 class="text-muted font-semibold">Jumlah UMKM</h6>
                                                <h6 class="font-extrabold mb-0">112.000</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Box Wisata -->
                            <div class="col-6 col-lg-3 col-md-6">
                                <div class="card">
                                    <div class="card-body px-3 py-4-5">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="stats-icon blue">
                                                    <i class="iconly-boldProfile"></i>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h6 class="text-muted font-semibold">Jumlah Wisata</h6>
                                                <h6 class="font-extrabold mb-0">183.000</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Grafik UMKM -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Jumlah UMKM</h4>
                                    </div>
                                    <div class="card-body">
                                        <div id="chart-profile-visit"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Grafik Wisata + Terakhir Aktif -->
                        <div class="row">
                            <div class="col-12 col-xl-4">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Jumlah Tempat Wisata</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="d-flex align-items-center">
                                                    <svg class="bi text-success" width="32" height="32" fill="blue" style="width:10px">
                                                        <use xlink:href="{{ asset('assetss/vendors/bootstrap-icons/bootstrap-icons.svg#circle-fill') }}" />
                                                    </svg>
                                                    <h5 class="mb-0 ms-3">2025</h5>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <h5 class="mb-0">6</h5>
                                            </div>
                                            <div class="col-12">
                                                <div id="chart-america"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tabel Aktivitas -->
                            <div class="col-12 col-xl-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Terakhir Aktif</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover table-lg">
                                                <thead>
                                                    <tr>
                                                        <th>Nama</th>
                                                        <th>Waktu</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td class="col-3">
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar avatar-md">
                                                                    <img src="{{ asset('assetss/images/faces/5.jpg') }}">
                                                                </div>
                                                                <p class="font-bold ms-3 mb-0">Abdurahman</p>
                                                            </div>
                                                        </td>
                                                        <td class="col-auto">
                                                            <p class="mb-0">aktif 2 jam lalu</p>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td class="col-3">
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar avatar-md">
                                                                    <img src="{{ asset('assetss/images/faces/2.jpg') }}">
                                                                </div>
                                                                <p class="font-bold ms-3 mb-0">Siti</p>
                                                            </div>
                                                        </td>
                                                        <td class="col-auto">
                                                            <p class="mb-0">aktif 3 jam lalu</p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KANAN -->
                    <div class="col-12 col-lg-3">
                        <!-- Card Profile -->
                        <div class="card" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalprofile">
                            <div class="card-body py-4 px-5">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-xl">
                                        <img src="{{ asset('assetss/images/faces/1.jpg') }}" alt="Face 1">
                                    </div>
                                    <div class="ms-3 name">
                                        <h5 class="font-bold">Kepala Desa</h5>
                                        <h6 class="text-muted mb-0">pakades@gmail.com</h6>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Admin -->
                        <div class="card">
                            <div class="card-header">
                                <h4>Admin</h4>
                            </div>
                            <div class="card-content pb-4">
                                <div class="recent-message d-flex px-4 py-3">
                                    <div class="avatar avatar-lg">
                                        <img src="{{ asset('assetss/images/faces/4.jpg') }}">
                                    </div>
                                    <div class="name ms-4">
                                        <h5 class="mb-1">Abdurahman</h5>
                                        <h6 class="text-muted mb-0">abdurahman@gmail.com</h6>
                                    </div>
                                </div>
                                <div class="recent-message d-flex px-4 py-3">
                                    <div class="avatar avatar-lg">
                                        <img src="{{ asset('assetss/images/faces/5.jpg') }}">
                                    </div>
                                    <div class="name ms-4">
                                        <h5 class="mb-1">Siti</h5>
                                        <h6 class="text-muted mb-0">siti@gmail.com</h6>
                                    </div>
                                </div>
                                <div class="recent-message d-flex px-4 py-3">
                                    <div class="avatar avatar-lg">
                                        <img src="{{ asset('assetss/images/faces/1.jpg') }}">
                                    </div>
                                    <div class="name ms-4">
                                        <h5 class="mb-1">Kepala Desa</h5>
                                        <h6 class="text-muted mb-0">pakades@gmail.com</h6>
                                    </div>
                                </div>
                                <div class="px-4">
                                    <button class='btn btn-block btn-xl btn-light-primary font-bold mt-3' data-bs-toggle="modal" data-bs-target="#modallihatuser">Lihat Lainnya</button>
                                </div>
                            </div>
                        </div>

                        <!-- Card Berita -->
                        <div class="card">
                            <div class="card-header">
                                <h4>Berita Terbaru</h4>
                            </div>
                            <div class="card-body p-0">
                                <div id="carouselBerita" class="carousel slide" data-bs-ride="carousel" data-bs-interval="10000">
                                    <div class="carousel-inner">
                                        <div class="carousel-item active text-center p-3">
                                            <img src="{{ asset('assetss/images/kades.jpg') }}" alt="Berita 1" class="img-fluid rounded mb-3" style="height:200px; width:220px;">
                                            <h6>Kenaikan Jabatan</h6>
                                        </div>
                                        <div class="carousel-item text-center p-3">
                                            <img src="{{ asset('assetss/images/faces/2.jpg') }}" alt="Berita 2" class="img-fluid rounded mb-3" style="height:200px; width:220px;">
                                            <h6>Festival Mekarbuana 2025</h6>
                                        </div>
                                        <!-- Tambah berita lagi jika perlu -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            @include('partials.footer')
