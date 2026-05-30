@php($pageTitle = 'Profil Saya')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])
@section('content')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <h6 class="fw-semibold">Informasi Profil</h6>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                    </div>
                    <button class="btn btn-primary">Update Profil</button>
                </form>
            </div></div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4"><div class="card-body">
                <h6 class="fw-semibold">Ubah Password</h6>
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3"><label class="form-label">Password Saat Ini</label><input type="password" name="current_password" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Konfirmasi Password Baru</label><input type="password" name="password_confirmation" class="form-control" required></div>
                    <button class="btn btn-dark">Update Password</button>
                </form>
            </div></div>
            <div class="card border-0 shadow-sm"><div class="card-body">
                <h6 class="fw-semibold text-danger">Hapus Akun</h6>
                <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Hapus akun Anda?')">
                    @csrf
                    @method('DELETE')
                    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                    <button class="btn btn-outline-danger">Hapus Akun</button>
                </form>
            </div></div>
        </div>
    </div>
@endsection
