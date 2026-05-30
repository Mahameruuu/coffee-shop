@php($pageTitle = 'Laporan Harian')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])
@section('content')
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Tanggal</label>
                <input type="date" name="date" class="form-control" value="{{ request('date', now()->toDateString()) }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary">Tampilkan</button>
                <a href="{{ route('reports.export.pdf', ['type' => 'daily', 'date' => request('date', now()->toDateString())]) }}" class="btn btn-outline-danger">PDF</a>
                <a href="{{ route('reports.export.excel', ['type' => 'daily', 'date' => request('date', now()->toDateString())]) }}" class="btn btn-outline-success">Excel</a>
            </div>
        </form>
    </div></div>
    @include('reports.partials')
@endsection
