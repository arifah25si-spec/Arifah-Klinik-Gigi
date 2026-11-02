{{-- PARTIAL: Layanan per kategori (data dari Eloquent) --}}
<section id="featured-services" class="section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Layanan Kami</h2>
    <p>Daftar layanan klinik berdasarkan kategori</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    @forelse ($kategori as $k)
      <div class="mb-5">
        <h4 class="mb-1">{{ $k->nama }}</h4>
        @if ($k->deskripsi)
          <p class="text-muted">{{ $k->deskripsi }}</p>
        @endif

        <div class="row g-3">
          @foreach ($k->layanan as $l)
            <div class="col-md-6 col-lg-4">
              <div class="card h-100 shadow-sm">
                <div class="card-body">
                  <h5 class="card-title">{{ $l->nama_layanan }}</h5>
                  <p class="card-text">{{ \Illuminate\Support\Str::limit($l->deskripsi, 80) }}</p>
                  <div class="d-flex justify-content-between">
                    <strong>Rp {{ number_format($l->tarif, 0, ',', '.') }}</strong>
                    <span class="text-muted">{{ $l->durasi_menit }} menit</span>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    @empty
      <p class="text-center text-muted">Belum ada layanan yang ditampilkan.</p>
    @endforelse

  </div>
</section>
