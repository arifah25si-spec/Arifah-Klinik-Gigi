@extends('admin.layouts.app')

@section('title', 'Jadwal Praktik')

@section('content')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-12">
                <div class="bg-light rounded h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="mb-0">Jadwal Praktik Dokter</h6>
                        <a href="{{ route('jadwal.create') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus me-1"></i>Tambah Jadwal
                        </a>
                    </div>

                    @include('admin.partials.alert')

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Dokter</th>
                                    <th scope="col">Spesialisasi</th>
                                    <th scope="col">Hari</th>
                                    <th scope="col">Jam Praktik</th>
                                    <th scope="col" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($items as $row)
                                    <tr>
                                        <th scope="row">{{ $items->firstItem() + $loop->index }}</th>
                                        <td>{{ $row->nama_dokter }}</td>
                                        <td>{{ $row->spesialisasi }}</td>
                                        <td>{{ $row->hari }}</td>
                                        <td>{{ substr($row->jam_mulai, 0, 5) }} - {{ substr($row->jam_selesai, 0, 5) }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('jadwal.edit', $row->id) }}"
                                                class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('jadwal.destroy', $row->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Hapus jadwal ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">Belum ada jadwal praktik.</td>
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
