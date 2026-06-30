<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between">
                <div style="justify-content: center;">
                    <img src="{{ asset('assetss/images/LAMBANG_KABUPATEN_KARAWANG.svg') }}" alt="Logo" style="height: 60px;">
                </div>
                <div class="toggler">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>

        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>

                <li class="sidebar-item {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                    <a href="{{ url('admin/dashboard') }}" class='sidebar-link'>
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-item {{ Request::is('admin/prodes') ? 'active' : '' }}">
                    <a href="{{ url('admin/prodes') }}" class='sidebar-link'>
                        <i class="bi bi-info-square-fill"></i>
                        <span>Profile Desa</span>
                    </a>
                </li>
                <li class="sidebar-item has-sub {{ Request::is('admin/dataumkm') || Request::is('admin/kelolaumkm') ? 'active' : '' }}">
                    <a href="#" class='sidebar-link'>
                        <i class="bi bi-wallet-fill"></i>
                        <span>UMKM</span>
                    </a>
                    <ul class="submenu {{ Request::is('admin/dataumkm') || Request::is('admin/kelolaumkm') ? 'active' : '' }}">
                        <li class="submenu-item {{ Request::is('admin/dataumkm') ? 'active' : '' }}">
                            <a href="{{ url('admin/dataumkm') }}">Data UMKM</a>
                        </li>
                        <li class="submenu-item {{ Request::is('admin/kelolaumkm') ? 'active' : '' }}">
                            <a href="{{ url('admin/kelolaumkm') }}">Kelola UMKM</a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item has-sub {{ Request::is('admin/datawisata') || Request::is('admin/kelolawisata') ? 'active' : '' }}">
                    <a href="#" class='sidebar-link'>
                        <i class="bi bi-droplet-fill"></i>
                        <span>Wisata</span>
                    </a>
                    <ul class="submenu {{ Request::is('admin/datawisata') || Request::is('admin/kelolawisata') ? 'active' : '' }}">
                        <li class="submenu-item {{ Request::is('admin/datawisata') ? 'active' : '' }}">
                            <a href="{{ url('admin/datawisata') }}">Data Wisata</a>
                        </li>
                        <li class="submenu-item {{ Request::is('admin/kelolawisata') ? 'active' : '' }}">
                            <a href="{{ url('admin/kelolawisata') }}">Kelola Wisata</a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item has-sub {{ Request::is('admin/databerita') || Request::is('admin/kelolaberita') ? 'active' : '' }}">
                    <a href="#" class='sidebar-link'>
                        <i class="bi bi-newspaper"></i>
                        <span>Berita</span>
                    </a>
                    <ul class="submenu {{ Request::is('admin/databerita') || Request::is('admin/kelolaberita') ? 'active' : '' }}">
                        <li class="submenu-item {{ Request::is('admin/databerita') ? 'active' : '' }}">
                            <a href="{{ url('admin/databerita') }}">Data Berita</a>
                        </li>
                        <li class="submenu-item {{ Request::is('admin/kelolaberita') ? 'active' : '' }}">
                            <a href="{{ url('admin/kelolaberita') }}">Kelola Berita</a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item">
                    <a href="{{ url('home') }}" class='sidebar-link'>
                        <i class="bi bi-box-arrow-in-left"></i>
                        <span>Logout</span>
                    </a>
                </li>
                <li class="sidebar-item {{ Request::is('admin/tambahuser') ? 'active' : '' }}">
                    <a href="{{ url('admin/tambahuser') }}" class='sidebar-link'>
                        <i class="bi bi-person"></i>
                        <span>Tambah Pengguna</span>
                    </a>
                </li>
            </ul>
        </div>

        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>