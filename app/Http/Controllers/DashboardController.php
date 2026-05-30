<?php

namespace App\Http\Controllers;

use App\Models\Kasir;
use App\Models\Member;
use App\Models\Menu;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $transactions = Transaksi::query()
            ->where('tanggal_waktu', '>=', now()->subMonths(12)->startOfMonth())
            ->get(['tanggal_waktu', 'total_bayar']);

        $dailyLabels = collect(range(6, 0))
            ->map(fn ($offset) => now()->subDays($offset)->format('d M'))
            ->values();
        $dailyData = $dailyLabels->map(function ($label) use ($transactions) {
            return round((float) $transactions
                ->filter(fn ($trx) => Carbon::parse($trx->tanggal_waktu)->format('d M') === $label)
                ->sum('total_bayar'), 2);
        });

        $monthlyLabels = collect(range(11, 0))
            ->map(fn ($offset) => now()->subMonths($offset)->format('M Y'))
            ->values();
        $monthlyData = $monthlyLabels->map(function ($label) use ($transactions) {
            return round((float) $transactions
                ->filter(fn ($trx) => Carbon::parse($trx->tanggal_waktu)->format('M Y') === $label)
                ->sum('total_bayar'), 2);
        });

        return view('dashboard', [
            'stats' => [
                'total_transaksi' => Transaksi::query()->count(),
                'total_pendapatan' => Transaksi::query()->sum('total_bayar'),
                'total_member' => Member::query()->count(),
                'total_menu' => Menu::query()->count(),
                'total_kasir' => Kasir::query()->count(),
            ],
            'dailyLabels' => $dailyLabels,
            'dailyData' => $dailyData,
            'monthlyLabels' => $monthlyLabels,
            'monthlyData' => $monthlyData,
            'recentTransactions' => Transaksi::query()
                ->with(['kasir', 'member'])
                ->latest('tanggal_waktu')
                ->take(5)
                ->get(),
        ]);
    }
}
