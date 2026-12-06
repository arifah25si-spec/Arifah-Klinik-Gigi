@extends('admin.index')

@section('title', 'Gambar Layanan')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="bg-light rounded p-4 mb-4">
                <h5 class="mb-1">Upload Gambar Layanan</h5>
                <p class="text-muted mb-4">{{ $layanan->nama_layanan ?? ('Layanan #' . $layanan->getKey()) }}</p>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('layanan.gambar.store', $layanan) }}" enctype="multipart/form-data">
                    @csrf

                    <label for="filename" class="form-label">Pilih gambar (boleh lebih dari satu)</label>
                    <input type="file" class="form-control mb-1" id="filename" name="filename[]"
                           accept="image/*" required multiple>
                    <small class="text-muted d-block mb-3">JPG, PNG, atau WEBP. Maksimal 2 MB per gambar.</small>

                    <div id="preview" class="d-flex flex-wrap gap-2 mb-3"></div>

                    <button type="submit" class="btn btn-primary">Upload</button>
                    <a href="{{ route('layanan.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </form>
            </div>

            <div class="bg-light rounded p-4">
                <h5 class="mb-3">Gambar Tersimpan ({{ $layanan->images->count() }})</h5>

                @if($layanan->images->isEmpty())
                    <p class="text-muted mb-0">Belum ada gambar untuk layanan ini.</p>
                @else
                    <div class="row g-3">
                        @foreach($layanan->images as $gambar)
                            <div class="col-6 col-md-3">
                                <div class="border rounded p-2 bg-white text-center h-100">
                                    <img src="{{ asset('storage/' . $gambar->filename) }}"
                                         alt="Gambar layanan" class="img-fluid rounded mb-2"
                                         style="height: 140px; width: 100%; object-fit: cover;">

                                    <form action="{{ route('layanan.gambar.destroy', $gambar) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                                                onclick="return confirm('Hapus gambar ini?')">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('filename').addEventListener('change', function (e) {
        const box = document.getElementById('preview');
        box.innerHTML = '';
        Array.from(e.target.files).forEach(function (file) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.style.cssText = 'width:90px;height:90px;object-fit:cover;border-radius:8px;';
            box.appendChild(img);
        });
    });
</script>
@endpush
