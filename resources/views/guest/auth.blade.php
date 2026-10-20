@extends('guest.layouts.main')

@section('title', 'Login')

@section('content')

<!-- Page Title -->
<div class="page-title light-background" style="padding-top: 140px;">
  <div class="container">
    <h1>Login</h1>
  </div>
</div>

<section id="login" class="section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">
    <div class="row justify-content-center">
      <div class="col-lg-5">

        {{-- Alert jika login salah --}}
        @if (session('error'))
          <div class="alert alert-danger" role="alert">
            {{ session('error') }}
          </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
          @csrf

          <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" id="username" name="username"
              class="form-control @error('username') is-invalid @enderror"
              value="{{ old('username') }}" placeholder="Masukkan username">
            @error('username')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" id="password" name="password"
              class="form-control @error('password') is-invalid @enderror"
              placeholder="Masukkan password">
            @error('password')
              <div class="invalid-feedback">{{ $message }}</div>
            @enderror
          </div>

          <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

      </div>
    </div>
  </div>
</section>

@endsection