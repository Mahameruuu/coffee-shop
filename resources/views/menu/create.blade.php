@php($pageTitle = 'Tambah Menu')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])
@section('content')
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('menu.store') }}">
            @csrf
            @include('menu.form')
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('menu.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </form>
    </div></div>
@endsection
