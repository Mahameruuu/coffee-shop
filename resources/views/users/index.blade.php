@php($pageTitle = 'Manajemen User')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])
@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <form class="d-flex gap-2" method="GET">
                    <input type="text" name="search" class="form-control" placeholder="Cari nama atau email" value="{{ $search }}">
                    <button class="btn btn-outline-secondary">Search</button>
                </form>
                <a href="{{ route('users.create') }}" class="btn btn-primary">Tambah User</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        @forelse($users as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td><span class="badge text-bg-dark text-uppercase">{{ $item->role }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('users.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form class="d-inline" method="POST" action="{{ route('users.destroy', $item) }}" onsubmit="return confirm('Hapus user ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada data user.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $users->links() }}
        </div>
    </div>
@endsection
