@extends('admin.layouts.app')

@section('title', 'Kategori Layanan')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="bg-light rounded h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="mb-0">Kategori Layanan</h6>
                        <a href="{{ route('kategori-layanan.create') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus me-1"></i>Tambah Kategori
                        </a>
                    </div>

                    @include('admin.partials.alert')

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Deskripsi</th>
                                    <th scope="col">Jumlah Layanan</th>
                                    <th scope="col" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($items as $row)
                                    <tr>
                                        <th scope="row">{{ $items->firstItem() + $loop->index }}</th>
                                        <td>{{ $row->nama }}</td>
                                        <td>{{ $row->deskripsi ?? '-' }}</td>
                                        <td>{{ $row->layanan_count }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('kategori-layanan.edit', $row) }}"
                                                class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('kategori-layanan.destroy', $row) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Hapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">Belum ada data kategori.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $items->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
