@php($pageTitle = 'Edit Kasir')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('kasir.update', $kasir) }}">
                @csrf
                @method('PUT')
                @include('kasir.form')
                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Update</button>
                    <a href="{{ route('kasir.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection
