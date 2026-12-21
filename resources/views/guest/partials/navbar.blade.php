<header id="header" class="header fixed-top">

  <div class="topbar d-flex align-items-center dark-background">
    <div class="container d-flex justify-content-center justify-content-md-between">
      <div class="contact-info d-flex align-items-center">
        {{-- GANTI DENGAN EMAIL KLINIK --}}
        <i class="bi bi-envelope d-flex align-items-center"><a
            href="mailto:email@klinikanda.com">email@klinikanda.com</a></i>
        {{-- GANTI DENGAN NOMOR TELEPON KLINIK --}}
        <i class="bi bi-phone d-flex align-items-center ms-4"><span>0812-XXXX-XXXX</span></i>
      </div>
      <div class="social-links d-none d-md-flex align-items-center">
        {{-- GANTI "#!" DENGAN LINK AKUN MEDIA SOSIAL KLINIK --}}
        <a href="#!" class="facebook"><i class="bi bi-facebook"></i></a>
        <a href="#!" class="instagram"><i class="bi bi-instagram"></i></a>
        <a href="#!" class="twitter"><i class="bi bi-twitter-x"></i></a>
      </div>
    </div>
  </div>

  <div class="branding d-flex align-items-center">
    <div class="container position-relative d-flex align-items-center justify-content-between">
      <a href="{{ route('home') }}" class="logo d-flex align-items-center">
        <img src="{{ asset('assets-guest/img/logo-ari-dental-care.jpg') }}"
             alt="Klinik Gigi Ari Dental Care"
             style="max-height: 56px; width: auto;">
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
         <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a></li>
          <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Kontak</a></li>
          <li><a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Masuk</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </div>

</header>
