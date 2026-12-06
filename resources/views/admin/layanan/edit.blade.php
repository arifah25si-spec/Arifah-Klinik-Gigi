@extends('admin.layouts.app')

@section('title', 'Edit Layanan')

@section('content')
    {{-- Referensi template: form.html > "Basic Form" --}}
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-6">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Edit Data Layanan</h6>

                    @include('admin.partials.alert')

                    {{-- enctype wajib ada supaya file gambar ikut terkirim --}}
                    <form action="{{ route('layanan.update', $layanan) }}" method="POST" enctype="multipart/form-data">
                        @method('PUT')
                        @include('admin.layanan._form')
                    </form>

                    {{-- Form hapus gambar: sengaja di LUAR form edit (form tidak boleh bersarang).
                         Dipicu oleh tombol "Hapus" di _form lewat atribut form="hapus-gambar-ID" --}}
                    @foreach ($layanan->images as $gambar)
                        <form id="hapus-gambar-{{ $gambar->id }}"
                              action="{{ route('layanan.gambar.destroy', $gambar) }}"
                              method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
