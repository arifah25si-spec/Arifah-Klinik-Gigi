<section id="layanan" class="layanan-guest section py-5 bg-light">

  <!-- Section Title -->
  <div class="container section-title text-center mb-5" data-aos="fade-up">
    <h2 class="fw-bold">Layanan Kami</h2>
    <p class="text-muted">Daftar layanan klinik berdasarkan kategori</p>
  </div>

  {{-- Batasi lebar maksimal container agar tidak terlalu melebar di layar besar --}}
  <div class="container" style="max-width: 960px;" data-aos="fade-up" data-aos-delay="100">

    @forelse ($kategori as $k)
      @php
        $daftar = $k->layanan ?? $k->layanans ?? collect();
        if (method_exists($daftar, 'loadMissing')) {
            $daftar->loadMissing('images');
        }
      @endphp

      <div class="mb-5">
        {{-- Header Kategori --}}
        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-4">
          <div>
            <h4 class="fw-bold mb-0 text-dark">{{ $k->nama }}</h4>
            @if (!empty($k->deskripsi))
              <p class="text-muted small mb-0 mt-1">{{ $k->deskripsi }}</p>
            @endif
          </div>
          <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2">
            {{ $daftar->count() }} Layanan
          </span>
        </div>

        <div class="row g-4">
          @forelse ($daftar as $l)
            @php
              $gambar = $l->images ?? collect();
              $utama  = $gambar->first();
            @endphp

            {{-- Gunakan 1 kolom penuh (col-12) dengan desain kartu horizontal --}}
            <div class="col-12">
              <div class="card border-0 rounded-4 overflow-hidden shadow-sm">
                <div class="row g-0">

                  {{-- Kolom Kiri: Gambar (Lebar 40% di desktop) --}}
                  <div class="col-md-5 position-relative">
                    @if ($utama)
                      <a href="{{ asset('storage/' . $utama->filename) }}" class="glightbox d-block h-100"
                         data-gallery="layanan-{{ $l->id }}" data-title="{{ $l->nama_layanan }}">
                        <img src="{{ asset('storage/' . $utama->filename) }}" alt="{{ $l->nama_layanan }}"
                             class="w-100 h-100" style="min-height: 230px; max-height: 280px; object-fit: cover;">
                      </a>

                      @if ($gambar->count() > 1)
                        <div class="position-absolute bottom-0 start-0 p-2 d-flex gap-1 w-100"
                             style="background: linear-gradient(transparent, rgba(0,0,0,0.65));">
                          @foreach ($gambar->slice(1) as $g)
                            <a href="{{ asset('storage/' . $g->filename) }}"
                               class="glightbox {{ $loop->index >= 3 ? 'd-none' : '' }}"
                               data-gallery="layanan-{{ $l->id }}" data-title="{{ $l->nama_layanan }}">
                              <img src="{{ asset('storage/' . $g->filename) }}" alt="{{ $l->nama_layanan }}"
                                   class="border border-2 border-white shadow-sm"
                                   style="width: 44px; height: 44px; object-fit: cover; border-radius: 6px;">
                            </a>
                          @endforeach
                          @if ($gambar->count() > 4)
                            <span class="badge bg-dark bg-opacity-75 align-self-center">+{{ $gambar->count() - 4 }}</span>
                          @endif
                        </div>
                      @endif
                    @else
                      <div class="d-flex align-items-center justify-content-center bg-secondary bg-opacity-10 text-muted h-100"
                           style="min-height: 230px;">
                        <i class="bi bi-image" style="font-size: 2.5rem;"></i>
                      </div>
                    @endif
                  </div>

                  {{-- Kolom Kanan: Detail Layanan (Lebar 60% di desktop) --}}
                  <div class="col-md-7">
                    <div class="card-body d-flex flex-column justify-content-between h-100 p-4">
                      <div>
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                          <h5 class="fw-bold text-dark mb-0 fs-5">{{ $l->nama_layanan }}</h5>
                          <span class="badge bg-light text-dark border px-3 py-2 rounded-pill flex-shrink-0">
                            <i class="bi bi-clock me-1 text-primary"></i> {{ $l->durasi_menit }} menit
                          </span>
                        </div>
                        {{-- Teks deskripsi bisa tampil lebih panjang karena ruang lebih luas --}}
                        <p class="text-muted small mb-3" style="line-height: 1.6;">
                          {{ \Illuminate\Support\Str::limit($l->deskripsi, 220) }}
                        </p>
                      </div>

                      <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                        <div>
                          <span class="text-muted d-block" style="font-size: 0.75rem;">Estimasi Biaya</span>
                          <strong class="text-primary fs-5">Rp {{ number_format($l->tarif, 0, ',', '.') }}</strong>
                        </div>

                        {{-- Tombol aksi agar kartu terasa fungsional dan seimbang --}}
                        <a href="#kontak" class="btn btn-primary rounded-pill px-4 btn-sm fw-semibold">
                          Reservasi <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          @empty
            <div class="col-12">
              <div class="alert alert-light border text-muted small mb-0">
                Belum ada layanan pada kategori ini.
              </div>
            </div>
          @endforelse
        </div>
      </div>
    @empty
      <p class="text-center text-muted">Belum ada data layanan.</p>
    @endforelse

  </div>

</section>
