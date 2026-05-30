<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Receipt {{ $transaksi->no_bon }}</title>
    <style>
        body { font-family: monospace; width: 320px; margin: 0 auto; padding: 12px; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
        .row { display: flex; justify-content: space-between; gap: 8px; }
        .item { margin-bottom: 6px; }
        @media print { .no-print { display: none; } body { width: auto; } }
    </style>
</head>
<body onload="window.print()">
    <div class="center">
        <strong>COFFEE SHOP</strong><br>
        <small>Transaction Receipt</small>
    </div>
    <div class="line"></div>
    <div>No Bon: {{ $transaksi->no_bon }}</div>
    <div>Tanggal: {{ $transaksi->tanggal_waktu->format('d/m/Y H:i') }}</div>
    <div>Kasir: {{ $transaksi->kasir->nama_kasir }}</div>
    <div>Member: {{ optional($transaksi->member)->nama_member ?? 'Non Member' }}</div>
    <div class="line"></div>
    @foreach($transaksi->detailTransaksi as $item)
        <div class="item">
            <div>{{ $item->menu->nama_menu }}</div>
            <div class="row">
                <span>{{ $item->qty }} x {{ number_format($item->harga_satuan, 0, ',', '.') }}</span>
                <span>{{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
    @endforeach
    <div class="line"></div>
    <div class="row"><span>Voucher</span><span>{{ number_format($transaksi->voucher, 0, ',', '.') }}</span></div>
    <div class="row"><span>PPN</span><span>{{ number_format($transaksi->ppn, 0, ',', '.') }}</span></div>
    <div class="row"><strong>TOTAL</strong><strong>{{ number_format($transaksi->total_bayar, 0, ',', '.') }}</strong></div>
    <div class="row"><span>Tunai</span><span>{{ number_format($transaksi->uang_tunai, 0, ',', '.') }}</span></div>
    <div class="row"><span>Kembalian</span><span>{{ number_format($transaksi->kembalian, 0, ',', '.') }}</span></div>
    <div class="row"><span>Poin Transaksi</span><span>{{ $transaksi->poin_transaksi }}</span></div>
    <div class="row"><span>Total Poin Member</span><span>{{ optional($transaksi->member)->total_poin ?? 0 }}</span></div>
    <div class="line"></div>
    <div class="center">Terima Kasih</div>
    <div class="center no-print" style="margin-top: 12px;"><button onclick="window.print()">Print Ulang</button></div>
</body>
</html>
