@php($pageTitle = 'Edit User')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])
@section('content')
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <form method="POST" action="{{ route('users.update', $user) }}">
                    @csrf
                    @method('PUT')
                    @include('users.form', ['withPassword' => false])
                    <div class="mt-3 d-flex gap-2">
                        <button class="btn btn-primary">Update</button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    </div>
                </form>
            </div></div>
        </div>
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <h6 class="fw-semibold">Ganti Password</h6>
                <form method="POST" action="{{ route('users.password.update', $user) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button class="btn btn-dark">Update Password</button>
                </form>
            </div></div>
        </div>
    </div>
@endsection
