<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Services\AuditService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $portfolio = $this->portfolio($filters);
        $totals = (clone $portfolio)->toBase()->selectRaw(
            'COUNT(*) AS loan_count,
             COUNT(CASE WHEN status = ? THEN 1 END) AS active_count,
             COALESCE(SUM(principal), 0) AS principal,
             COALESCE(SUM(outstanding_balance), 0) AS outstanding',
            ['active']
        )->first();

        return view('reports.index', [
            'filters' => $filters,
            'totals' => $totals,
            'loans' => $this->ordered($portfolio)->paginate(15)->appends($filters),
        ]);
    }

    public function export(Request $request, AuditService $audit): StreamedResponse
    {
        $loans = $this->ordered($this->portfolio($this->filters($request)));
        $audit->record('report.exported', 'portfolio', [], 'Reporte de cartera');

        return response()->streamDownload(function () use ($loans): void {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Préstamo', 'Socio', 'Producto', 'Principal (DOP)', 'Saldo actual (DOP)', 'Desembolso', 'Estado'], escape: '');

            foreach ($loans->lazy(250) as $loan) {
                fputcsv($output, [
                    $this->csvText($loan->loan_number),
                    $this->csvText($loan->application->membership->person->full_name),
                    $this->csvText($loan->application->productName()),
                    $loan->principal,
                    $loan->outstanding_balance,
                    $loan->disbursed_at->toDateString(),
                    $this->csvText(Loan::STATUS_LABELS[$loan->status] ?? $loan->status),
                ], escape: '');
            }

            fclose($output);
        }, 'reporte-orcodom-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Loan::STATUS_LABELS))],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'until' => ['nullable', 'date_format:Y-m-d', Rule::when($request->filled('from'), 'after_or_equal:from')],
        ], [
            'status.in' => 'Selecciona un estado válido.',
            'from.date_format' => 'Indica una fecha inicial válida.',
            'until.date_format' => 'Indica una fecha final válida.',
            'until.after_or_equal' => 'La fecha final no puede ser anterior a la fecha inicial.',
        ]);
    }

    /** @return Builder<Loan> */
    private function portfolio(array $filters): Builder
    {
        return Loan::query()
            ->searchBorrowerOrNumber($filters['search'] ?? '')
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('disbursed_at', '>=', $from))
            ->when($filters['until'] ?? null, fn ($query, $until) => $query->whereDate('disbursed_at', '<=', $until));
    }

    /**
     * @param  Builder<Loan>  $portfolio
     * @return Builder<Loan>
     */
    private function ordered(Builder $portfolio): Builder
    {
        return $portfolio->with(['application.membership.person', 'application.product'])->latest('disbursed_at')->latest('id');
    }

    private function csvText(string $value): string
    {
        return preg_match('/^\s*[=+\-@]|^[\t\r\n]/u', $value) ? "'".$value : $value;
    }
}
