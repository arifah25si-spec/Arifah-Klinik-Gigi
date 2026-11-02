{{--
    Sidebar Admin - Ari Dental Care
    Template: Dashmin
--}}

<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-light navbar-light">

        {{-- Logo dan Nama Klinik --}}
        <a href="{{ route('dashboard') }}"
            class="navbar-brand mx-4 mb-3">

            <h4 class="text-primary">
                <i class="fa fa-tooth me-2"></i>
                Ari Dental Care
            </h4>

        </a>

        {{-- Menu Navigasi --}}
        <div class="navbar-nav w-100">

            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}"
                class="nav-item nav-link
                {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                <i class="fa fa-tachometer-alt me-2"></i>
                Dashboard
            </a>

            {{-- Data Pasien --}}
            <a href="{{ route('pasien.index') }}"
                class="nav-item nav-link
                {{ request()->routeIs('pasien.*') ? 'active' : '' }}">

                <i class="fa fa-procedures me-2"></i>
                Data Pasien
            </a>

            {{-- Data User --}}
            <a href="{{ route('user.index') }}"
                class="nav-item nav-link
                {{ request()->routeIs('user.*') ? 'active' : '' }}">

                <i class="fa fa-users me-2"></i>
                Data User
            </a>

            {{-- Data Dokter --}}
            <a href="{{ route('dokter.index') }}"
                class="nav-item nav-link
                {{ request()->routeIs('dokter.*') ? 'active' : '' }}">

                <i class="fa fa-user-md me-2"></i>
                Data Dokter
            </a>

            {{-- Data Layanan --}}
            <a href="{{ route('layanan.index') }}"
                class="nav-item nav-link
                {{ request()->routeIs('layanan.*') ? 'active' : '' }}">

                <i class="fa fa-stethoscope me-2"></i>
                Data Layanan
            </a>

            {{-- Kategori Layanan --}}
            <a href="{{ route('kategori-layanan.index') }}"
                class="nav-item nav-link
                {{ request()->routeIs('kategori-layanan.*') ? 'active' : '' }}">

                <i class="fa fa-list me-2"></i>
                Kategori Layanan
            </a>

        </div>
        {{-- Akhir Menu Navigasi --}}

    </nav>
</div>
