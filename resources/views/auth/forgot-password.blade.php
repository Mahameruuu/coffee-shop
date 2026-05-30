@extends('layouts.guest', ['title' => 'Lupa Password'])
@section('content')
    <p class="text-muted">Masukkan email untuk menerima link reset password.</p>
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <button class="btn btn-dark w-100">Kirim Link Reset</button>
    </form>
@endsection
