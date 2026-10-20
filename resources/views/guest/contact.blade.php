@extends('guest.layouts.main')

@section('title', 'Contact Us')

@section('content')

<!-- Page Title -->
<div class="page-title light-background" style="padding-top: 140px;">
  <div class="container">
    <h1>Contact Us</h1>
  </div>
</div>

<section id="contact" class="contact section">
  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">

      <div class="col-lg-4">
        <div class="d-flex mb-4">
          <i class="bi bi-geo-alt fs-3 me-3"></i>
          <div>
            <h5>Alamat</h5>
            <p>Pekanbaru, Riau</p>
          </div>
        </div>

        <div class="d-flex mb-4">
          <i class="bi bi-telephone fs-3 me-3"></i>
          <div>
            <h5>Telepon</h5>
            <p>+62 812 3456 7890</p>
          </div>
        </div>

        <div class="d-flex mb-4">
          <i class="bi bi-envelope fs-3 me-3"></i>
          <div>
            <h5>Email</h5>
            <p>contact@example.com</p>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <form action="#" method="POST">
          @csrf
          <div class="row gy-3">
            <div class="col-md-6">
              <input type="text" name="name" class="form-control" placeholder="Nama Anda">
            </div>
            <div class="col-md-6">
              <input type="email" name="email" class="form-control" placeholder="Email Anda">
            </div>
            <div class="col-12">
              <input type="text" name="subject" class="form-control" placeholder="Subjek">
            </div>
            <div class="col-12">
              <textarea name="message" rows="6" class="form-control" placeholder="Pesan"></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-primary">Kirim Pesan</button>
            </div>
          </div>
        </form>
      </div>

    </div>

  </div>
</section>

@endsection