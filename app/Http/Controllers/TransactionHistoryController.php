<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use App\Models\Member;
use App\Models\Transaksi;
use Illuminate\View\View;

class TransactionHistoryController extends Controller
{
    public function index(): View
    {
        $filters = request()->only(['search', 'start_date', 'end_date', 'member_id', 'kasir_id']);

        return view('transaksi.history', [
            'transactions' => Transaksi::query()
                ->with(['kasir', 'member'])
                ->when($filters['search'] ?? null, fn ($query, $value) => $query->where('no_bon', 'like', "%{$value}%"))
                ->when($filters['start_date'] ?? null, fn ($query, $value) => $query->whereDate('tanggal_waktu', '>=', $value))
                ->when($filters['end_date'] ?? null, fn ($query, $value) => $query->whereDate('tanggal_waktu', '<=', $value))
                ->when($filters['member_id'] ?? null, fn ($query, $value) => $query->where('id_member', $value))
                ->when($filters['kasir_id'] ?? null, fn ($query, $value) => $query->where('id_kasir', $value))
                ->latest('tanggal_waktu')
                ->paginate(10)
                ->withQueryString(),
            'members' => Member::query()->orderBy('nama_member')->get(),
            'kasirs' => Kasir::query()->orderBy('nama_kasir')->get(),
            'filters' => $filters,
        ]);
    }

    public function show(Transaksi $transaksi): View
    {
        return view('transaksi.show', [
            'transaksi' => $transaksi->load(['kasir', 'member', 'detailTransaksi.menu']),
        ]);
    }

    public function receipt(Transaksi $transaksi): View
    {
        return view('transaksi.receipt', [
            'transaksi' => $transaksi->load(['kasir', 'member', 'detailTransaksi.menu']),
        ]);
    }
}
