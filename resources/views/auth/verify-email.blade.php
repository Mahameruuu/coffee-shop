@extends('layouts.guest', ['title' => 'Verifikasi Email'])
@section('content')
    <p class="text-muted">Silakan verifikasi email Anda. Jika belum menerima email, klik tombol di bawah.</p>
    <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
        @csrf
        <button class="btn btn-dark w-100">Kirim Ulang Email Verifikasi</button>
    </form>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-secondary w-100">Logout</button>
    </form>
@endsection
