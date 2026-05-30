@extends('layouts.guest', ['title' => 'Login'])
@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                <label class="form-check-label" for="remember_me">Remember me</label>
            </div>
            <a href="{{ route('password.request') }}" class="small">Lupa password?</a>
        </div>
        <button class="btn btn-dark w-100">Login</button>
    </form>
    <div class="mt-4 small text-muted">
        Admin: <strong>admin@coffee.com</strong> / <strong>admin123</strong><br>
        Kasir: <strong>kasir@coffee.com</strong> / <strong>kasir123</strong>
    </div>
@endsection
