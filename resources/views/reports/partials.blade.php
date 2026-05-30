<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Ringkasan {{ $periodLabel }}</div>
            <div class="card-body detail-grid">
                <div><span>Total Transaksi</span><strong>{{ number_format($summary['total_transaksi']) }}</strong></div>
                <div><span>Total Pendapatan</span><strong>Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}</strong></div>
                <div><span>Total PPN</span><strong>Rp {{ number_format($summary['total_ppn'], 0, ',', '.') }}</strong></div>
                <div><span>Total Voucher</span><strong>Rp {{ number_format($summary['total_voucher'], 0, ',', '.') }}</strong></div>
                <div><span>Total Poin</span><strong>{{ number_format($summary['total_poin']) }}</strong></div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Detail Transaksi</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead><tr><th>No Bon</th><th>Tanggal</th><th>Kasir</th><th>Member</th><th>Total</th></tr></thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->no_bon }}</td>
                                    <td>{{ $transaction->tanggal_waktu->format('d/m/Y H:i') }}</td>
                                    <td>{{ $transaction->kasir->nama_kasir }}</td>
                                    <td>{{ optional($transaction->member)->nama_member ?? 'Non Member' }}</td>
                                    <td>Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">Tidak ada data pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
