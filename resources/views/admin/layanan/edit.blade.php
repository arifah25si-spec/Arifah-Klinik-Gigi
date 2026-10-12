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

                    <form action="{{ route('layanan.update', $layanan) }}" method="POST">
                        @method('PUT')
                        @include('admin.layanan._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
