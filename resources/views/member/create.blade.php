@php($pageTitle = 'Tambah Member')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])
@section('content')
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route('member.store') }}">
            @csrf
            @include('member.form')
            <button class="btn btn-primary">Simpan</button>
            <a href="{{ route('member.index') }}" class="btn btn-outline-secondary">Kembali</a>
        </form>
    </div></div>
@endsection
