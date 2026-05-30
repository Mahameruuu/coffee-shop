@php($pageTitle = 'Detail Transaksi')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])
@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Item Transaksi</div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead><tr><th>Menu</th><th>Qty</th><th>Harga</th><th>Diskon</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            @foreach($transaksi->detailTransaksi as $item)
                                <tr>
                                    <td>{{ $item->menu->nama_menu }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->diskon, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">Informasi</div>
                <div class="card-body small detail-grid">
                    <div><span>No Bon</span><strong>{{ $transaksi->no_bon }}</strong></div>
                    <div><span>Tanggal</span><strong>{{ $transaksi->tanggal_waktu->format('d/m/Y H:i') }}</strong></div>
                    <div><span>Kasir</span><strong>{{ $transaksi->kasir->nama_kasir }}</strong></div>
                    <div><span>Member</span><strong>{{ optional($transaksi->member)->nama_member ?? 'Non Member' }}</strong></div>
                    <div><span>Voucher</span><strong>Rp {{ number_format($transaksi->voucher, 0, ',', '.') }}</strong></div>
                    <div><span>PPN</span><strong>Rp {{ number_format($transaksi->ppn, 0, ',', '.') }}</strong></div>
                    <div><span>Total</span><strong>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</strong></div>
                    <div><span>Tunai</span><strong>Rp {{ number_format($transaksi->uang_tunai, 0, ',', '.') }}</strong></div>
                    <div><span>Kembalian</span><strong>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</strong></div>
                    <div><span>Poin Transaksi</span><strong>{{ number_format($transaksi->poin_transaksi) }}</strong></div>
                    <div><span>Total Poin Member</span><strong>{{ number_format(optional($transaksi->member)->total_poin ?? 0) }}</strong></div>
                </div>
                <div class="card-footer bg-white">
                    <a href="{{ route('riwayat-transaksi.receipt', $transaksi) }}" class="btn btn-dark w-100" target="_blank">Cetak Struk</a>
                </div>
            </div>
        </div>
    </div>
@endsection
