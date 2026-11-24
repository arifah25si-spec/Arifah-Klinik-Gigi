{{-- ============================================================
     HEADER ADMIN (bar di bagian atas semua halaman data)
     Tugasnya: menampilkan nama user, role, waktu login, dan
     tombol Logout. Kalau belum login, tampil tombol Login.
     ============================================================ --}}
<nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">

    {{-- Tombol garis tiga untuk membuka/menutup sidebar --}}
    <a href="#" class="sidebar-toggler flex-shrink-0">
        <i class="fa fa-bars"></i>
    </a>

    <div class="navbar-nav align-items-center ms-auto">

        {{-- Auth::check() = cek apakah ada user yang sedang login.
             true  -> tampilkan dropdown user
             false -> lompat ke @else (tombol Login) --}}
        @if (Auth::check())
            <div class="nav-item dropdown">

                {{-- Bagian yang diklik: foto dan nama user --}}
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">

                    {{-- Foto diambil dari public/assets-admin/img/user.jpg.
                         Folder aset di project ini bernama "assets-admin". --}}
                    <img class="rounded-circle me-lg-2"
                        src="{{ asset('assets-admin/img/user.jpg') }}" alt="Foto User"
                        style="width: 40px; height: 40px;">

                    {{-- Auth::user() = data user yang sedang login (dari tabel users).
                         ->name mengambil kolom "name". --}}
                    <span class="d-none d-lg-inline-flex">{{ Auth::user()->name }}</span>
                </a>

                {{-- Isi dropdown yang muncul setelah nama diklik --}}
                <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">

                    {{-- ROLE user. ->role mengambil kolom "role" (admin / pasien).
                         ucfirst() membuat huruf pertama kapital: admin -> Admin.
                         Ini memenuhi syarat soal: nama role tampil di header. --}}
                    <span class="dropdown-item">{{ ucfirst(Auth::user()->role) }}</span>

                    {{-- WAKTU LOGIN. Nilainya disimpan di AuthController lewat
                         session(['last_login' => now()]) saat login berhasil.
                         Kosong kalau belum login ulang setelah kode itu ditambah. --}}
                    <span class="dropdown-item">{{ session('last_login') }}</span>

                    {{-- LOGOUT harus pakai form method POST, bukan link biasa
                         (aturan dosen). @csrf = token keamanan yang wajib ada
                         di setiap form POST Laravel. Tanpa itu muncul error 419. --}}
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                </div>
            </div>
        @else
            {{-- Belum login: tampilkan tombol Login.
                 route('login') mengarah ke halaman login (/auth). --}}
            <a class="btn btn-primary" href="{{ route('login') }}">Login</a>
        @endif

    </div>
</nav>
