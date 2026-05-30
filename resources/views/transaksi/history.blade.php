@php($pageTitle = 'Riwayat Transaksi')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])
@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form class="row g-2 mb-3">
                <div class="col-md-2"><input type="text" name="search" class="form-control" placeholder="No Bon" value="{{ $filters['search'] ?? '' }}"></div>
                <div class="col-md-2"><input type="date" name="start_date" class="form-control" value="{{ $filters['start_date'] ?? '' }}"></div>
                <div class="col-md-2"><input type="date" name="end_date" class="form-control" value="{{ $filters['end_date'] ?? '' }}"></div>
                <div class="col-md-2">
                    <select name="member_id" class="form-select">
                        <option value="">Semua Member</option>
                        @foreach($members as $member)
                            <option value="{{ $member->id_member }}" @selected(($filters['member_id'] ?? '') == $member->id_member)>{{ $member->nama_member }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="kasir_id" class="form-select">
                        <option value="">Semua Kasir</option>
                        @foreach($kasirs as $kasir)
                            <option value="{{ $kasir->id_kasir }}" @selected(($filters['kasir_id'] ?? '') == $kasir->id_kasir)>{{ $kasir->nama_kasir }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid"><button class="btn btn-outline-secondary">Filter</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>No Bon</th><th>Tanggal</th><th>Kasir</th><th>Member</th><th>Total</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->no_bon }}</td>
                                <td>{{ $transaction->tanggal_waktu->format('d/m/Y H:i') }}</td>
                                <td>{{ $transaction->kasir->nama_kasir }}</td>
                                <td>{{ optional($transaction->member)->nama_member ?? 'Non Member' }}</td>
                                <td>Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('riwayat-transaksi.show', $transaction) }}" class="btn btn-sm btn-primary">Detail</a>
                                    <a href="{{ route('riwayat-transaksi.receipt', $transaction) }}" class="btn btn-sm btn-outline-dark" target="_blank">Struk</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $transactions->links() }}
        </div>
    </div>
@endsection
