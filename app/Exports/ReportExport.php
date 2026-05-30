<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromView;

class ReportExport implements FromView
{
    public function __construct(
        private readonly Collection $transactions,
        private readonly array $summary,
        private readonly string $periodLabel,
    ) {
    }

    public function view(): View
    {
        return view('reports.export-excel', [
            'transactions' => $this->transactions,
            'summary' => $this->summary,
            'periodLabel' => $this->periodLabel,
        ]);
    }
}
