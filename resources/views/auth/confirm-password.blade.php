@extends('layouts.guest', ['title' => 'Konfirmasi Password'])
@section('content')
    <p class="text-muted">Masukkan password Anda untuk melanjutkan.</p>
    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-dark w-100">Konfirmasi</button>
    </form>
@endsection
