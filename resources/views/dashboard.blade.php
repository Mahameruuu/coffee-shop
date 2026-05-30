@php($pageTitle = 'Dashboard')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Total Transaksi</div>
                    <div class="display-6 fw-bold">{{ number_format($stats['total_transaksi']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Total Pendapatan</div>
                    <div class="display-6 fw-bold">Rp {{ number_format($stats['total_pendapatan'], 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Total Member</div>
                    <div class="display-6 fw-bold">{{ number_format($stats['total_member']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Total Menu</div>
                    <div class="display-6 fw-bold">{{ number_format($stats['total_menu']) }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted">Total Kasir</div>
                    <div class="display-6 fw-bold">{{ number_format($stats['total_kasir']) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Grafik Penjualan Harian</div>
                <div class="card-body">
                    <canvas id="dailyChart" height="120"></canvas>
                </div>
            </div>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Grafik Penjualan Bulanan</div>
                <div class="card-body">
                    <canvas id="monthlyChart" height="120"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Transaksi Terbaru</div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @forelse($recentTransactions as $transaction)
                            <a href="{{ route('riwayat-transaksi.show', $transaction) }}" class="list-group-item list-group-item-action px-0">
                                <div class="d-flex justify-content-between">
                                    <span class="fw-semibold">{{ $transaction->no_bon }}</span>
                                    <span class="badge text-bg-success">Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</span>
                                </div>
                                <small class="text-muted">{{ $transaction->kasir->nama_kasir }} · {{ optional($transaction->member)->nama_member ?? 'Non Member' }}</small>
                            </a>
                        @empty
                            <p class="text-muted mb-0">Belum ada transaksi.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        window.coffeeCharts = {
            daily: {
                labels: @json($dailyLabels),
                data: @json($dailyData),
            },
            monthly: {
                labels: @json($monthlyLabels),
                data: @json($monthlyData),
            }
        };
    </script>
@endpush
