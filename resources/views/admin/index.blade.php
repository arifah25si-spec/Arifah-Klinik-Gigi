{{-- start html --}}
<!DOCTYPE html>
<html lang="id">

<head>
    {{-- start meta --}}
    <meta charset="utf-8">
    <title>@yield('title', 'Dashboard') - Klinik Gigi Ari Dental Care</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard Admin Klinik Gigi Ari Dental Care">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- end meta --}}

    <!-- Favicon -->
    <link href="{{ asset('assets-admin/img/favicon.ico') }}" rel="icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS Libraries -->
    <link href="{{ asset('assets-admin/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="{{ asset('assets-admin/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Dashmin CSS -->
    <link href="{{ asset('assets-admin/css/style.css') }}" rel="stylesheet">
</head>

@php
    // Foto profil user yang login (kalau belum ada, pakai foto default)
    $fotoUser = Auth::user()->profile_picture
        ? asset('storage/' . Auth::user()->profile_picture)
        : asset('assets-admin/img/user.jpg');
@endphp

<body>

    {{-- start container --}}
    <div class="container-fluid position-relative bg-white d-flex p-0">

        <!-- Spinner -->
        <div id="spinner"
            class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50
                d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        <!-- SIDEBAR -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">

                <!-- Logo Klinik -->
                <a href="{{ route('dashboard') }}" class="navbar-brand mx-4 mb-3">
                    <img src="{{ asset('assets-admin/img/logo-ari-dental-care.jpg') }}"
                         alt="Klinik Gigi Ari Dental Care"
                         style="max-width: 190px; height: auto; mix-blend-mode: multiply;">
                </a>

                <!-- Profil User (foto dari database) -->
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="{{ $fotoUser }}" alt="Foto {{ Auth::user()->name }}"
                            style="width: 40px; height: 40px; object-fit: cover;">

                        <div
                            class="bg-success rounded-circle border border-2 border-white
                                position-absolute end-0 bottom-0 p-1">
                        </div>
                    </div>

                    <div class="ms-3">
                        <h6 class="mb-0">{{ Auth::user()->name }}</h6>
                        <span>{{ ucfirst(Auth::user()->role) }}</span>
                    </div>
                </div>

                <!-- Menu Sidebar -->
                <div class="navbar-nav w-100">

                    <a href="{{ route('dashboard') }}"
                        class="nav-item nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa fa-tachometer-alt me-2"></i>
                        Dashboard
                    </a>

                    <a href="{{ route('pasien.index') }}"
                        class="nav-item nav-link {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                        <i class="fa fa-user-injured me-2"></i>
                        Data Pasien
                    </a>

                    <a href="{{ route('dokter.index') }}"
                        class="nav-item nav-link {{ request()->routeIs('dokter.*') ? 'active' : '' }}">
                        <i class="fa fa-user-md me-2"></i>
                        Data Dokter
                    </a>

                    <a href="{{ route('layanan.index') }}"
                        class="nav-item nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
                        <i class="fa fa-tooth me-2"></i>
                        Data Layanan
                    </a>

                    <a href="{{ route('kategori-layanan.index') }}"
                        class="nav-item nav-link {{ request()->routeIs('kategori-layanan.*') ? 'active' : '' }}">
                        <i class="fa fa-list me-2"></i>
                        Kategori Layanan
                    </a>

                    <a href="{{ route('jadwal.index') }}"
                        class="nav-item nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
                        <i class="fa fa-calendar-alt me-2"></i>
                        Jadwal Praktik
                    </a>

                    <a href="{{ route('user.index') }}"
                        class="nav-item nav-link {{ request()->routeIs('user.*') ? 'active' : '' }}">
                        <i class="fa fa-user me-2"></i>
                        Data User
                    </a>

                    <a href="{{ route('profile.show') }}"
                        class="nav-item nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="fa fa-id-card me-2"></i>
                        Profil Saya
                    </a>

                </div>
            </nav>
        </div>
        <!-- SIDEBAR END -->

        <!-- CONTENT -->
        <div class="content">

            <!-- TOP NAVBAR -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">

                <a href="{{ route('dashboard') }}" class="navbar-brand d-flex d-lg-none me-4">
                    <img src="{{ asset('assets-admin/img/logo-ari-dental-care.jpg') }}"
                         alt="Klinik Gigi Ari Dental Care"
                         style="height: 36px; width: auto;">
                </a>

                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>

                <form class="d-none d-md-flex ms-4" action="#" method="GET">
                    <input class="form-control border-0" type="search" name="search" placeholder="Cari...">
                </form>

                <div class="navbar-nav align-items-center ms-auto">

                    <!-- Notifikasi -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-bell me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Notifikasi</span>
                        </a>

                        <div
                            class="dropdown-menu dropdown-menu-end bg-light border-0
                                rounded-0 rounded-bottom m-0">
                            <span class="dropdown-item">
                                Belum ada notifikasi.
                            </span>
                        </div>
                    </div>

                    <!-- Profil -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="{{ $fotoUser }}"
                                alt="Foto {{ Auth::user()->name }}"
                                style="width: 40px; height: 40px; object-fit: cover;">
                            <span class="d-none d-lg-inline-flex">{{ Auth::user()->name }}</span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <span class="dropdown-item">{{ ucfirst(Auth::user()->role) }}</span>
                            <span class="dropdown-item">{{ session('last_login') }}</span>

                            <a href="{{ route('profile.show') }}" class="dropdown-item">Profil Saya</a>
                            <a href="{{ route('profile.edit') }}" class="dropdown-item">Edit Foto Profil</a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                        </div>
                    </div>

                </div>
            </nav>
            <!-- TOP NAVBAR END -->

            <!-- HALAMAN DASHBOARD -->
            @hasSection('content')
                @yield('content')
            @else
                <div class="container-fluid pt-4 px-4">

                    <!-- Judul -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h3 class="mb-2">Dashboard Klinik Gigi</h3>
                            <p class="text-muted">
                                Selamat datang di sistem informasi Klinik Gigi Ari Dental Care.
                            </p>
                        </div>
                    </div>

                    <!-- Ringkasan -->
                    <div class="row g-4">

                        <div class="col-sm-6 col-xl-4">
                            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                                <i class="fa fa-user-injured fa-3x text-primary"></i>
                                <div class="ms-3">
                                    <p class="mb-2">Data Pasien</p>
                                    <a href="{{ route('pasien.index') }}" class="btn btn-sm btn-primary">
                                        Kelola Pasien
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-4">
                            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                                <i class="fa fa-user fa-3x text-primary"></i>
                                <div class="ms-3">
                                    <p class="mb-2">Data User</p>
                                    <a href="{{ route('user.index') }}" class="btn btn-sm btn-primary">
                                        Kelola User
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-4">
                            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                                <i class="fa fa-user-md fa-3x text-primary"></i>
                                <div class="ms-3">
                                    <p class="mb-2">Data Dokter</p>
                                    <a href="{{ route('dokter.index') }}" class="btn btn-sm btn-primary">
                                        Kelola Dokter
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6 col-xl-4">
                            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                                <i class="fa fa-tooth fa-3x text-primary"></i>
                                <div class="ms-3">
                                    <p class="mb-2">Data Layanan</p>
                                    <a href="{{ route('layanan.index') }}" class="btn btn-sm btn-primary">
                                        Kelola Layanan
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Menu Pengelolaan -->
                    <div class="row g-4 mt-2">
                        <div class="col-12">
                            <div class="bg-light rounded p-4">
                                <h5 class="mb-3">Pengelolaan Data Klinik</h5>
                                <p class="mb-3">
                                    Pilih menu di bawah ini untuk mengelola data klinik.
                                </p>

                                <a href="{{ route('pasien.index') }}" class="btn btn-primary me-2 mb-2">
                                    <i class="fa fa-users me-2"></i>Data Pasien
                                </a>

                                <a href="{{ route('dokter.index') }}" class="btn btn-primary me-2 mb-2">
                                    <i class="fa fa-user-md me-2"></i>Data Dokter
                                </a>

                                <a href="{{ route('layanan.index') }}" class="btn btn-primary me-2 mb-2">
                                    <i class="fa fa-tooth me-2"></i>Data Layanan
                                </a>

                                <a href="{{ route('kategori-layanan.index') }}" class="btn btn-primary me-2 mb-2">
                                    <i class="fa fa-list me-2"></i>Kategori Layanan
                                </a>

                                <a href="{{ route('jadwal.index') }}" class="btn btn-primary mb-2">
                                    <i class="fa fa-calendar-alt me-2"></i>Jadwal Praktik
                                </a>

                            </div>
                        </div>
                    </div>

                </div>
            @endif
            <!-- HALAMAN DASHBOARD END -->

            <!-- FOOTER -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; {{ date('Y') }}
                            <a href="{{ route('dashboard') }}">Klinik Gigi Ari Dental Care</a>.
                            All Rights Reserved.
                        </div>

                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            Designed By
                            <a href="https://htmlcodex.com">HTML Codex</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- FOOTER END -->

        </div>
        <!-- CONTENT END -->

        <!-- Back To Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
            <i class="bi bi-arrow-up"></i>
        </a>

    </div>
    {{-- end container --}}

    <!-- JAVASCRIPT -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('assets-admin/lib/chart/chart.min.js') }}"></script>
    <script src="{{ asset('assets-admin/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets-admin/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets-admin/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets-admin/lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets-admin/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
    <script src="{{ asset('assets-admin/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>

    <script src="{{ asset('assets-admin/js/main.js') }}"></script>

    {{-- Script tambahan dari halaman anak (dipakai untuk preview foto) --}}
    @stack('scripts')

</body>

</html>
{{-- end html --}}
