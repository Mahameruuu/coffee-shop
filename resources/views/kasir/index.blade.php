@php($pageTitle = 'Master Kasir')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <form class="d-flex gap-2" method="GET">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama kasir" value="{{ $search }}">
                    <button class="btn btn-outline-secondary">Search</button>
                </form>
                <a href="{{ route('kasir.create') }}" class="btn btn-primary">Tambah Kasir</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Nama Kasir</th>
                            <th>ID Cabang</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kasirs as $item)
                            <tr>
                                <td>{{ $item->nama_kasir }}</td>
                                <td>{{ $item->id_cabang ?? '-' }}</td>
                                <td class="text-end">
                                    <a href="{{ route('kasir.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form class="d-inline" method="POST" action="{{ route('kasir.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $kasirs->links() }}
        </div>
    </div>
@endsection
