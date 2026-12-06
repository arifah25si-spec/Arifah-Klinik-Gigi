@extends('admin.layouts.app')

@section('title', 'Tambah Layanan')

@section('content')
    {{-- Referensi template: form.html > "Basic Form" --}}
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-6">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Tambah Data Layanan</h6>

                    @include('admin.partials.alert')

                    {{-- enctype wajib ada supaya file gambar ikut terkirim --}}
                    <form action="{{ route('layanan.store') }}" method="POST" enctype="multipart/form-data">
                        @include('admin.layanan._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
