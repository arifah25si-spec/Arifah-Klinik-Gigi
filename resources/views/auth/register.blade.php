@extends('guest.layouts.auth.app')
@section('title', 'Register')
@section('content')
    <div class="bg-white shadow border-0 rounded p-4 p-lg-5 w-100" style="max-width: 500px;">
        <div class="text-center mb-4">
            <h1 class="mb-0 h3">Daftar Akun Pasien</h1>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.process') }}">
            @csrf

            <div class="mb-3">
                <label for="name">Nama</label>
                <input type="text" name="name" id="name" class="form-control"
                    value="{{ old('name') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control"
                    value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <div class="mb-4">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="form-control" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Daftar</button>
            </div>
        </form>

        <div class="text-center mt-4">
            Sudah punya akun? <a href="{{ route('login') }}" class="fw-bold">Login</a>
        </div>
    </div>
@endsection
