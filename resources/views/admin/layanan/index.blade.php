@extends('admin.layouts.app')

@section('title', 'Data Layanan')

@section('content')
    {{-- start main content --}}
    {{-- Referensi template: table.html > "Accented Table" (table table-striped) --}}
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="bg-light rounded h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="mb-0">Data Layanan</h6>
                        <a href="{{ route('layanan.create') }}" class="btn btn-primary btn-sm"><i class="fa fa-plus me-1"></i>Tambah Layanan</a>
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
                                    <th scope="col">Gambar</th>
                                    <th scope="col">Nama Layanan</th>
                                    <th scope="col">Kategori</th>
                                    <th scope="col">Deskripsi</th>
                                    <th scope="col">Tarif</th>
                                    <th scope="col">Durasi</th>
                                    <th scope="col" class="text-end text-nowrap">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- start data layanan --}}
                                @forelse ($items as $row)
                                    <tr>
                                    <th scope="row">{{ $items->firstItem() + $loop->index }}</th>
                                    <td>
                                        {{-- Tampilkan sampai 3 gambar, sisanya ditulis "+N" --}}
                                        @if ($row->images->isEmpty())
                                            <span class="text-muted">-</span>
                                        @else
                                            <div class="d-flex align-items-center gap-1">
                                                @foreach ($row->images->take(3) as $gambar)
                                                    <img src="{{ asset('storage/' . $gambar->filename) }}" alt="Gambar layanan"
                                                         style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px;">
                                                @endforeach
                                                @if ($row->images->count() > 3)
                                                    <small class="text-muted">+{{ $row->images->count() - 3 }}</small>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $row->nama_layanan }}</td>
                                    <td>{{ $row->kategori->nama ?? '-' }}</td>
                                    <td>{{ \Illuminate\Support\Str::limit($row->deskripsi, 25) }}</td>
                                    <td class="text-nowrap">Rp {{ number_format($row->tarif, 0, ',', '.') }}</td>
                                    <td class="text-nowrap">{{ $row->durasi_menit }} menit</td>
                                    <td class="text-end text-nowrap">
                                        {{-- start action --}}
                                        <a href="{{ route('layanan.edit', $row) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('layanan.destroy', $row) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Hapus data layanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                        {{-- end action --}}
                                    </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">Belum ada data layanan.</td>
                                    </tr>
                                @endforelse
                                {{-- end data layanan --}}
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
