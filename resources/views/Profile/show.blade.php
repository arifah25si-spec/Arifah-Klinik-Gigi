@extends('admin.index')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid pt-4 px-4">
    <div class="row justify-content-center">
        <div class="col-md-6 col-xl-5">
            <div class="bg-light rounded p-4 text-center">
                <img class="rounded-circle mb-3"
                     src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : asset('assets-admin/img/user.jpg') }}"
                     alt="Foto profil"
                     style="width: 140px; height: 140px; object-fit: cover;">
                <h5 class="mb-1">{{ $user->name }}</h5>
                <p class="text-muted mb-1">{{ $user->email }}</p>
                <span class="badge bg-primary mb-3">{{ ucfirst($user->role) }}</span>
                <div>
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Foto Profil</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
