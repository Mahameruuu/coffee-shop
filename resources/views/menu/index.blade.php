@php($pageTitle = 'Master Menu')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])
@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <form class="d-flex gap-2" method="GET">
                    <input type="text" name="search" class="form-control" placeholder="Cari menu" value="{{ $search }}">
                    <button class="btn btn-outline-secondary">Search</button>
                </form>
                <a href="{{ route('menu.create') }}" class="btn btn-primary">Tambah Menu</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Nama Menu</th><th>Harga</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        @forelse($menus as $item)
                            <tr>
                                <td>{{ $item->nama_menu }}</td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('menu.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form class="d-inline" method="POST" action="{{ route('menu.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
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
            {{ $menus->links() }}
        </div>
    </div>
@endsection
