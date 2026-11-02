@extends('admin.layouts.app')

@section('title', 'Tambah Kategori Layanan')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-6">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Tambah Kategori Layanan</h6>

                    @include('admin.partials.alert')

                    <form action="{{ route('kategori-layanan.store') }}" method="POST">
                        @include('admin.kategori._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
