<table>
    <tr><td colspan="5"><strong>{{ $periodLabel }}</strong></td></tr>
    <tr><td>Total Transaksi</td><td>{{ $summary['total_transaksi'] }}</td></tr>
    <tr><td>Total Pendapatan</td><td>{{ $summary['total_pendapatan'] }}</td></tr>
    <tr><td>Total PPN</td><td>{{ $summary['total_ppn'] }}</td></tr>
    <tr><td>Total Voucher</td><td>{{ $summary['total_voucher'] }}</td></tr>
    <tr><td>Total Poin</td><td>{{ $summary['total_poin'] }}</td></tr>
    <tr></tr>
    <tr>
        <th>No Bon</th><th>Tanggal</th><th>Kasir</th><th>Member</th><th>Total</th>
    </tr>
    @foreach($transactions as $transaction)
        <tr>
            <td>{{ $transaction->no_bon }}</td>
            <td>{{ $transaction->tanggal_waktu->format('d/m/Y H:i') }}</td>
            <td>{{ $transaction->kasir->nama_kasir }}</td>
            <td>{{ optional($transaction->member)->nama_member ?? 'Non Member' }}</td>
            <td>{{ $transaction->total_bayar }}</td>
        </tr>
    @endforeach
</table>
