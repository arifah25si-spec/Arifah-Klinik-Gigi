@extends('admin.layouts.app')

@section('title', 'Data Layanan')

@section('content')
    {{-- start main content --}}
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="bg-light rounded h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0 fw-bold">Data Layanan</h5>
                        <a href="{{ route('layanan.create') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus me-1"></i>Tambah Layanan
                        </a>
                    </div>

                    {{-- start alert --}}
                    @if (session('success'))
                        <x-alert type="success" :message="session('success')" />
                    @endif
                    @if (session('error'))
                        <x-alert type="danger" :message="session('error')" />
                    @endif
                    {{-- end alert --}}

                    {{-- start table --}}
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col" style="width: 45px;">#</th>
                                    <th scope="col" style="width: 145px;">Gambar</th>
                                    <th scope="col">Nama Layanan</th>
                                    <th scope="col">Kategori</th>
                                    <th scope="col">Deskripsi</th>
                                    <th scope="col" class="text-nowrap">Tarif</th>
                                    <th scope="col" class="text-center text-nowrap">Durasi</th>
                                    <th scope="col" class="text-center text-nowrap" style="width: 150px;">Aksi</th>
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
                                                        <img src="{{ asset('storage/' . $gambar->filename) }}"
                                                            alt="Gambar layanan"
                                                            style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px;">
                                                    @endforeach
                                                    @if ($row->images->count() > 3)
                                                        <small class="text-muted">+{{ $row->images->count() - 3 }}</small>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td class="fw-semibold">{{ $row->nama_layanan }}</td>
                                        <td>
                                            @if ($row->kategori)
                                                <span class="badge bg-info text-dark">{{ $row->kategori->nama }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>{{ \Illuminate\Support\Str::limit($row->deskripsi, 35) }}</td>
                                        <td class="text-nowrap fw-semibold">
                                            Rp {{ number_format($row->tarif, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center text-nowrap">{{ $row->durasi_menit }} menit</td>
                                        <td class="text-center text-nowrap">
                                            {{-- start action --}}
                                            <div class="d-inline-flex gap-1">
                                                <a href="{{ route('layanan.edit', $row) }}" class="btn btn-sm btn-warning">
                                                    <i class="fa fa-edit me-1"></i>Edit
                                                </a>
                                                <form action="{{ route('layanan.destroy', $row) }}" method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Hapus data layanan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fa fa-trash me-1"></i>Hapus
                                                    </button>
                                                </form>
                                            </div>
                                            {{-- end action --}}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">Belum ada data layanan.</td>
                                    </tr>
                                @endforelse
                                {{-- end data layanan --}}
                            </tbody>
                        </table>
                    </div>
                    {{-- end table --}}

                    {{-- start pagination --}}
                    <div class="mt-3">
                        {{ $items->links() }}
                    </div>
                    {{-- end pagination --}}
                </div>
            </div>
        </div>
    </div>
    {{-- end main content --}}
@endsection
