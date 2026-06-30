<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data UMKM</title>

    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assetss/css/bootstrap.css') }}">

    <link rel="stylesheet" href="{{ asset('assetss/vendors/simple-datatables/style.css') }}">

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
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>Kelola UMKM</h3>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Data UMKM</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <section class="section">
                    <div class="card">
                        <div class="card-header">
                            Kelola data UMKM Desa
                        </div>
                        <div class="card-body">
                            <button class="badge bg-success" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaltambahumkm">Tambah</button>
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>Nama Pengusaha</th>
                                        <th>Foto Produk</th>
                                        <th>Nama Produk</th>
                                        <th>No. HP</th>
                                        <th>Lokasi</th>
                                        <th>Deskripsi</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Ibu Iroh</td>
                                        <td><img src="{{ asset('assetss/images/kue.jpeg') }}" style="width:110px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img></td>
                                        <td>Keripik Iroh</td>
                                        <td>085897634827</td>
                                        <td>Dusun 3 RT/RW 017/696 Desa Mekarbuana</td>
                                        <td>Menjual berbagai macam keripik seperti pisang, singkong dan kentang</td>
                                        <td>
                                            <span class="badge bg-success">Aktif</span>
                                        </td>
                                        <td>
                                            <button class="badge bg-warning" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaleditumkm">edit</button>
                                            <button class="badge bg-danger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalhapusumkm">hapus</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Ibu Iroh</td>
                                        <td><img src="{{ asset('assetss/images/kue.jpeg') }}" style="width:110px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img></td>
                                        <td>Keripik Iroh</td>
                                        <td>085897634827</td>
                                        <td>Dusun 3 RT/RW 017/696 Desa Mekarbuana</td>
                                        <td>Menjual berbagai macam keripik seperti pisang, singkong dan kentang</td>
                                        <td>
                                            <span class="badge bg-success">Aktif</span>
                                        </td>
                                        <td>
                                            <button class="badge bg-warning" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaleditumkm">edit</button>
                                            <button class="badge bg-danger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalhapusumkm">hapus</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Ibu Iroh</td>
                                        <td><img src="{{ asset('assetss/images/kue.jpeg') }}" style="width:110px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img></td>
                                        <td>Keripik Iroh</td>
                                        <td>085897634827</td>
                                        <td>Dusun 3 RT/RW 017/696 Desa Mekarbuana</td>
                                        <td>Menjual berbagai macam keripik seperti pisang, singkong dan kentang</td>
                                        <td>
                                            <span class="badge bg-success">Aktif</span>
                                        </td>
                                        <td>
                                            <button class="badge bg-warning" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaleditumkm">edit</button>
                                            <button class="badge bg-danger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalhapusumkm">hapus</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Ibu Iroh</td>
                                        <td><img src="{{ asset('assetss/images/kue.jpeg') }}" style="width:110px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img></td>
                                        <td>Keripik Iroh</td>
                                        <td>085897634827</td>
                                        <td>Dusun 3 RT/RW 017/696 Desa Mekarbuana</td>
                                        <td>Menjual berbagai macam keripik seperti pisang, singkong dan kentang</td>
                                        <td>
                                            <span class="badge bg-success">Aktif</span>
                                        </td>
                                        <td>
                                            <button class="badge bg-warning" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaleditumkm">edit</button>
                                            <button class="badge bg-danger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalhapusumkm">hapus</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Ibu Iroh</td>
                                        <td><img src="{{ asset('assetss/images/kue.jpeg') }}" style="width:110px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img></td>
                                        <td>Keripik Iroh</td>
                                        <td>085897634827</td>
                                        <td>Dusun 3 RT/RW 017/696 Desa Mekarbuana</td>
                                        <td>Menjual berbagai macam keripik seperti pisang, singkong dan kentang</td>
                                        <td>
                                            <span class="badge bg-success">Aktif</span>
                                        </td>
                                        <td>
                                            <button class="badge bg-warning" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaleditumkm">edit</button>
                                            <button class="badge bg-danger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalhapusumkm">hapus</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Ibu Iroh</td>
                                        <td><img src="{{ asset('assetss/images/kue.jpeg') }}" style="width:110px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img></td>
                                        <td>Keripik Iroh</td>
                                        <td>085897634827</td>
                                        <td>Dusun 3 RT/RW 017/696 Desa Mekarbuana</td>
                                        <td>Menjual berbagai macam keripik seperti pisang, singkong dan kentang</td>
                                        <td>
                                            <span class="badge bg-success">Aktif</span>
                                        </td>
                                        <td>
                                            <button class="badge bg-warning" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaleditumkm">edit</button>
                                            <button class="badge bg-danger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalhapusumkm">hapus</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </section>
            </div>

            @include('partials.footer')