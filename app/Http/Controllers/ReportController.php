<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function daily(Request $request): View
    {
        $date = $request->string('date')->toString() ?: now()->toDateString();

        return view('reports.daily', $this->buildResponseData('daily', $date));
    }

    public function monthly(Request $request): View
    {
        $month = (int) ($request->input('month') ?: now()->month);
        $year = (int) ($request->input('year') ?: now()->year);

        return view('reports.monthly', $this->buildResponseData('monthly', compact('month', 'year')));
    }

    public function yearly(Request $request): View
    {
        $year = (int) ($request->input('year') ?: now()->year);

        return view('reports.yearly', $this->buildResponseData('yearly', $year));
    }

    public function exportPdf(Request $request, string $type)
    {
        $payload = match ($type) {
            'daily' => $request->string('date')->toString() ?: now()->toDateString(),
            'monthly' => ['month' => (int) ($request->input('month') ?: now()->month), 'year' => (int) ($request->input('year') ?: now()->year)],
            default => (int) ($request->input('year') ?: now()->year),
        };

        $data = $this->buildResponseData($type, $payload);
        $pdf = Pdf::loadView('reports.export-pdf', $data + ['exportType' => $type]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            "laporan-{$type}.pdf"
        );
    }

    public function exportExcel(Request $request, string $type)
    {
        $payload = match ($type) {
            'daily' => $request->string('date')->toString() ?: now()->toDateString(),
            'monthly' => ['month' => (int) ($request->input('month') ?: now()->month), 'year' => (int) ($request->input('year') ?: now()->year)],
            default => (int) ($request->input('year') ?: now()->year),
        };

        $data = $this->buildResponseData($type, $payload);

        return Excel::download(
            new ReportExport($data['transactions'], $data['summary'], $data['periodLabel']),
            "laporan-{$type}.xlsx"
        );
    }

    private function buildResponseData(string $type, mixed $payload): array
    {
        [$transactions, $periodLabel] = match ($type) {
            'daily' => $this->buildDailyReport($payload),
            'monthly' => $this->buildMonthlyReport($payload['month'], $payload['year']),
            default => $this->buildYearlyReport($payload),
        };

        $summary = [
            'total_transaksi' => $transactions->count(),
            'total_pendapatan' => $transactions->sum('total_bayar'),
            'total_ppn' => $transactions->sum('ppn'),
            'total_voucher' => $transactions->sum('voucher'),
            'total_poin' => $transactions->sum('poin_transaksi'),
        ];

        return compact('transactions', 'summary', 'periodLabel');
    }

    private function buildDailyReport(string $date): array
    {
        $parsed = Carbon::parse($date);
        $transactions = $this->baseTransactionQuery()
            ->whereDate('tanggal_waktu', $parsed->toDateString())
            ->get();

        return [$transactions, 'Harian - '.$parsed->translatedFormat('d F Y')];
    }

    private function buildMonthlyReport(int $month, int $year): array
    {
        $transactions = $this->baseTransactionQuery()
            ->whereYear('tanggal_waktu', $year)
            ->whereMonth('tanggal_waktu', $month)
            ->get();

        return [$transactions, 'Bulanan - '.Carbon::create($year, $month, 1)->translatedFormat('F Y')];
    }

    private function buildYearlyReport(int $year): array
    {
        $transactions = $this->baseTransactionQuery()
            ->whereYear('tanggal_waktu', $year)
            ->get();

        return [$transactions, 'Tahunan - '.$year];
    }

    private function baseTransactionQuery(): Builder
    {
        return Transaksi::query()
            ->with(['kasir', 'member'])
            ->orderByDesc('tanggal_waktu');
    }
}
