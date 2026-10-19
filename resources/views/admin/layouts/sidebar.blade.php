
{{-- start sidebar --}}
<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-light navbar-light">

        {{-- start logo --}}
        <a href="{{ route('dokter.index') }}" class="navbar-brand mx-4 mb-3">
            <h3 class="text-primary"><i class="fa fa-hashtag me-2"></i>DASHMIN</h3>
        </a>
        {{-- end logo --}}

        {{-- start menu sidebar --}}
        <div class="navbar-nav w-100">

            {{-- start menu dokter --}}
            <a href="{{ route('dokter.index') }}" class="nav-item nav-link
             {{ request()->routeIs('dokter.*') ? 'active' : '' }}">
                <i class="fa fa-user-md me-2"></i>Data Dokter
            </a>
            {{-- end menu dokter --}}

            {{-- start menu pasien --}}
            <a href="{{ route('pasien.index') }}" class="nav-item nav-link
             {{ request()->routeIs('pasien.*') ? 'active' : '' }}">
                <i class="fa fa-procedures me-2"></i>Data Pasien
            </a>
            {{-- end menu pasien --}}

            {{-- start menu layanan --}}
            <a href="{{ route('layanan.index') }}" class="nav-item nav-link {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
                <i class="fa fa-stethoscope me-2"></i>Data Layanan
            </a>
            {{-- end menu layanan --}}

        </div>
        {{-- end menu sidebar --}}
    </nav>
</div>
{{-- end sidebar --}}

