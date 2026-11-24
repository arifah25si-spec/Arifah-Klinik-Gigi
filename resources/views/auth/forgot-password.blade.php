@extends('guest.layouts.auth.app')
@section('title', 'Lupa Password')
@section('content')
    <div class="bg-white shadow border-0 rounded p-4 p-lg-5 w-100" style="max-width: 500px;">
        <div class="text-center mb-4">
            <h1 class="mb-0 h3">Lupa Password</h1>
            <p class="text-muted mt-2 mb-0">Masukkan email akun dan password baru kamu.</p>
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

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control"
                    value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password">Password Baru</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>

            <div class="mb-4">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="form-control" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Reset Password</button>
            </div>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}" class="fw-bold">Kembali ke Login</a>
        </div>
    </div>
@endsection
