@php($pageTitle = 'Laporan Bulanan')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])
@section('content')
    <div class="card border-0 shadow-sm mb-4"><div class="card-body">
        <form class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Bulan</label>
                <input type="number" min="1" max="12" name="month" class="form-control" value="{{ request('month', now()->month) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tahun</label>
                <input type="number" min="2000" name="year" class="form-control" value="{{ request('year', now()->year) }}">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button class="btn btn-primary">Tampilkan</button>
                <a href="{{ route('reports.export.pdf', ['type' => 'monthly', 'month' => request('month', now()->month), 'year' => request('year', now()->year)]) }}" class="btn btn-outline-danger">PDF</a>
                <a href="{{ route('reports.export.excel', ['type' => 'monthly', 'month' => request('month', now()->month), 'year' => request('year', now()->year)]) }}" class="btn btn-outline-success">Excel</a>
            </div>
        </form>
    </div></div>
    @include('reports.partials')
@endsection
