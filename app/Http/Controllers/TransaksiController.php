<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransaksiRequest;
use App\Models\Kasir;
use App\Models\Member;
use App\Models\Menu;
use App\Services\TransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function __construct(private readonly TransactionService $transactionService)
    {
    }

    public function create(): View
    {
        return view('transaksi.create', [
            'kasirs' => Kasir::query()->orderBy('nama_kasir')->get(),
            'members' => Member::query()->orderBy('nama_member')->get(),
            'menus' => Menu::query()->orderBy('nama_menu')->get(),
        ]);
    }

    public function store(StoreTransaksiRequest $request): RedirectResponse
    {
        $transaksi = $this->transactionService->create($request->validated());

        return redirect()
            ->route('riwayat-transaksi.show', $transaksi)
            ->with('success', 'Transaksi berhasil disimpan.');
    }
}
