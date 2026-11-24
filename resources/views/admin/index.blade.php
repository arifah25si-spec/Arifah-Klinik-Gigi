{{-- start html --}}
<!DOCTYPE html>
<html lang="id">

<head>
    {{-- start meta --}}
    <meta charset="utf-8">
    <title>@yield('title', 'Dashboard') - Klinik Gigi Arifah</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard Admin Klinik Gigi Arifah">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- end meta --}}

    {{-- start favicon --}}
    <!-- Favicon -->
    <link href="{{ asset('assets-admin/img/favicon.ico') }}" rel="icon">
    {{-- end favicon --}}

    {{-- start google fonts --}}
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- end google fonts --}}

    {{-- start icons --}}
    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    {{-- end icons --}}

    {{-- start css libraries --}}
    <!-- CSS Libraries -->
    <link href="{{ asset('assets-admin/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet">
    {{-- end css libraries --}}

    {{-- start bootstrap --}}
    <!-- Bootstrap -->
    <link href="{{ asset('assets-admin/css/bootstrap.min.css') }}" rel="stylesheet">
    {{-- end bootstrap --}}

    {{-- start dashmin css --}}
    <!-- Dashmin CSS -->
    <link href="{{ asset('assets-admin/css/style.css') }}" rel="stylesheet">
    {{-- end dashmin css --}}
</head>

<body>

    {{-- start container --}}
    <div class="container-fluid position-relative bg-white d-flex p-0">

        {{-- start spinner --}}
        <!-- Spinner -->
        <div id="spinner"
            class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50
                d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
        {{-- end spinner --}}

        {{-- start sidebar --}}
        <!-- SIDEBAR -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">

                {{-- start logo klinik --}}
                <!-- Logo Klinik -->
                <a href="{{ route('dashboard') }}" class="navbar-brand mx-4 mb-3">
                    <h4 class="text-primary">
                        <i class="fa fa-tooth me-2"></i>
                        KLINIK GIGI ARIFAH
                    </h4>
                </a>
                {{-- end logo klinik --}}

                {{-- start profil admin --}}
                <!-- Profil Admin -->
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="{{ asset('assets-admin/img/user.jpg') }}" alt="Foto Admin"
                            style="width: 40px; height: 40px;">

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
                {{-- end profil admin --}}

                {{-- start menu sidebar --}}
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



                </div>
                {{-- end menu sidebar --}}
            </nav>
        </div>
        <!-- SIDEBAR END -->
        {{-- end sidebar --}}

        {{-- start content --}}
        <!-- CONTENT -->
        <div class="content">

            {{-- start top navbar --}}
            <!-- TOP NAVBAR -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">

                <a href="{{ route('dashboard') }}" class="navbar-brand d-flex d-lg-none me-4">
                    <h4 class="text-primary mb-0">
                        <i class="fa fa-tooth"></i>
                    </h4>
                </a>

                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>

                <form class="d-none d-md-flex ms-4" action="#" method="GET">
                    <input class="form-control border-0" type="search" name="search" placeholder="Cari...">
                </form>

                <div class="navbar-nav align-items-center ms-auto">

                    {{-- start notifikasi --}}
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
                    {{-- end notifikasi --}}

                    {{-- start profil --}}
                    <!-- Profil -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="{{ asset('assets-admin/img/user.jpg') }}"
                                alt="Foto Admin" style="width: 40px; height: 40px;">
                            <span class="d-none d-lg-inline-flex">{{ Auth::user()->name }}</span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <span class="dropdown-item">{{ ucfirst(Auth::user()->role) }}</span>
                            <span class="dropdown-item">{{ session('last_login') }}</span>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item">Logout</button>
                            </form>
                            </div>
                    </div>
                    {{-- end profil --}}

                </div>
            </nav>
            <!-- TOP NAVBAR END -->
            {{-- end top navbar --}}

            {{-- start halaman dashboard --}}
            <!-- HALAMAN DASHBOARD -->
            @hasSection('content')
                @yield('content')
            @else
                <div class="container-fluid pt-4 px-4">

                    {{-- start judul --}}
                    <!-- Judul -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h3 class="mb-2">Dashboard Klinik Gigi</h3>
                            <p class="text-muted">
                                Selamat datang di sistem informasi Klinik Gigi Arifah.
                            </p>
                        </div>
                    </div>
                    {{-- end judul --}}

                    {{-- start ringkasan --}}
                    <!-- Ringkasan -->
                    <div class="row g-4">

                        <div class="col-sm-6 col-xl-4">
                            <div
                                class="bg-light rounded d-flex align-items-center
                                    justify-content-between p-4">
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
                            <div
                                class="bg-light rounded d-flex align-items-center
                                    justify-content-between p-4">
                                <i class="fa fa-user-injured fa-3x text-primary"></i>
                                <div class="ms-3">
                                    <p class="mb-2">Data User</p>
                                    <a href="{{ route('user.index') }}" class="btn btn-sm btn-primary">
                                        Kelola User
                                    </a>
                                </div>
                            </div>
                        </div>


                        <div class="col-sm-6 col-xl-4">
                            <div
                                class="bg-light rounded d-flex align-items-center
                                    justify-content-between p-4">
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
                            <div
                                class="bg-light rounded d-flex align-items-center
                                    justify-content-between p-4">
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
                    {{-- end ringkasan --}}

                    {{-- start menu pengelolaan --}}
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
                    {{-- end menu pengelolaan --}}

                </div>
            @endif
            <!-- HALAMAN DASHBOARD END -->
            {{-- end halaman dashboard --}}

            {{-- start footer --}}
            <!-- FOOTER -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; {{ date('Y') }}
                            <a href="{{ route('dashboard') }}">Klinik Gigi Arifah</a>.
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
            {{-- end footer --}}

        </div>
        <!-- CONTENT END -->
        {{-- end content --}}

        {{-- start back to top --}}
        <!-- Back To Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
            <i class="bi bi-arrow-up"></i>
        </a>
        {{-- end back to top --}}

    </div>
    {{-- end container --}}

    {{-- start javascript --}}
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
    {{-- end javascript --}}

</body>

</html>
{{-- end html --}}
