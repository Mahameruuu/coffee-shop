@php($pageTitle = 'Transaksi Baru')
@extends('layouts.app', ['pageTitle' => $pageTitle, 'title' => $pageTitle])

@section('content')
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Informasi Transaksi</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Kasir</label>
                            <select id="kasirSelect" class="form-select">
                                <option value="">Pilih Kasir</option>
                                @foreach($kasirs as $kasir)
                                    <option value="{{ $kasir->id_kasir }}">{{ $kasir->nama_kasir }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Member</label>
                            <select id="memberSelect" class="form-select">
                                <option value="">Non Member</option>
                                @foreach($members as $member)
                                    <option value="{{ $member->id_member }}">{{ $member->nama_member }} ({{ $member->total_poin }} poin)</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                @foreach($menus as $item)
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between mb-2">
                                    <h6 class="mb-0">{{ $item->nama_menu }}</h6>
                                    <span class="badge text-bg-secondary">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                                </div>
                                <div class="row g-2 align-items-end">
                                    <div class="col-4">
                                        <label class="form-label small">Qty</label>
                                        <input type="number" min="1" value="1" class="form-control menu-qty" data-menu-id="{{ $item->id_menu }}">
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label small">Diskon</label>
                                        <input type="number" min="0" value="0" class="form-control menu-discount" data-menu-id="{{ $item->id_menu }}">
                                    </div>
                                    <div class="col-4">
                                        <button
                                            type="button"
                                            class="btn btn-primary w-100 add-to-cart"
                                            data-menu='@json(["id" => $item->id_menu, "name" => $item->nama_menu, "price" => (float) $item->harga])'
                                        >
                                            Tambah
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm pos-summary">
                <div class="card-header bg-white fw-semibold">Keranjang Belanja</div>
                <div class="card-body">
                    <form id="transactionForm" method="POST" action="{{ route('transaksi.store') }}">
                        @csrf
                        <input type="hidden" name="id_kasir" id="formKasir">
                        <input type="hidden" name="id_member" id="formMember">
                        <div id="cartInputs"></div>
                        <div class="table-responsive mb-3">
                            <table class="table table-sm align-middle">
                                <thead>
                                    <tr><th>Menu</th><th>Qty</th><th>Diskon</th><th>Subtotal</th><th></th></tr>
                                </thead>
                                <tbody id="cartTableBody">
                                    <tr class="empty-row"><td colspan="5" class="text-center text-muted">Belum ada item.</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Voucher</label>
                            <input type="number" min="0" name="voucher" id="voucherInput" class="form-control" value="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Uang Tunai</label>
                            <input type="number" min="0" name="uang_tunai" id="cashInput" class="form-control" value="0" required>
                        </div>
                        <div class="bg-light rounded p-3 mb-3">
                            <div class="d-flex justify-content-between"><span>Grand Subtotal</span><strong id="grandSubtotal">Rp 0</strong></div>
                            <div class="d-flex justify-content-between"><span>PPN 11%</span><strong id="ppnAmount">Rp 0</strong></div>
                            <div class="d-flex justify-content-between"><span>Total Bayar</span><strong id="totalAmount">Rp 0</strong></div>
                            <div class="d-flex justify-content-between"><span>Poin Transaksi</span><strong id="pointAmount">0</strong></div>
                            <div class="d-flex justify-content-between"><span>Kembalian</span><strong id="changeAmount">Rp 0</strong></div>
                        </div>
                        <button class="btn btn-success w-100">Simpan Transaksi</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        window.posPage = true;
    </script>
@endpush
