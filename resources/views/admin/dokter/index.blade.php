
@extends('admin.layouts.app')

@section('title', 'Data Dokter')

@section('content')
    {{-- start main content --}}
    {{-- Referensi template: table.html > "Accented Table" (table table-striped) --}}
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="bg-light rounded h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="mb-0">Data Dokter</h6>
                        <a href="{{ route('dokter.create') }}"
                         class="btn btn-primary btn-sm"><i class="fa fa-plus me-1">
                            </i>Tambah Dokter</a>
                    </div>

                    {{-- start alert --}}
                    @include('admin.partials.alert')
                    {{-- end alert --}}

                    {{-- start table --}}
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">Spesialisasi</th>
                                    <th scope="col">No. STR</th>
                                    <th scope="col">No. HP</th>
                                    <th scope="col" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- start data dokter --}}
                                @forelse ($items as $row)
                                    <tr>
                                    <th scope="row">{{ $items->firstItem() + $loop->index }}</th>
                                    <td>{{ $row->nama }}</td>
                                    <td>{{ $row->spesialisasi }}</td>
                                    <td>{{ $row->no_str }}</td>
                                    <td>{{ $row->no_hp }}</td>
                                    <td class="text-end">
                                        {{-- start action --}}
                                        <a href="{{ route('dokter.edit', $row) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('dokter.destroy', $row) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Hapus data dokter ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                        {{-- end action --}}
                                    </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada data dokter.</td>
                                    </tr>
                                @endforelse
                                {{-- end data dokter --}}
                            </tbody>
                        </table>
                    </div>
                    {{-- end table --}}

                    {{-- start pagination --}}
                    {{ $items->links() }}
                    {{-- end pagination --}}
                </div>
            </div>
        </div>
    </div>
    {{-- end main content --}}
@endsection
