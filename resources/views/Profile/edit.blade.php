@extends('admin.index')

@section('title', 'Edit Foto Profil')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-xl-5">
            <div class="bg-light rounded p-4 text-center">
                <h5 class="mb-4">Edit Foto Profil</h5>

                @if(session('success'))
                    <div class="alert alert-success text-start">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger text-start">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <img id="preview" class="rounded-circle mb-3"
                     src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('assets-admin/img/user.jpg') }}"
                     alt="Foto profil"
                     style="width: 140px; height: 140px; object-fit: cover;">

                @if($user->profile_picture)
                    <form action="{{ route('profile.destroy') }}" method="POST" class="mb-3">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus Foto Profil</button>
                    </form>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="text-start">
                    @csrf
                    @method('PUT')

                    <label for="profile_picture" class="form-label">Pilih foto baru</label>
                    <input type="file" name="profile_picture" id="profile_picture"
                           class="form-control mb-1" accept="image/*">
                    <small class="text-muted d-block mb-3">JPG, PNG, atau GIF. Maksimal 2 MB.</small>

                    <button type="submit" class="btn btn-primary w-100">Simpan Foto</button>
                </form>

                <a href="{{ route('profile.show') }}" class="d-inline-block mt-3">&larr; Kembali ke Profil</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview foto langsung saat file dipilih
    document.getElementById('profile_picture').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) document.getElementById('preview').src = URL.createObjectURL(file);
    });
</script>
@endpush
