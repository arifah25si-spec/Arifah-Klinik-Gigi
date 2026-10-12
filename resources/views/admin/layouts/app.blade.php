
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Dashboard') - Klinik Gigi Arifah</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Klinik Gigi Arifah">

    <!-- Favicon -->
    <link href="{{ asset('assets-admin/img/favicon.ico') }}" rel="icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries CSS -->
    <link href="{{ asset('assets-admin/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css') }}" rel="stylesheet">

    <!-- Bootstrap & Dashmin CSS -->
    <link href="{{ asset('assets-admin/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <div class="container-fluid position-relative bg-white d-flex p-0">

        <!-- Loading Spinner -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">

                <!-- Logo Klinik -->
                <a href="{{ route('dashboard') }}" class="navbar-brand mx-4 mb-3">
                    <h5 class="text-primary">
                        <i class="fa fa-tooth me-2"></i>
                        KLINIK GIGI ARIFAH
                    </h5>
                </a>

                <!-- Admin Profile -->
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img
                            class="rounded-circle"
                            src="{{ asset('assets-admin/img/user.jpg') }}"
                            alt="Foto Admin"
                            style="width: 40px; height: 40px; object-fit: cover;"
                        >
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>

                    <div class="ms-3">
                        <h6 class="mb-0">Admin Klinik</h6>
                        <span>Administrator</span>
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
                        <i class="fa fa-users me-2"></i>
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

                </div>
            </nav>
        </div>
        <!-- End Sidebar -->

        <!-- Main Content -->
        <div class="content">

            <!-- Top Navbar -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">

                <a href="{{ route('dashboard') }}" class="navbar-brand d-flex d-lg-none me-4">
                    <h5 class="text-primary mb-0">
                        <i class="fa fa-tooth"></i>
                    </h5>
                </a>

                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>

                <div class="ms-3">
                    <span class="fw-semibold">@yield('page-heading', 'Sistem Informasi Klinik Gigi')</span>
                </div>

                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-user-circle me-2"></i>
                            <span class="d-none d-lg-inline-flex">Admin Klinik</span>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="{{ route('dashboard') }}" class="dropdown-item">
                                Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- End Top Navbar -->

            <!-- Page Content -->
            @yield('content')
            <!-- End Page Content -->

            <!-- Footer -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; {{ date('Y') }}
                            <a href="{{ route('dashboard') }}">Klinik Gigi Arifah</a>.
                            All Rights Reserved.
                        </div>

                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            Template by
                            <a href="https://htmlcodex.com">HTML Codex</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- End Footer -->

        </div>
        <!-- End Main Content -->

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
            <i class="bi bi-arrow-up"></i>
        </a>

    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="{{ asset('assets-admin/lib/chart/chart.min.js') }}"></script>
    <script src="{{ asset('assets-admin/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('assets-admin/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('assets-admin/lib/owlcarousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('assets-admin/lib/tempusdominus/js/moment.min.js') }}"></script>
    <script src="{{ asset('assets-admin/lib/tempusdominus/js/moment-timezone.min.js') }}"></script>
    <script src="{{ asset('assets-admin/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js') }}"></script>

    <!-- Dashmin JavaScript -->
    <script src="{{ asset('assets-admin/js/main.js') }}"></script>

    @stack('scripts')

</body>
</html>
