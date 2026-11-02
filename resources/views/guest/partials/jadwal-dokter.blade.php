{{-- PARTIAL: Jadwal praktik dokter (data dari Query Builder) --}}
<section id="find-a-doctor" class="section">

  <div class="container section-title" data-aos="fade-up">
    <h2>Jadwal Praktik Dokter</h2>
    <p>Lihat dokter yang praktik pada hari pilihan Anda</p>
  </div>

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    {{-- Filter hari --}}
    <form action="{{ route('home') }}#find-a-doctor" method="GET" class="row g-2 justify-content-center mb-4">
      <div class="col-md-4">
        <select name="hari" class="form-select">
          <option value="">Semua Hari</option>
          @foreach ($hariList as $h)
            <option value="{{ $h }}" {{ $hari === $h ? 'selected' : '' }}>{{ $h }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-primary">Tampilkan</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead>
          <tr>
            <th>Dokter</th>
            <th>Spesialisasi</th>
            <th>Hari</th>
            <th>Jam Praktik</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($jadwal as $j)
            <tr>
              <td>{{ $j->nama_dokter }}</td>
              <td>{{ $j->spesialisasi }}</td>
              <td>{{ $j->hari }}</td>
              <td>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center text-muted">Belum ada jadwal praktik.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>
</section>
