@php($pageTitle = 'Tambah User')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])
@section('content')
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            @include('users.form', ['withPassword' => true])
            <div class="mt-3 d-flex gap-2">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </form>
    </div></div>
@endsection
