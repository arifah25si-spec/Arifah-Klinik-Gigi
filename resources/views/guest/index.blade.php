@extends('guest.layouts.main')

@section('title', 'Beranda')
@section('body-class', 'index-page')

@section('content')

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="hero-content">
              <div class="trust-badges mb-4" data-aos="fade-right" data-aos-delay="200">
                <div class="badge-item">
                  <i class="bi bi-shield-check"></i>
                  <span>Alat Steril</span>
                </div>
                <div class="badge-item">
                  <i class="bi bi-emoji-smile"></i>
                  <span>Ramah Anak</span>
                </div>
                <div class="badge-item">
                  <i class="bi bi-calendar-check"></i>
                  <span>Janji Temu Online</span>
                </div>
              </div>

              <h1 data-aos="fade-right" data-aos-delay="300">
                Senyum Sehat Bersama <span class="highlight">Ari Dental Care</span>
              </h1>

              <p class="hero-description" data-aos="fade-right" data-aos-delay="400">
                Klinik Gigi Ari Dental Care hadir untuk menjaga kesehatan gigi dan mulut Anda sekeluarga.
                Dari pemeriksaan rutin hingga perawatan lanjutan, kami menangani setiap pasien dengan
                teliti, nyaman, dan penuh perhatian.
              </p>

              {{-- UBAH ANGKA DI BAWAH SESUAI DATA KLINIK ANDA --}}
              <div class="hero-stats mb-4" data-aos="fade-right" data-aos-delay="500">
                <div class="stat-item">
                  <h3><span data-purecounter-start="0" data-purecounter-end="5" data-purecounter-duration="2"
                      class="purecounter"></span>+</h3>
                  <p>Tahun Pengalaman</p>
                </div>
                <div class="stat-item">
                  <h3><span data-purecounter-start="0" data-purecounter-end="1000" data-purecounter-duration="2"
                      class="purecounter"></span>+</h3>
                  <p>Pasien Dilayani</p>
                </div>
                <div class="stat-item">
                  <h3><span data-purecounter-start="0" data-purecounter-end="5" data-purecounter-duration="2"
                      class="purecounter"></span>+</h3>
                  <p>Dokter Gigi</p>
                </div>
              </div>

              <div class="hero-actions" data-aos="fade-right" data-aos-delay="600">
                <a href="{{ url('/auth') }}" class="btn btn-primary">Buat Janji Temu</a>
                <a href="#featured-departments" class="btn btn-outline">
                  <i class="bi bi-grid me-2"></i>
                  Lihat Layanan
                </a>
              </div>

              <div class="emergency-contact" data-aos="fade-right" data-aos-delay="700">
                <div class="emergency-icon">
                  <i class="bi bi-telephone-fill"></i>
                </div>
                <div class="emergency-info">
                  <small>Hubungi Kami</small>
                  {{-- GANTI DENGAN NOMOR TELEPON KLINIK --}}
                  <strong>0812-XXXX-XXXX</strong>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="hero-visual" data-aos="fade-left" data-aos-delay="400">
              <div class="main-image">
                {{-- Foto bawaan template. Ganti dengan foto klinik Anda sendiri bila ada. --}}
                <img src="{{ asset('assets-guest/img/health/staff-10.webp') }}" alt="Tim Klinik Gigi Ari Dental Care" class="img-fluid">
                <div class="floating-card appointment-card">
                  <div class="card-icon">
                    <i class="bi bi-calendar-check"></i>
                  </div>
                  <div class="card-content">
                    <h6>Jadwal Praktik</h6>
                    <p>Cek jadwal dokter</p>
                    <small>Lihat di bagian bawah halaman</small>
                  </div>
                </div>
                <div class="floating-card rating-card">
                  <div class="card-content">
                    <div class="rating-stars">
                      <i class="bi bi-heart-fill"></i>
                    </div>
                    <h6>Ari Dental Care</h6>
                    <small>Perawatan gigi keluarga</small>
                  </div>
                </div>
              </div>
              <div class="background-elements">
                <div class="element element-1"></div>
                <div class="element element-2"></div>
                <div class="element element-3"></div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Hero Section -->

    <!-- Home About Section -->
    <section id="home-about" class="home-about section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row align-items-center">
          <div class="col-lg-6 mb-5 mb-lg-0" data-aos="fade-right" data-aos-delay="200">
            <div class="about-content">
              <h2 class="section-heading">Perawatan Gigi yang Nyaman dan Terpercaya</h2>
              <p class="lead-text">Di Klinik Gigi Ari Dental Care, kami percaya bahwa pergi ke dokter gigi tidak
                harus menakutkan. Kami menggabungkan peralatan yang bersih dan memadai dengan pelayanan yang ramah.</p>

              <p>Setiap pasien mendapatkan pemeriksaan menyeluruh dan rencana perawatan yang disesuaikan dengan
                kondisi gigi masing-masing. Mulai dari pencegahan, perawatan estetika, hingga tindakan lanjutan,
                semuanya kami tangani dengan penuh ketelitian.</p>

              {{-- UBAH ANGKA DI BAWAH SESUAI DATA KLINIK ANDA --}}
              <div class="stats-grid">
                <div class="stat-item">
                  <div class="stat-number purecounter" data-purecounter-start="0" data-purecounter-end="1000"
                    data-purecounter-duration="1"></div>
                  <div class="stat-label">Pasien Dilayani</div>
                </div>
                <div class="stat-item">
                  <div class="stat-number purecounter" data-purecounter-start="0" data-purecounter-end="5"
                    data-purecounter-duration="1"></div>
                  <div class="stat-label">Tahun Pengalaman</div>
                </div>
                <div class="stat-item">
                  <div class="stat-number purecounter" data-purecounter-start="0" data-purecounter-end="5"
                    data-purecounter-duration="1"></div>
                  <div class="stat-label">Dokter Gigi</div>
                </div>
              </div>

              <div class="cta-section">
                <a href="{{ url('/contact') }}" class="btn-primary">Hubungi Kami</a>
              </div>
            </div>
          </div>

          <div class="col-lg-6" data-aos="fade-left" data-aos-delay="300">
            <div class="about-visual">
              <div class="main-image">
                <img src="{{ asset('assets-guest/img/health/facilities-9.webp') }}" alt="Ruang perawatan klinik gigi" class="img-fluid">
              </div>
              <div class="floating-card">
                <div class="card-content">
                  <div class="icon">
                    <i class="bi bi-emoji-smile"></i>
                  </div>
                  <div class="card-text">
                    <h4>Pelayanan Ramah</h4>
                    <p>Nyaman untuk anak hingga dewasa</p>
                  </div>
                </div>
              </div>
              <div class="experience-badge">
                <div class="badge-content">
                  <span class="years">5+</span>
                  <span class="text">Tahun Melayani Senyum Anda</span>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Home About Section -->

    <!-- Layanan Unggulan Section -->
    <section id="featured-departments" class="featured-departments section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Layanan Unggulan</h2>
        <p>Perawatan gigi dan mulut lengkap untuk seluruh anggota keluarga</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-5">

          <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="100">
            <div class="specialty-card">
              <div class="specialty-content">
                <div class="specialty-meta">
                  <span class="specialty-label">Perawatan Dasar</span>
                </div>
                <h3>Pemeriksaan &amp; Pembersihan Karang Gigi</h3>
                <p>Pemeriksaan rutin dan scaling untuk mencegah gigi berlubang, radang gusi, dan bau mulut
                  sebelum menjadi masalah yang lebih besar.</p>
                <div class="specialty-features">
                  <span><i class="bi bi-check-circle-fill"></i>Pemeriksaan menyeluruh</span>
                  <span><i class="bi bi-check-circle-fill"></i>Pembersihan karang gigi</span>
                </div>
                <a href="{{ url('/auth') }}" class="specialty-link">
                  Buat Janji Temu <i class="bi bi-arrow-right"></i>
                </a>
              </div>
              <div class="specialty-visual">
                <img src="{{ asset('assets-guest/img/health/cardiology-1.webp') }}" alt="Pemeriksaan dan pembersihan karang gigi" class="img-fluid">
                <div class="visual-overlay">
                  <i class="bi bi-search-heart"></i>
                </div>
              </div>
            </div>
          </div><!-- End Specialty Card -->

          <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="specialty-card">
              <div class="specialty-content">
                <div class="specialty-meta">
                  <span class="specialty-label">Perawatan Estetika</span>
                </div>
                <h3>Pemutihan &amp; Kawat Gigi</h3>
                <p>Wujudkan senyum yang lebih rapi dan cerah melalui perawatan estetika yang aman dan
                  disesuaikan dengan kebutuhan Anda.</p>
                <div class="specialty-features">
                  <span><i class="bi bi-check-circle-fill"></i>Pemutihan gigi (bleaching)</span>
                  <span><i class="bi bi-check-circle-fill"></i>Perawatan ortodonti</span>
                </div>
                <a href="{{ url('/auth') }}" class="specialty-link">
                  Buat Janji Temu <i class="bi bi-arrow-right"></i>
                </a>
              </div>
              <div class="specialty-visual">
                <img src="{{ asset('assets-guest/img/health/neurology-4.webp') }}" alt="Pemutihan gigi dan kawat gigi" class="img-fluid">
                <div class="visual-overlay">
                  <i class="bi bi-stars"></i>
                </div>
              </div>
            </div>
          </div><!-- End Specialty Card -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="department-highlight">
              <div class="highlight-icon">
                <i class="bi bi-shield-plus"></i>
              </div>
              <h4>Tambal &amp; Perawatan Saluran Akar</h4>
              <p>Menangani gigi berlubang dan gigi sakit agar fungsi kunyah kembali normal.</p>
              <ul class="highlight-list">
                <li>Tambal gigi</li>
                <li>Perawatan saluran akar</li>
                <li>Cabut gigi</li>
              </ul>
              <a href="{{ url('/auth') }}" class="highlight-cta">Buat Janji</a>
            </div>
          </div><!-- End Department Highlight -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="department-highlight">
              <div class="highlight-icon">
                <i class="bi bi-people"></i>
              </div>
              <h4>Gigi Anak</h4>
              <p>Perawatan gigi untuk si kecil dengan pendekatan yang lembut dan menyenangkan.</p>
              <ul class="highlight-list">
                <li>Pemeriksaan gigi anak</li>
                <li>Fluoride &amp; sealant</li>
                <li>Edukasi sikat gigi</li>
              </ul>
              <a href="{{ url('/auth') }}" class="highlight-cta">Buat Janji</a>
            </div>
          </div><!-- End Department Highlight -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="department-highlight">
              <div class="highlight-icon">
                <i class="bi bi-tools"></i>
              </div>
              <h4>Gigi Tiruan</h4>
              <p>Penggantian gigi yang hilang agar senyum dan fungsi kunyah kembali optimal.</p>
              <ul class="highlight-list">
                <li>Gigi tiruan sebagian</li>
                <li>Gigi tiruan lengkap</li>
                <li>Mahkota &amp; jembatan gigi</li>
              </ul>
              <a href="{{ url('/auth') }}" class="highlight-cta">Buat Janji</a>
            </div>
          </div><!-- End Department Highlight -->

        </div>

        <div class="emergency-banner" data-aos="fade-up" data-aos-delay="400">
          <div class="row align-items-center">
            <div class="col-lg-8">
              <div class="emergency-content">
                <h3>Sakit Gigi? Jangan Ditunda</h3>
                <p>Hubungi kami untuk konsultasi dan buat janji temu agar keluhan gigi Anda segera
                  ditangani oleh dokter gigi kami.</p>
              </div>
            </div>
            <div class="col-lg-4 text-lg-end">
              {{-- GANTI DENGAN NOMOR TELEPON KLINIK --}}
              <a href="tel:+620000000000" class="emergency-btn">
                <i class="bi bi-telephone-fill"></i>
                Hubungi: 0812-XXXX-XXXX
              </a>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Layanan Unggulan Section -->

    {{-- PARTIAL: layanan per kategori (Eloquent) --}}
    @include('guest.partials.layanan', ['kategori' => $kategori])

    {{-- PARTIAL: jadwal praktik dokter (Query Builder) --}}
    @include('guest.partials.jadwal-dokter', ['jadwal' => $jadwal, 'hari' => $hari, 'hariList' => $hariList])

    <!-- Call To Action Section -->
    <section id="call-to-action" class="call-to-action section light-background">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="hero-content">
          <div class="row align-items-center">

            <div class="col-lg-6">
              <div class="content-wrapper" data-aos="fade-up" data-aos-delay="200">
                <h1>Rawat Gigi Anda, Mulai dari Hari Ini</h1>
                <p>Pemeriksaan rutin setiap enam bulan membantu menjaga gigi tetap sehat dan mencegah perawatan
                  yang lebih rumit dan mahal. Buat janji temu Anda sekarang bersama Klinik Gigi Ari Dental Care.</p>

                <div class="cta-wrapper">
                  <a href="{{ url('/auth') }}" class="primary-cta">
                    <span>Jadwalkan Konsultasi</span>
                    <i class="bi bi-arrow-right"></i>
                  </a>
                  <a href="#featured-departments" class="secondary-cta">
                    <span>Lihat Layanan</span>
                    <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
              </div>
            </div>

            <div class="col-lg-6">
              <div class="image-container" data-aos="fade-left" data-aos-delay="300">
                <img src="{{ asset('assets-guest/img/health/facilities-9.webp') }}" alt="Klinik Gigi Ari Dental Care" class="img-fluid">
              </div>
            </div>

          </div>
        </div>

        <div class="features-section">

          <div class="row g-0">

            <div class="col-lg-4">
              <div class="feature-block" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-icon">
                  <i class="bi bi-shield-check"></i>
                </div>
                <h3>Higienis &amp; Steril</h3>
                <p>Peralatan dijaga kebersihannya agar setiap perawatan berjalan aman dan nyaman.</p>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="feature-block" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-icon">
                  <i class="bi bi-calendar-check"></i>
                </div>
                <h3>Janji Temu Mudah</h3>
                <p>Atur jadwal kunjungan secara online sesuai jadwal praktik dokter, tanpa antre lama.</p>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="feature-block" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-icon">
                  <i class="bi bi-people"></i>
                </div>
                <h3>Tim Dokter Gigi</h3>
                <p>Ditangani oleh dokter gigi yang ramah dan siap menjelaskan setiap tindakan dengan jelas.</p>
              </div>
            </div>

          </div>

        </div>

        <div class="contact-block">
          <div class="row">

            <div class="col-lg-8">
              <div class="contact-content" data-aos="fade-up" data-aos-delay="200">
                <h2>Ada Pertanyaan Seputar Perawatan?</h2>
                <p>Tim kami siap membantu menjawab pertanyaan Anda dan mengatur jadwal kunjungan yang
                  paling sesuai.</p>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="contact-actions" data-aos="fade-up" data-aos-delay="300">
                {{-- GANTI DENGAN NOMOR TELEPON KLINIK --}}
                <a href="tel:+620000000000" class="emergency-call">
                  <i class="bi bi-telephone"></i>
                  <span>0812-XXXX-XXXX</span>
                </a>
                <a href="{{ url('/contact') }}" class="contact-link">Lokasi Klinik</a>
              </div>
            </div>

          </div>
        </div>

      </div>

    </section><!-- /Call To Action Section -->

@endsection
