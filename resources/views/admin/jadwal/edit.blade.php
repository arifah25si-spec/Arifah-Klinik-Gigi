@extends('admin.layouts.app')

@section('title', 'Edit Jadwal Praktik')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-6">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Edit Jadwal Praktik</h6>

                    @include('admin.partials.alert')

                    <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
                        @method('PUT')
                        @include('admin.jadwal._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
