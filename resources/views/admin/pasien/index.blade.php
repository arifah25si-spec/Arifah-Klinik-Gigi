
@extends('admin.layouts.app')

@section('title', 'Data Pasien')

@section('content')
    {{-- start main content --}}
    {{-- Referensi template: table.html > "Accented Table" (table table-striped) --}}
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="bg-light rounded h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="mb-0">Data Pasien</h6>
                        <a href="{{ route('pasien.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus me-1"></i>Tambah Pasien</a>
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
                                    <th scope="col">No. RM</th>
                                    <th scope="col">Nama</th>
                                    <th scope="col">L/P</th>
                                    <th scope="col">Tgl. Lahir</th>
                                    <th scope="col">No. HP</th>
                                    <th scope="col" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- start data pasien --}}
                                @forelse ($items as $row)
                                    <tr>
                                    <th scope="row">{{ $items->firstItem() + $loop->index }}</th>
                                    <td>{{ $row->no_rm }}</td>
                                    <td>{{ $row->nama }}</td>
                                    <td>{{ $row->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                                    <td>{{ $row->tanggal_lahir?->format('d-m-Y') }}</td>
                                    <td>{{ $row->no_hp }}</td>
                                    <td class="text-end">
                                        {{-- start action --}}
                                        <a href="{{ route('pasien.edit', $row) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('pasien.destroy', $row) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Hapus data pasien ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                        {{-- end action --}}
                                    </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Belum ada data pasien.</td>
                                    </tr>
                                @endforelse
                                {{-- end data pasien --}}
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
