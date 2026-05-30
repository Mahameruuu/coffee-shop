<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 6px; }
        .summary p { margin: 4px 0; }
    </style>
</head>
<body>
    <h2>Coffee Shop - {{ $periodLabel }}</h2>
    <div class="summary">
        <p>Total Transaksi: {{ number_format($summary['total_transaksi']) }}</p>
        <p>Total Pendapatan: Rp {{ number_format($summary['total_pendapatan'], 0, ',', '.') }}</p>
        <p>Total PPN: Rp {{ number_format($summary['total_ppn'], 0, ',', '.') }}</p>
        <p>Total Voucher: Rp {{ number_format($summary['total_voucher'], 0, ',', '.') }}</p>
        <p>Total Poin: {{ number_format($summary['total_poin']) }}</p>
    </div>
    <table>
        <thead><tr><th>No Bon</th><th>Tanggal</th><th>Kasir</th><th>Member</th><th>Total</th></tr></thead>
        <tbody>
            @foreach($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->no_bon }}</td>
                    <td>{{ $transaction->tanggal_waktu->format('d/m/Y H:i') }}</td>
                    <td>{{ $transaction->kasir->nama_kasir }}</td>
                    <td>{{ optional($transaction->member)->nama_member ?? 'Non Member' }}</td>
                    <td>Rp {{ number_format($transaction->total_bayar, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
