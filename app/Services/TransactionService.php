<?php

namespace App\Services;

use App\Models\DetailTransaksi;
use App\Models\Member;
use App\Models\Menu;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionService
{
    public function create(array $validated): Transaksi
    {
        return DB::transaction(function () use ($validated) {
            $transactionDate = isset($validated['tanggal_waktu'])
                ? Carbon::parse($validated['tanggal_waktu'])
                : now();
            $items = $this->normalizeItems($validated['items']);
            $grandSubtotal = round((float) $items->sum('subtotal'), 2);
            $voucher = round((float) ($validated['voucher'] ?? 0), 2);

            if ($voucher > $grandSubtotal) {
                throw ValidationException::withMessages([
                    'voucher' => 'Voucher tidak boleh melebihi grand subtotal.',
                ]);
            }

            $ppn = round($grandSubtotal * 0.11, 2);
            $totalBayar = round($grandSubtotal + $ppn - $voucher, 2);
            $uangTunai = round((float) $validated['uang_tunai'], 2);

            if ($uangTunai < $totalBayar) {
                throw ValidationException::withMessages([
                    'uang_tunai' => 'Uang tunai tidak boleh kurang dari total pembayaran.',
                ]);
            }

            $poinTransaksi = (int) floor($totalBayar / 10000);

            $transaksi = Transaksi::query()->create([
                'no_bon' => $this->generateNoBon($transactionDate),
                'tanggal_waktu' => $transactionDate,
                'id_kasir' => $validated['id_kasir'],
                'id_member' => $validated['id_member'] ?? null,
                'voucher' => $voucher,
                'ppn' => $ppn,
                'total_bayar' => $totalBayar,
                'uang_tunai' => $uangTunai,
                'kembalian' => round($uangTunai - $totalBayar, 2),
                'poin_transaksi' => $poinTransaksi,
            ]);

            foreach ($items as $item) {
                DetailTransaksi::query()->create([
                    'id_transaksi' => $transaksi->id_transaksi,
                    'id_menu' => $item['menu']->id_menu,
                    'qty' => $item['qty'],
                    'harga_satuan' => $item['harga_satuan'],
                    'subtotal' => $item['subtotal'],
                    'diskon' => $item['diskon'],
                ]);
            }

            if (! empty($validated['id_member'])) {
                Member::query()
                    ->where('id_member', $validated['id_member'])
                    ->increment('total_poin', $poinTransaksi);
            }

            return $transaksi->load(['kasir', 'member', 'detailTransaksi.menu']);
        });
    }

    public function generateNoBon(?Carbon $date = null): string
    {
        $date ??= now();
        $prefix = 'TRX-'.$date->format('Ymd').'-';

        $lastNoBon = Transaksi::query()
            ->whereDate('tanggal_waktu', $date->toDateString())
            ->lockForUpdate()
            ->orderByDesc('no_bon')
            ->value('no_bon');

        $lastNumber = $lastNoBon ? (int) substr($lastNoBon, -4) : 0;

        return $prefix.str_pad((string) ($lastNumber + 1), 4, '0', STR_PAD_LEFT);
    }

    private function normalizeItems(array $items): Collection
    {
        return collect($items)->map(function (array $item) {
            $menu = Menu::query()->findOrFail($item['id_menu']);
            $qty = (int) $item['qty'];
            $hargaSatuan = round((float) $menu->harga, 2);
            $diskon = round((float) ($item['diskon'] ?? 0), 2);
            $subtotalItem = round($qty * $hargaSatuan, 2);

            if ($diskon > $subtotalItem) {
                throw ValidationException::withMessages([
                    'items' => "Diskon untuk {$menu->nama_menu} tidak boleh melebihi subtotal item.",
                ]);
            }

            return [
                'menu' => $menu,
                'qty' => $qty,
                'harga_satuan' => $hargaSatuan,
                'diskon' => $diskon,
                'subtotal' => round($subtotalItem - $diskon, 2),
            ];
        });
    }
}
