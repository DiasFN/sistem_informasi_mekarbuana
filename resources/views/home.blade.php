<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Index - iLanding Bootstrap Template</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">

    <!-- =======================================================
    * Template Name: iLanding
    * Template URL: https://bootstrapmade.com/ilanding-bootstrap-landing-page-template/
    * Updated: Nov 12 2024 with Bootstrap v5.3.3
    * Author: BootstrapMade.com
    * License: https://bootstrapmade.com/license/
    ======================================================== -->
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center fixed-top">
        <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

        <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
            <!-- Uncomment the line below if you also wish to use an image logo -->
            <!-- <img src="assets/img/logo.png" alt=""> -->
            <h1 class="sitename">Desa Mekarbuana</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="#hero" class="active">Home</a></li>
                <li><a href="#about">Tentang Desa</a></li>
                <li><a href="#umkm">UMKM</a></li>
                <li><a href="#wisata">Wisata</a></li>
                <li><a href="#berita">Berita</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <!-- <a class="btn-getstarted" href="index.html#about">Login</a> -->

        </div>
    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content" data-aos="fade-up" data-aos-delay="200">

                <h1 class="mb-4">
                    Selamat Datang di Website Resmi<br>
                    Desa Mekarbuana<br>
                    <span class="accent-text">Kecamatan Tegalwaru</span>
                </h1>

                <div class="hero-buttons">
                    <a href="admin/login" class="btn btn-primary me-0 me-sm-2 mx-1">Masuk</a>
                    <a href="https://youtu.be/OdGsTRjEtrc?si=Peo6cpTZvCXxJ7cZ" class="btn btn-link mt-2 mt-sm-0 glightbox">
                    <i class="bi bi-play-circle me-1"></i>
                    Profile Desa
                    </a>
                </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-image" data-aos="zoom-out" data-aos-delay="300">
                    <img src="assets/img/LAMBANG_KABUPATEN_KARAWANG.svg" style="width: 50%;" alt="Hero Image" class="img-fluid">
                </div>
            </div>
            </div>

        </div>

        </section><!-- /Hero Section -->

        <!-- About Section -->
        <section id="about" class="about section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4 align-items-center justify-content-between">

            <div class="col-xl-5" data-aos="fade-up" data-aos-delay="200">
                <h2 class="about-meta">TENTANG DESA MEKARBUANA</h2>
                <h2 class="about-title"></h2>
                <p class="about-description">Desa Mekarbuana, terletak di bagian paling selatan kecamatan Tegalwaru, Kabupaten Karawang, merupakan oasis hijau yang menawarkan keindahan alam yang menakjubkan di tengah reputasi Karawang sebagai pusat industri. Desa ini dikelilingi oleh pemandangan sawah yang subur, kebun kopi yang harum, kebun durian yang lebat, serta keberadaan Gunung Sanggabuana yang menjulang tinggi. Keindahan alam yang masih asri ini membuat Desa Mekarbuana menjadi tujuan wisata yang menarik bagi mereka yang mencari kedamaian dan keindahan alam yang alami. Selain itu, air terjun yang terletak di desa ini menambah daya tarik tersendiri bagi para pengunjung yang ingin merasakan segarnya air pegunungan.</p>
                <div class="row feature-list-wrapper">
                    <span class="about-meta">Wisata Unggulan</span>
                    <div class="col-md-6">
                        <ul class="feature-list">
                        <li><i class="bi bi-check-circle-fill"></i> Gunung Sanggabuana </li>
                        <li><i class="bi bi-check-circle-fill"></i> Curug Cigentis  </li>
                        <li><i class="bi bi-check-circle-fill"></i> Curug Bandung </li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="feature-list">
                        <li><i class="bi bi-check-circle-fill"></i> Kebun Kopi </li>
                        <li><i class="bi bi-check-circle-fill"></i> Kebun Durian </li>
                        <li><i class="bi bi-check-circle-fill"></i> Kampung Turis </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-xl-6" data-aos="fade-up" data-aos-delay="300">
                <div class="image-wrapper" >
                    <div class="images position-relative" data-aos="zoom-out" data-aos-delay="400">
                        <img src="assets/img/kantordesa.jpeg" alt="Business Meeting" class="img-fluid main-image rounded-4" style="width:600px; height:400px; border-radius: 10px; margin-bottom: 10px;">
                    </div>
                </div>
            </div>
            </div>

        </div>
        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Perangkat Desa</h2>
        </div><!-- End Section Title -->

        <!-- Features Cards Section -->
        <div id="features-cards" class="features-cards section">
            <div class="container">
                <div class="row gy-4">
                    <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                        <div class="feature-box orange" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalperangkat">
                            <div style="text-align: center;">
                                <img src="assets/img/kades.jpg" style="width:250px; height:200px; border-radius: 10px; margin-bottom: 10px;"></img>
                                <h5>Pak Kades Mekarbuana</h5>
                                <h4>Kepala Desa</h4>
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->
                    <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                        <div class="feature-box orange" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalperangkat">
                            <div style="text-align: center;">
                                <img src="assets/img/kades.jpg" style="width:250px; height:200px; border-radius: 10px; margin-bottom: 10px;"></img>
                                <h5>Pak Kades Mekarbuana</h5>
                                <h4>Kepala Desa</h4>
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->
                    <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                        <div class="feature-box orange" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalperangkat">
                            <div style="text-align: center;">
                                <img src="assets/img/kades.jpg" style="width:250px; height:200px; border-radius: 10px; margin-bottom: 10px;"></img>
                                <h5>Pak Kades Mekarbuana</h5>
                                <h4>Kepala Desa</h4>
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->
                    <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                        <div class="feature-box orange" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalperangkat">
                            <div style="text-align: center;">
                                <img src="assets/img/kades.jpg" style="width:250px; height:200px; border-radius: 10px; margin-bottom: 10px;"></img>
                                <h5>Pak Kades Mekarbuana</h5>
                                <h4>Kepala Desa</h4>
                            </div>
                        </div>
                    </div><!-- End Feature Borx-->
                </div>
            </div>
        </div><!-- /Features Cards Section -->

        </section><!-- /About Section -->

        <!-- Features Section -->
        <section id="umkm" class="about section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>UMKM Desa Mekarbuana</h2>
        </div><!-- End Section Title -->

        <!-- Features Cards Section -->
        <div id="features-cards" class="features-cards section">
            <div class="container">
                <div class="row gy-4">

                    <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                        <div class="feature-box orange" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalumkm">
                            <div style="text-align: center;">
                                <img src="assets/img/kue.jpeg" style="width:250px; height:200px; border-radius: 10px; margin-bottom: 10px;"></img>
                                <h4>Kue</h4>
                            </div>
                        <p>Consequuntur sunt aut quasi enim aliquam quae harum pariatur laboris nisi ut aliquip</p>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                        <div class="feature-box blue" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalumkm">
                            <div style="text-align: center;">
                                <img src="assets/img/selaiduren.jpeg" style="width:250px; height:200px; border-radius: 10px; margin-bottom: 10px;"></img>
                                <h4>Selai Duren</h4>
                            </div>
                        <p>Est autem dicta beatae suscipit. Sint veritatis et sit quasi ab aut inventore</p>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                        <div class="feature-box green" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalumkm">
                            <div style="text-align: center;">
                                <img src="assets/img/kopitubruk.jpeg" style="width:250px; height:200px; border-radius: 10px; margin-bottom: 10px;"></img>
                                <h4>Kopi Tubruk</h4>
                            </div>
                        <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt</p>
                        </div>
                    </div><!-- End Feature Borx-->

                    <div class="col-xl-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                        <div class="feature-box red" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalumkm">
                            <div style="text-align: center;">
                                <img src="assets/img/keripik.jpeg" style="width:250px; height:200px; border-radius: 10px; margin-bottom: 10px;"></img>
                                <h4>Keripik</h4>
                            </div>
                        <p>Aut suscipit aut cum nemo deleniti aut omnis. Doloribus ut maiores omnis facere</p>
                        </div>
                    </div><!-- End Feature Borx-->
                </div>
            </div>
        </div><!-- /Features Cards Section -->

        <!-- Services Section -->
        <section id="wisata" class="services section light-background">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Wisata</h2>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row g-4">

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card d-flex">
                    <div class="icon flex-shrink-0">
                        <img src="assets/img/sanggabuana.jpeg" style="width:70px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img>
                    </div>
                    <div>
                        <h3>Gunung Sanggabuana</h3>
                        <p>Provident nihil minus qui consequatur non omnis maiores. Eos accusantium minus dolores iure perferendis tempore et consequatur.</p>
                        <a class="read-more" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalwisata">Read More <i class="bi bi-arrow-right"></i></a>
                    </div>
                    </div>
                </div><!-- End Service Card -->

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-card d-flex">
                    <div class="icon flex-shrink-0">
                        <img src="assets/img/cigentis.jpeg" style="width:70px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img>
                    </div>
                    <div>
                        <h3>Curug Cigentis</h3>
                        <p>Ut autem aut autem non a. Sint sint sit facilis nam iusto sint. Libero corrupti neque eum hic non ut nesciunt dolorem.</p>
                        <a class="read-more" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalwisata">Read More <i class="bi bi-arrow-right"></i></a>
                    </div>
                    </div>
                </div><!-- End Service Card -->

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card d-flex">
                    <div class="icon flex-shrink-0">
                        <img src="assets/img/curugbandung.jpeg" style="width:70px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img>
                    </div>
                    <div>
                        <h3>Curug Bandung</h3>
                        <p>Ut excepturi voluptatem nisi sed. Quidem fuga consequatur. Minus ea aut. Vel qui id voluptas adipisci eos earum corrupti.</p>
                        <a class="read-more" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalwisata">Read More <i class="bi bi-arrow-right"></i></a>
                    </div>
                    </div>
                </div><!-- End Service Card -->

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="service-card d-flex">
                    <div class="icon flex-shrink-0">
                        <img src="assets/img/kebunduren.jpeg" style="width:70px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img>
                    </div>
                    <div>
                        <h3>Kebun Durian</h3>
                        <p>Non et temporibus minus omnis sed dolor esse consequatur. Cupiditate sed error ea fuga sit provident adipisci neque.</p>
                        <a class="read-more" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalwisata">Read More <i class="bi bi-arrow-right"></i></a>
                    </div>
                    </div>
                </div><!-- End Service Card -->

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card d-flex">
                    <div class="icon flex-shrink-0">
                        <img src="assets/img/kebunkopi.jpeg" style="width:70px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img>
                    </div>
                    <div>
                        <h3>Kebun Kopi</h3>
                        <p>Ut excepturi voluptatem nisi sed. Quidem fuga consequatur. Minus ea aut. Vel qui id voluptas adipisci eos earum corrupti.</p>
                        <a class="read-more" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalwisata">Read More <i class="bi bi-arrow-right"></i></a>
                    </div>
                    </div>
                </div><!-- End Service Card -->

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card d-flex">
                    <div class="icon flex-shrink-0">
                        <img src="assets/img/kampungturis.jpeg" style="width:70px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img>
                    </div>
                    <div>
                        <h3>Kampung Turis</h3>
                        <p>Ut excepturi voluptatem nisi sed. Quidem fuga consequatur. Minus ea aut. Vel qui id voluptas adipisci eos earum corrupti.</p>
                        <a class="read-more" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalwisata">Read More <i class="bi bi-arrow-right"></i></a>
                    </div>
                    </div>
                </div><!-- End Service Card -->

            </div>

        </div>

        </section><!-- /Services Section -->
        <section id="berita" class="services section light-background">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Berita</h2>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row g-4">

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                    <img src="assets/img/kades.jpg" style="width:70px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img>
                </div>
                <div>
                    <h3>Kenaikan Jabatan</h3>
                    <p>Provident nihil minus qui consequatur non omnis maiores. Eos accusantium minus dolores iure perferendis tempore et consequatur.</p>
                    <a class="read-more" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalberita">Read More <i class="bi bi-arrow-right"></i></a>
                </div>
                </div>
            </div><!-- End Service Card -->

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                    <img src="assets/img/gubernur.jpeg" style="width:70px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img>
                </div>
                <div>
                    <h3>Kedatangan Gubernur</h3>
                    <p>Ut autem aut autem non a. Sint sint sit facilis nam iusto sint. Libero corrupti neque eum hic non ut nesciunt dolorem.</p>
                    <a class="read-more" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalberita">Read More <i class="bi bi-arrow-right"></i></a>
                </div>
                </div>
            </div><!-- End Service Card -->

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                    <img src="assets/img/jalan.jpeg" style="width:70px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img>
                </div>
                <div>
                    <h3>Perbaikan Jalan</h3>
                    <p>Ut excepturi voluptatem nisi sed. Quidem fuga consequatur. Minus ea aut. Vel qui id voluptas adipisci eos earum corrupti.</p>
                    <a class="read-more" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalberita">Read More <i class="bi bi-arrow-right"></i></a>
                </div>
                </div>
            </div><!-- End Service Card -->

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                <div class="service-card d-flex">
                <div class="icon flex-shrink-0">
                    <img src="assets/img/mahasiswakkn.jpeg" style="width:70px; height:70px; border-radius: 10px; margin-bottom: 10px;"></img>
                </div>
                <div>
                    <h3>Kedatangan Mahasiswa KKN</h3>
                    <p>Non et temporibus minus omnis sed dolor esse consequatur. Cupiditate sed error ea fuga sit provident adipisci neque.</p>
                    <a class="read-more" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modalberita">Read More <i class="bi bi-arrow-right"></i></a>
                </div>
                </div>
            </div><!-- End Service Card -->

            </div>

        </div>

        </section>

    </main>

    <footer id="footer" class="footer">

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="footer" style="display: flex;">
                    <div class="col-lg-4 col-md-6 footer-about">
                        <a href="index.html" class="logo d-flex align-items-center">
                            <span class="sitename">Desa Mekarbuana</span>
                        </a>
                        <div class="footer-contact pt-3">
                            <p>Desa Mekarbuana, Kecamatan Tegalwaru,</p>
                            <p>Kabupaten Karawang, Jawa Barat</p>
                        </div>
                        <div class="social-links d-flex mt-4">
                            <a href=""><i class="bi bi-facebook"></i></a>
                            <a href="https://www.instagram.com/desa_mekarbuana?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="><i class="bi bi-instagram"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 footer-links">
                        <h4>Useful Links</h4>
                        <ul>
                            <li><a href="#hero" class="active">Home</a></li>
                            <li><a href="#about">Tentang Desa</a></li>
                            <li><a href="#umkm">UMKM</a></li>
                            <li><a href="#wisata">Wisata</a></li>
                            <li><a href="#berita">Berita</a></li>
                        </ul>
                    </div>
                    <div class="maps">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63419.331677267306!2d107.18342076261064!3d-6.558467719163991!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69a6ec235d7e07%3A0x5c07ca89e2824bd1!2sMekarbuana%2C%20Kec.%20Tegalwaru%2C%20Karawang%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1752855471117!5m2!1sid!2sid" width="600" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>

                </div>
            </div>
        </div>

        <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span> <strong class="px-1 sitename"> Mhs UBPK </strong> <span>All Rights Reserved</span></p>
        <div class="credits">
            <!-- All the links in the footer should remain intact. -->
            <!-- You can delete the links only if you've purchased the pro version. -->
            <!-- Licensing information: https://bootstrapmade.com/license/ -->
            <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
            Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a> Recreated by <a href="#">Mhs UBPK</a>
        </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>

    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>
    @include('partials.modal-umkm')
    @include('partials.modal-wisata')
    @include('partials.modal-berita')
    @include('partials.modal-perangkat')

</body>

</html>