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
                            <h3>Profile Desa</h3>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Profile Desa</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <section class="section">
                    <div class="card">
                        <div class="card-header" style="text-align: center;">
                            <h4>Logo</h4>
                        </div>
                        
                        <div class="card-body">
                            <button class="badge bg-success" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaltambahgambar">Tambah</button>
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>   
                                        <th>Gambar</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><img src="{{ asset('assetss/images/LAMBANG_KABUPATEN_KARAWANG.svg') }}" alt="Logo" style="height: 150px;"></td>
                                        <td>
                                            <div style="display: flex;">
                                                <button class="badge bg-warning" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#editgambarmodal">edit</button>
                                                <button class="badge bg-danger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#hapusgambarmodal">hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header" style="text-align: center;">
                            <h4>Tentang Desa</h4>
                        </div>
                        <div class="card-body">
                            <button class="badge bg-success" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaltambahtentangdesa">Tambah</button>
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>   
                                        <th>Tentang Desa</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Desa Mekarbuana, terletak di bagian paling selatan kecamatan Tegalwaru, Kabupaten Karawang, merupakan oasis hijau yang menawarkan keindahan alam yang menakjubkan di tengah reputasi Karawang sebagai pusat industri. Desa ini dikelilingi oleh pemandangan sawah yang subur, kebun kopi yang harum, kebun durian yang lebat, serta keberadaan Gunung Sanggabuana yang menjulang tinggi. Keindahan alam yang masih asri ini membuat Desa Mekarbuana menjadi tujuan wisata yang menarik bagi mereka yang mencari kedamaian dan keindahan alam yang alami. Selain itu, air terjun yang terletak di desa ini menambah daya tarik tersendiri bagi para pengunjung yang ingin merasakan segarnya air pegunungan.</td>
                                        <td>
                                            <div class="feature-box orange" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaledittentangdesa">
                                                <button class="badge bg-warning">edit</button>
                                            </div>
                                            <div class="feature-box orange" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalhapustentangdesa">
                                                <button class="badge bg-danger">hapus</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header" style="text-align: center;">
                            <h4>Wisata Unggulan</h4>
                        </div>
                        <div class="card-body">
                            <div class="feature-box orange" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaltambahwisataunggulan">
                                <button class="badge bg-success">Tambah</button>
                            </div>
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>   
                                        <th>Nama Wisata</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Kampung Turis</td>
                                        <td>
                                            <button class="badge bg-warning" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaleditwisataunggulan">edit</button>
                                            <button class="badge bg-danger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalhapuswisataunggulan">hapus</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="card-header" style="text-align: center;">
                            <h4>Perangkat Desa</h4>
                        </div>
                        <div class="card-body">
                            <button class="badge bg-success" class="badge bg-danger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaltambahperangkat">Tambah</button>
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>Foto</th>
                                        <th>Nama</th>
                                        <th>Jabatan</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><img src="{{ asset('assetss/images/kades.jpg') }}" alt="" style="width:110px; height:80px; border-radius: 10px; margin-bottom: 10px;"></td>
                                        <td>Pak Kades Mekarbuana</td>
                                        <td>Kepala Desa</td>
                                        <td>
                                            <button class="badge bg-warning" class="badge bg-success" class="badge bg-danger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaleditperangkat">edit</button>
                                            <button class="badge bg-danger" class="badge bg-success" class="badge bg-danger" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalhapusperangkat">hapus</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </section>
            </div>

            @include('partials.footer')