<?php

namespace App\Http\Controllers;

use App\Models\FinanceAnnualBudget;
use App\Models\FinanceBudgetAllocation;
use App\Models\FinanceExpense;
use App\Models\FinanceIncome;
use App\Models\FinanceMonthlyBudget;
use App\Models\Product;
use App\Models\PublicProductProposal;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class FinanceAdminController extends Controller
{
    private const MONTHS = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function page(Request $request): View
    {
        $year = (int) $request->query('year', now()->year);
        abort_unless($year >= 2000 && $year <= 2100, 422);
        $request->query->set('year', $year);
        $request->query->remove('month');
        $request->query->remove('search');
        $request->query->remove('direction');

        $expensePage = $this->expenses($request)->getData(true);
        $initialExpenseRows = $expensePage['data']['data'] ?? [];
        $initialExpenseLastPage = (int) ($expensePage['data']['last_page'] ?? 1);
        $initialExpenseTotal = (float) FinanceExpense::query()
            ->where('period', 'like', sprintf('%04d-%%', $year))
            ->sum('total_amount');
        $acceptedProposalPlans = PublicProductProposal::query()
            ->with(['items', 'approvedItems'])
            ->where('status', 'accepted')
            ->whereNull('archived_at')
            ->whereHas('registeredProduct')
            ->with('registeredProduct:id,name')
            ->orderBy('product_name')
            ->get();

        return view('finance', [
            'initialExpenseRows' => $initialExpenseRows,
            'initialExpenseLastPage' => $initialExpenseLastPage,
            'initialExpenseTotal' => $initialExpenseTotal,
            'approvedProductPlans' => $acceptedProposalPlans,
        ]);
    }

    public function workspace(Request $request): JsonResponse
    {
        $year = (int) $request->query('year', now()->year);
        abort_unless($year >= 2000 && $year <= 2100, 422);
        $this->ensureCashSettings();
        $incomes = FinanceIncome::query()->where('period', 'like', sprintf('%04d-%%', $year));
        $expenses = FinanceExpense::query()->where('period', 'like', sprintf('%04d-%%', $year));
        $incomeTotal = (float) $incomes->sum('amount');
        $expenseTotal = (float) $expenses->sum('total_amount');
        $opening = (float) DB::table('finance_cash_settings')->value('opening_balance');
        $annual = (float) FinanceAnnualBudget::query()->where('year', $year)->value('total_amount');
        $annualModel = FinanceAnnualBudget::query()->with('monthlyAllocations')->where('year', $year)->first();
        $monthAllocations = $annualModel?->monthlyAllocations->keyBy('month') ?? collect();
        $allocationTotal = (float) FinanceBudgetAllocation::query()->where('year', $year)->sum('amount');
        $transactions = collect();
        $incomes->latest('income_date')->limit(12)->get()->each(fn (FinanceIncome $income) => $transactions->push([
            'id' => $income->id, 'type' => 'Pemasukan', 'date' => $income->income_date->format('Y-m-d'), 'number' => $income->transaction_number,
            'category' => $income->category, 'description' => $income->description ?: $income->source_name, 'related' => $income->source_name, 'amount' => $income->amount,
        ]));
        $expenses->with('proposal:id,product_name')->latest('expense_date')->limit(12)->get()->each(fn (FinanceExpense $expense) => $transactions->push([
            'id' => $expense->id, 'type' => 'Pengeluaran', 'date' => $expense->expense_date->format('Y-m-d'), 'number' => $expense->transaction_number,
            'category' => $expense->category, 'description' => $expense->item_name, 'related' => $expense->proposal?->product_name ?? $expense->product_name ?? $expense->activity_name ?? 'Operasional', 'amount' => $expense->total_amount,
        ]));
        $months = [];
        for ($month = 1; $month <= 12; $month++) {
            $period = sprintf('%04d-%02d', $year, $month);
            $budgetAmount = (float) ($monthAllocations->get($month)?->amount ?? 0);
            $spentAmount = (float) FinanceExpense::query()->where('period', $period)->sum('total_amount');
            $months[] = ['period' => $period, 'name' => self::MONTHS[$month], 'budget' => $budgetAmount, 'spent' => $spentAmount, 'remaining' => $budgetAmount - $spentAmount,
                'income' => (float) FinanceIncome::query()->where('period', $period)->sum('amount'),
                'expense' => $spentAmount];
        }

        return response()->json(['data' => [
            'summary' => ['opening_balance' => $opening, 'cash_balance' => $opening + $incomeTotal - $expenseTotal,
                'income' => $incomeTotal, 'expense' => $expenseTotal, 'annual_budget' => $annual,
                'allocation' => $allocationTotal, 'remaining_budget' => max(0, $annual - $expenseTotal)],
            'months' => $months, 'transactions' => $transactions->sortByDesc('date')->take(12)->values(),
            'categories' => FinanceExpense::query()->selectRaw('category, SUM(total_amount) as total')->where('period', 'like', sprintf('%04d-%%', $year))->groupBy('category')->orderByDesc('total')->get(),
            'products' => FinanceBudgetAllocation::query()->with('product:id,name')->where('year', $year)->latest()->get()->map(function (FinanceBudgetAllocation $allocation): array {
                $spent = FinanceExpense::query()->where('product_id', $allocation->product_id)->where('period', 'like', sprintf('%04d-%%', $allocation->year))->sum('total_amount');

                return ['id' => $allocation->id, 'name' => $allocation->name, 'type' => $allocation->type, 'category' => $allocation->category, 'product_id' => $allocation->product_id, 'product_name' => $allocation->product_name,
                    'period' => $allocation->month ? sprintf('%04d-%02d', $allocation->year, $allocation->month) : (string) $allocation->year,
                    'amount' => $allocation->amount, 'spent' => (float) $spent, 'remaining' => (float) $allocation->amount - (float) $spent];
            }),
            'product_options' => Product::query()->orderBy('name')->get(['id', 'name']),
        ]]);
    }

    public function saveOpeningBalance(Request $request): JsonResponse
    {
        $data = $request->validate(['opening_balance' => ['required', 'numeric', 'min:0', 'max:99999999999999.99']]);
        DB::table('finance_cash_settings')->updateOrInsert(['id' => 1], ['opening_balance' => $data['opening_balance'], 'updated_by' => $request->user()->getKey(), 'updated_at' => now(), 'created_at' => now()]);

        return response()->json(['data' => ['opening_balance' => $data['opening_balance']]]);
    }

    public function storeIncome(Request $request): JsonResponse
    {
        $data = $request->validate(['income_date' => ['required', 'date_format:Y-m-d'], 'source_name' => ['required', 'string', 'max:255'], 'category' => ['required', 'string', 'max:100'], 'amount' => ['required', 'numeric', 'gt:0', 'max:99999999999999.99'], 'description' => ['nullable', 'string', 'max:5000'], 'receipt' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240']]);
        $path = $request->file('receipt')?->store('finance-incomes/receipts', 'local');
        unset($data['receipt']);
        $income = FinanceIncome::create(['transaction_number' => 'IN-'.now()->format('Y').'-'.Str::upper(Str::random(10)), ...$data, 'period' => substr($data['income_date'], 0, 7), 'receipt_path' => $path, 'receipt_name' => $request->file('receipt')?->getClientOriginalName(), 'created_by' => $request->user()->getKey()]);

        return response()->json(['data' => $income], 201);
    }

    public function incomes(Request $request): JsonResponse
    {
        $data = $request->validate(['year' => ['required', 'integer', 'between:2000,2100'], 'month' => ['nullable', 'integer', 'between:1,12'], 'search' => ['nullable', 'string', 'max:255']]);
        $query = FinanceIncome::query()->where('period', 'like', sprintf('%04d-%%', $data['year']))->when(isset($data['month']), fn (Builder $q) => $q->where('period', sprintf('%04d-%02d', $data['year'], $data['month'])))->when(filled($data['search'] ?? null), fn (Builder $q) => $q->where(fn (Builder $x) => $x->where('source_name', 'like', '%'.$data['search'].'%')->orWhere('description', 'like', '%'.$data['search'].'%')));

        return response()->json(['data' => $query->latest('income_date')->paginate(20)]);
    }

    public function transactions(Request $request): JsonResponse
    {
        $filters = $request->validate(['year' => ['required', 'integer', 'between:2000,2100'], 'month' => ['nullable', 'integer', 'between:1,12'], 'type' => ['nullable', 'in:income,expense'], 'category' => ['nullable', 'string', 'max:100'], 'search' => ['nullable', 'string', 'max:255'], 'date_from' => ['nullable', 'date_format:Y-m-d'], 'date_to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:date_from']]);
        $period = isset($filters['month']) ? sprintf('%04d-%02d', $filters['year'], $filters['month']) : sprintf('%04d-%%', $filters['year']);
        $incomeRows = collect();
        $expenseRows = collect();
        if (($filters['type'] ?? 'income') === 'income' || empty($filters['type'])) {
            $incomeRows = FinanceIncome::query()->where('period', isset($filters['month']) ? '=' : 'like', $period)
                ->when(isset($filters['date_from']), fn (Builder $q) => $q->whereDate('income_date', '>=', $filters['date_from']))
                ->when(isset($filters['date_to']), fn (Builder $q) => $q->whereDate('income_date', '<=', $filters['date_to']))
                ->when(isset($filters['category']), fn (Builder $q) => $q->where('category', $filters['category']))
                ->when(filled($filters['search'] ?? null), fn (Builder $q) => $q->where(fn (Builder $x) => $x->where('transaction_number', 'like', '%'.$filters['search'].'%')->orWhere('source_name', 'like', '%'.$filters['search'].'%')->orWhere('description', 'like', '%'.$filters['search'].'%')))
                ->get()->map(fn (FinanceIncome $row): array => ['id' => $row->id, 'type' => 'Pemasukan', 'type_key' => 'income', 'number' => $row->transaction_number, 'date' => $row->income_date->format('Y-m-d'), 'category' => $row->category, 'description' => $row->description ?: $row->source_name, 'related' => $row->source_name, 'amount' => (float) $row->amount, 'source' => 'Pencatatan langsung']);
        }
        if (($filters['type'] ?? 'expense') === 'expense' || empty($filters['type'])) {
            $expenseRows = FinanceExpense::query()->with('proposal:id,product_name')->where('period', isset($filters['month']) ? '=' : 'like', $period)
                ->when(isset($filters['date_from']), fn (Builder $q) => $q->whereDate('expense_date', '>=', $filters['date_from']))
                ->when(isset($filters['date_to']), fn (Builder $q) => $q->whereDate('expense_date', '<=', $filters['date_to']))
                ->when(isset($filters['category']), fn (Builder $q) => $q->where('category', $filters['category']))
                ->when(filled($filters['search'] ?? null), fn (Builder $q) => $q->where(fn (Builder $x) => $x->where('transaction_number', 'like', '%'.$filters['search'].'%')->orWhere('item_name', 'like', '%'.$filters['search'].'%')->orWhere('product_name', 'like', '%'.$filters['search'].'%')->orWhere('activity_name', 'like', '%'.$filters['search'].'%')))
                ->get()->map(fn (FinanceExpense $row): array => ['id' => $row->id, 'type' => 'Pengeluaran', 'type_key' => 'expense', 'number' => $row->transaction_number, 'date' => $row->expense_date->format('Y-m-d'), 'category' => $row->category, 'description' => $row->item_name, 'related' => $row->proposal?->product_name ?? $row->product_name ?? $row->activity_name ?? 'Operasional', 'amount' => (float) $row->total_amount, 'source' => $row->source === 'proposal' ? 'Pengajuan produk' : 'Pencatatan langsung']);
        }
        $rows = $incomeRows->concat($expenseRows)->sortByDesc('date')->values();

        return response()->json(['data' => $rows]);
    }

    public function destroyIncome(FinanceIncome $income): JsonResponse
    {
        $income->delete();

        return response()->json([], 204);
    }

    public function storeAllocation(Request $request): JsonResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255'], 'type' => ['required', 'in:product,operational'], 'category' => ['required', 'string', 'max:100'], 'year' => ['required', 'integer', 'between:2000,2100'], 'month' => ['nullable', 'integer', 'between:1,12'], 'product_id' => ['nullable', 'integer', 'exists:products,id'], 'product_name' => ['nullable', 'string', 'max:255'], 'amount' => ['required', 'numeric', 'gt:0', 'max:99999999999999.99'], 'description' => ['nullable', 'string', 'max:5000']]);
        if ($data['type'] === 'product' && blank($data['product_name'] ?? null) && empty($data['product_id'])) {
            throw ValidationException::withMessages(['product_name' => 'Pilih produk atau isi nama produk baru.']);
        }
        $data['created_by'] = $request->user()->getKey();
        $allocation = FinanceBudgetAllocation::create($data);

        return response()->json(['data' => $allocation], 201);
    }

    public function destroyAllocation(FinanceBudgetAllocation $allocation): JsonResponse
    {
        $allocation->delete();

        return response()->json([], 204);
    }

    public function updateAllocation(Request $request, FinanceBudgetAllocation $allocation): JsonResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255'], 'type' => ['required', 'in:product,operational'], 'category' => ['required', 'string', 'max:100'], 'year' => ['required', 'integer', 'between:2000,2100'], 'month' => ['nullable', 'integer', 'between:1,12'], 'product_id' => ['nullable', 'integer', 'exists:products,id'], 'product_name' => ['nullable', 'string', 'max:255'], 'amount' => ['required', 'numeric', 'gt:0', 'max:99999999999999.99'], 'description' => ['nullable', 'string', 'max:5000']]);
        $data['updated_by'] = $request->user()->getKey();
        $allocation->update($data);

        return response()->json(['data' => $allocation->fresh()]);
    }

    public function export(Request $request): StreamedResponse
    {
        $data = $request->validate(['year' => ['required', 'integer', 'between:2000,2100'], 'month' => ['nullable', 'integer', 'between:1,12'], 'format' => ['nullable', 'in:csv,pdf']]);
        $period = sprintf('%04d-%%', $data['year']);
        $monthFilter = isset($data['month']) ? sprintf('%04d-%02d', $data['year'], $data['month']) : null;
        if (($data['format'] ?? 'csv') === 'pdf') {
            $incomes = FinanceIncome::query()->where('period', $monthFilter ? '=' : 'like', $monthFilter ?? $period)->orderBy('income_date')->get();
            $expenses = FinanceExpense::query()->with('proposal:id,product_name')->where('period', $monthFilter ? '=' : 'like', $monthFilter ?? $period)->orderBy('expense_date')->get();
            $lines = ['LAPORAN KEUANGAN UCIC AI CENTER', 'Periode: '.($monthFilter ?? (string) $data['year']), ''];
            $totalIncome = (float) $incomes->sum('amount');
            $totalExpense = (float) $expenses->sum('total_amount');
            $lines[] = 'Total pemasukan: Rp '.number_format($totalIncome, 0, ',', '.');
            $lines[] = 'Total pengeluaran: Rp '.number_format($totalExpense, 0, ',', '.');
            $lines[] = 'Saldo bersih periode: Rp '.number_format($totalIncome - $totalExpense, 0, ',', '.');
            $lines[] = '';
            $lines[] = 'Tanggal | Jenis | Kategori | Keterangan | Nominal';
            foreach ($incomes as $income) {
                $lines[] = $income->income_date->format('Y-m-d').' | Masuk | '.$income->category.' | '.$income->source_name.' | Rp '.number_format((float) $income->amount, 0, ',', '.');
            }
            foreach ($expenses as $expense) {
                $related = $expense->proposal?->product_name ?? $expense->product_name ?? $expense->activity_name ?? 'Operasional';
                $lines[] = $expense->expense_date->format('Y-m-d').' | Keluar | '.$expense->category.' | '.$expense->item_name.' - '.$related.' | Rp '.number_format((float) $expense->total_amount, 0, ',', '.');
            }
            $pdf = $this->buildSimplePdf($lines);

            return response()->streamDownload(static function () use ($pdf): void {
                echo $pdf;
            }, 'laporan-keuangan-'.$data['year'].'.pdf', ['Content-Type' => 'application/pdf']);
        }
        $filename = 'laporan-keuangan-'.$data['year'].'.csv';

        return response()->streamDownload(function () use ($data, $period): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nomor Transaksi', 'Tanggal', 'Jenis', 'Kategori', 'Keterangan', 'Produk/Kegiatan', 'Nominal']);
            $monthFilter = isset($data['month']) ? sprintf('%04d-%02d', $data['year'], $data['month']) : null;
            $incomeQuery = FinanceIncome::query();
            $expenseQuery = FinanceExpense::query()->with('proposal:id,product_name');
            if ($monthFilter !== null) {
                $incomeQuery->where('period', $monthFilter);
                $expenseQuery->where('period', $monthFilter);
            } else {
                $incomeQuery->where('period', 'like', $period);
                $expenseQuery->where('period', 'like', $period);
            }
            foreach ($incomeQuery->get() as $income) {
                fputcsv($out, [$income->transaction_number, $income->income_date->format('Y-m-d'), 'Pemasukan', $income->category, $income->description, $income->source_name, $income->amount]);
            }
            foreach ($expenseQuery->get() as $expense) {
                fputcsv($out, [$expense->transaction_number, $expense->expense_date->format('Y-m-d'), 'Pengeluaran', $expense->category, $expense->item_name, $expense->proposal?->product_name ?? $expense->product_name ?? $expense->activity_name, $expense->total_amount]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @param array<int, string> $lines */
    private function buildSimplePdf(array $lines): string
    {
        $pages = array_chunk($lines, 48);
        $pageIds = [];
        foreach (array_keys($pages) as $index) {
            $pageIds[] = 4 + ($index * 2);
        }
        $objects = [1 => '<< /Type /Catalog /Pages 2 0 R >>', 2 => '<< /Type /Pages /Kids ['.implode(' ', array_map(fn (int $id): string => $id.' 0 R', $pageIds)).'] /Count '.count($pages).' >>', 3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>'];
        foreach ($pages as $index => $pageLines) {
            $pageId = 4 + ($index * 2);
            $contentId = $pageId + 1;
            $stream = "BT\n/F1 9 Tf\n42 800 Td\n";
            foreach ($pageLines as $line) {
                $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $line) ?: '';
                $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], substr($text, 0, 145));
                $stream .= '('.$text.") Tj\n0 -15 Td\n";
            }
            $stream .= 'ET';
            $objects[$pageId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 842] /Resources << /Font << /F1 3 0 R >> >> /Contents '.$contentId.' 0 R >>';
            $objects[$contentId] = '<< /Length '.strlen($stream).">>\nstream\n".$stream."\nendstream";
        }
        ksort($objects);
        $pdf = "%PDF-1.4\n%UCIC\n";
        $offsets = [0];
        foreach ($objects as $id => $object) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id." 0 obj\n".$object."\nendobj\n";
        }
        $xref = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($id = 1; $id < $count; $id++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }
        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";

        return $pdf;
    }

    private function ensureCashSettings(): void
    {
        DB::table('finance_cash_settings')->insertOrIgnore(['id' => 1, 'opening_balance' => 0, 'created_at' => now(), 'updated_at' => now()]);
    }

    public function proposalOptions(): JsonResponse
    {
        $proposals = PublicProductProposal::query()->where('status', 'accepted')
            ->whereHas('registeredProduct')
            ->where('approved_budget', '>', 0)->orderBy('product_name')->get(['id', 'product_name', 'slot', 'public_proposal_period_id', 'approved_budget']);

        return response()->json(['data' => $proposals]);
    }

    public function overview(int $year): JsonResponse
    {
        $budget = FinanceAnnualBudget::query()->with('monthlyAllocations')->where('year', $year)->first();
        $periodPrefix = sprintf('%04d-', $year);
        $yearProposals = PublicProductProposal::query()->whereHas('period', fn (Builder $query) => $query->where('month', 'like', $periodPrefix.'%'));
        $requestedTotal = (float) DB::table('public_product_proposal_items')
            ->join('public_product_proposals', 'public_product_proposals.id', '=', 'public_product_proposal_items.public_product_proposal_id')
            ->join('public_proposal_periods', 'public_proposal_periods.id', '=', 'public_product_proposals.public_proposal_period_id')
            ->where('public_proposal_periods.month', 'like', $periodPrefix.'%')
            ->sum('public_product_proposal_items.requested_amount');
        $approvedTotal = (float) (clone $yearProposals)->where('status', 'accepted')->sum('approved_budget');
        $disbursedTotal = (float) (clone $yearProposals)->sum('disbursed_amount');
        $actualSpent = (float) FinanceExpense::query()->where('period', 'like', $periodPrefix.'%')->sum('total_amount');
        $annualTotal = (float) ($budget?->total_amount ?? 0);

        $spentByMonth = FinanceExpense::query()
            ->selectRaw('period, SUM(total_amount) as total')
            ->where('period', 'like', $periodPrefix.'%')
            ->groupBy('period')
            ->pluck('total', 'period');
        $allocations = $budget?->monthlyAllocations->keyBy('month') ?? collect();
        $months = collect(self::MONTHS)->map(function (string $name, int $month) use ($allocations, $spentByMonth, $year): array {
            $period = sprintf('%04d-%02d', $year, $month);
            $allocation = (float) ($allocations->get($month)?->amount ?? 0);
            $spent = (float) ($spentByMonth[$period] ?? 0);

            return [
                'month' => $period,
                'name' => $name,
                'budget' => number_format($allocation, 2, '.', ''),
                'spent' => number_format($spent, 2, '.', ''),
                'remaining' => number_format($allocation - $spent, 2, '.', ''),
                'usage_percent' => $allocation > 0 ? min(100, round($spent / $allocation * 100, 1)) : 0,
            ];
        })->values();

        $productSpend = FinanceExpense::query()
            ->join('public_product_proposals', 'public_product_proposals.id', '=', 'finance_expenses.public_product_proposal_id')
            ->selectRaw('public_product_proposals.id as proposal_id, public_product_proposals.product_name, SUM(finance_expenses.total_amount) as total_spent')
            ->where('finance_expenses.period', 'like', $periodPrefix.'%')
            ->groupBy('public_product_proposals.id', 'public_product_proposals.product_name')
            ->orderByDesc('total_spent')
            ->get();

        return response()->json(['data' => [
            'year' => $year,
            'summary' => [
                'annual_budget' => number_format($annualTotal, 2, '.', ''),
                'actual_spent' => number_format($actualSpent, 2, '.', ''),
                'annual_remaining' => number_format($annualTotal - $actualSpent, 2, '.', ''),
                'requested_total' => number_format($requestedTotal, 2, '.', ''),
                'approved_total' => number_format($approvedTotal, 2, '.', ''),
                'disbursed_total' => number_format($disbursedTotal, 2, '.', ''),
                'undisbursed_total' => number_format(max(0, $approvedTotal - $disbursedTotal), 2, '.', ''),
                'allocated_total' => number_format((float) $allocations->sum('amount'), 2, '.', ''),
            ],
            'months' => $months,
            'product_spend' => $productSpend,
        ]]);
    }

    public function saveAnnualBudget(Request $request): JsonResponse
    {
        $data = $request->validate([
            'year' => ['required', 'integer', 'between:2000,2100'],
            'total_amount' => ['required', 'numeric', 'min:0', 'max:99999999999999.99'],
        ]);

        $budget = DB::transaction(function () use ($data, $request): FinanceAnnualBudget {
            $budget = FinanceAnnualBudget::query()->firstOrCreate(['year' => $data['year']]);
            $budget = FinanceAnnualBudget::query()->lockForUpdate()->findOrFail($budget->getKey());
            $allocated = (float) $budget->monthlyAllocations()->sum('amount');
            if ((float) $data['total_amount'] < $allocated) {
                throw ValidationException::withMessages(['total_amount' => 'Anggaran tahunan tidak boleh lebih kecil dari total alokasi bulanan.']);
            }
            $budget->update(['total_amount' => $data['total_amount'], 'updated_by' => $request->user()->getKey()]);

            return $budget->fresh();
        });

        return response()->json(['data' => $budget]);
    }

    public function saveMonthlyBudget(Request $request, int $year, int $month): JsonResponse
    {
        abort_unless($year >= 2000 && $year <= 2100, 404);
        abort_unless($month >= 1 && $month <= 12, 404);
        $data = $request->validate(['amount' => ['required', 'numeric', 'min:0', 'max:99999999999999.99']]);

        $allocation = DB::transaction(function () use ($data, $year, $month): FinanceMonthlyBudget {
            $budget = FinanceAnnualBudget::query()->firstOrCreate(['year' => $year]);
            $budget = FinanceAnnualBudget::query()->lockForUpdate()->findOrFail($budget->getKey());
            $existing = (float) $budget->monthlyAllocations()->where('month', '!=', $month)->sum('amount');
            if ($existing + (float) $data['amount'] > (float) $budget->total_amount) {
                throw ValidationException::withMessages(['amount' => 'Total alokasi bulanan akan melebihi anggaran tahunan.']);
            }

            return $budget->monthlyAllocations()->updateOrCreate(['month' => $month], ['amount' => $data['amount']]);
        });

        return response()->json(['data' => $allocation]);
    }

    public function expenses(Request $request): JsonResponse
    {
        $data = $request->validate([
            'year' => ['required', 'integer', 'between:2000,2100'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'proposal_id' => ['nullable', 'integer', 'exists:public_product_proposals,id'],
            'search' => ['nullable', 'string', 'max:255'],
            'direction' => ['nullable', 'in:asc,desc'],
            'sort' => ['nullable', 'in:expense_date,product_name,item_name,unit_price,total_amount,category'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);
        $query = FinanceExpense::query()->with('proposal:id,product_name,slot,public_proposal_period_id')
            ->where('period', 'like', sprintf('%04d-%%', $data['year']))
            ->when(isset($data['month']), fn (Builder $query) => $query->where('period', sprintf('%04d-%02d', $data['year'], $data['month'])))
            ->when(isset($data['proposal_id']), fn (Builder $query) => $query->where('public_product_proposal_id', $data['proposal_id']))
            ->when(filled($data['search'] ?? null), function (Builder $query) use ($data): void {
                $term = '%'.$data['search'].'%';
                $query->where(fn (Builder $expenses) => $expenses->where('transaction_number', 'like', $term)
                    ->orWhere('item_name', 'like', $term)
                    ->orWhereHas('proposal', fn (Builder $proposal) => $proposal->where('product_name', 'like', $term)));
            });

        $sortDirection = $data['direction'] ?? 'desc';
        $yearTotal = (float) FinanceExpense::query()
            ->where('period', 'like', sprintf('%04d-%%', $data['year']))
            ->sum('total_amount');

        $sortField = $data['sort'] ?? 'expense_date';
        if ($sortField === 'product_name') {
            $query->leftJoin('public_product_proposals', 'finance_expenses.public_product_proposal_id', '=', 'public_product_proposals.id')
                ->select('finance_expenses.*')
                ->orderByRaw('COALESCE(public_product_proposals.product_name, finance_expenses.product_name, finance_expenses.activity_name) '.$sortDirection);
        } else {
            $query->orderBy('finance_expenses.'.$sortField, $sortDirection);
        }

        return response()->json([
            'data' => $query
                ->orderBy('finance_expenses.id', $sortDirection)
                ->paginate(20),
            'year_total' => $yearTotal,
        ]);
    }

    public function storeExpense(Request $request): JsonResponse
    {
        $data = $this->validateExpense($request);
        $items = $data['items'];
        unset($data['items']);
        $total = collect($items)->sum(fn (array $item): float => (float) $item['quantity'] * (float) $item['unit_price']);
        $productName = isset($data['product_id']) ? Product::query()->whereKey($data['product_id'])->value('name') : null;
        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('finance-expenses/receipts', 'local');
            if ($receiptPath === false) {
                throw new \RuntimeException('Bukti transaksi gagal disimpan.');
            }
        }

        try {
            $expenses = DB::transaction(function () use ($data, $items, $total, $productName, $receiptPath, $request): array {
                $this->ensureBudgetAvailable($total, $data['expense_date']);
                $this->ensureAllocationCap($total, $productName, $data['product_id'] ?? null, $data['expense_date']);
                $created = [];
                foreach ($items as $index => $item) {
                    $created[] = FinanceExpense::create([
                        ...$data,
                        'item_name' => $item['name'],
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'transaction_number' => 'TRX-'.now()->format('Y').'-'.Str::upper(Str::random(10)),
                        'total_amount' => number_format((float) $item['quantity'] * (float) $item['unit_price'], 2, '.', ''),
                        'period' => substr($data['expense_date'], 0, 7),
                        'receipt_path' => $receiptPath,
                        'receipt_name' => $request->file('receipt')?->getClientOriginalName(),
                        'created_by' => $request->user()->getKey(),
                        'source' => 'direct',
                        'product_id' => null,
                        'product_name' => $productName,
                        'activity_name' => null,
                        'category' => $data['category'] ?? 'Operasional',
                    ]);
                }
                return collect($created)->map(fn (FinanceExpense $expense): FinanceExpense => $expense->load('proposal:id,product_name,slot,public_proposal_period_id'))->all();
            });
        } catch (Throwable $exception) {
            if ($receiptPath !== null) {
                Storage::disk('local')->delete($receiptPath);
            }
            throw $exception;
        }

        return response()->json(['data' => $expenses], 201);
    }

    public function showExpense(FinanceExpense $expense): JsonResponse
    {
        return response()->json(['data' => $expense->load('proposal:id,product_name,slot,public_proposal_period_id')]);
    }

    public function updateExpense(Request $request, FinanceExpense $expense): JsonResponse
    {
        $data = $this->validateExpense($request, false);
        $item = $data['items'][0];
        unset($data['items']);
        $oldReceipt = $expense->receipt_path;
        $newReceipt = null;
        if ($request->hasFile('receipt')) {
            $newReceipt = $request->file('receipt')->store('finance-expenses/receipts', 'local');
            if ($newReceipt === false) {
                throw new \RuntimeException('Bukti transaksi gagal disimpan.');
            }
        }

        try {
            $updated = DB::transaction(function () use ($data, $item, $expense, $newReceipt, $request): FinanceExpense {
                $expense = FinanceExpense::query()->lockForUpdate()->findOrFail($expense->getKey());
                $productName = isset($data['product_id']) ? Product::query()->whereKey($data['product_id'])->value('name') : null;
                $total = (float) $item['quantity'] * (float) $item['unit_price'];
                $this->ensureBudgetAvailable($total, $data['expense_date'], $expense);
                $this->ensureAllocationCap($total, $productName, $data['product_id'] ?? null, $data['expense_date'], $expense);
                $expense->update([
                    ...$data,
                    'item_name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_amount' => number_format($total, 2, '.', ''),
                    'period' => substr($data['expense_date'], 0, 7),
                    'receipt_path' => $newReceipt ?? $expense->receipt_path,
                    'receipt_name' => $newReceipt !== null ? $request->file('receipt')->getClientOriginalName() : $expense->receipt_name,
                    'source' => 'direct',
                    'public_product_proposal_id' => null,
                    'product_id' => null,
                    'product_name' => $productName,
                    'activity_name' => null,
                    'category' => $data['category'] ?? 'Operasional',
                    'updated_by' => $request->user()->getKey(),
                ]);

                return $expense->load('proposal:id,product_name,slot,public_proposal_period_id');
            });
        } catch (Throwable $exception) {
            if ($newReceipt !== null) {
                Storage::disk('local')->delete($newReceipt);
            }
            throw $exception;
        }

        if ($newReceipt !== null && $oldReceipt !== null) {
            Storage::disk('local')->delete($oldReceipt);
        }

        return response()->json(['data' => $updated]);
    }

    public function destroyExpense(FinanceExpense $expense): JsonResponse
    {
        $expense->delete();

        return response()->json([], 204);
    }

    public function receipt(FinanceExpense $expense): StreamedResponse
    {
        abort_if(blank($expense->receipt_path), 404);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($expense->receipt_path), 404);
        $mimeType = $disk->mimeType($expense->receipt_path);

        abort_unless(in_array($mimeType, ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'], true), 415);

        return $disk->response($expense->receipt_path, $expense->receipt_name, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Type' => $mimeType,
        ], 'inline');
    }

    /** @return array<string, mixed> */
    private function validateExpense(Request $request, bool $requireReceipt = false): array
    {
        $request->merge(['category' => $request->input('category', 'Operasional')]);

        return $request->validate([
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'category' => ['required', 'in:Produk baru,Perbaikan kerusakan,Peningkatan fitur,Perawatan rutin'],
            'description' => ['required', 'string', 'max:5000'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'expense_date' => ['required', 'date_format:Y-m-d'],
            'receipt' => [$requireReceipt ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);
    }

    private function ensureFundsAvailable(PublicProductProposal $proposal, float $newAmount, string $expenseDate, ?FinanceExpense $currentExpense = null): void
    {
        if ($proposal->status !== 'accepted' || (float) $proposal->approved_budget <= 0) {
            throw ValidationException::withMessages(['public_product_proposal_id' => 'Pengajuan harus diterima dan memiliki anggaran final sebelum pengeluaran ditautkan. Pencatatan ini tidak menyatakan dana sudah dicairkan.']);
        }

        $used = FinanceExpense::query()
            ->where('public_product_proposal_id', $proposal->getKey())
            ->when($currentExpense !== null, fn (Builder $query) => $query->where('id', '!=', $currentExpense->getKey()))
            ->sum('total_amount');
        if ((float) $used + $newAmount > (float) $proposal->approved_budget) {
            throw ValidationException::withMessages(['quantity' => 'Total pengeluaran melebihi anggaran final yang disetujui untuk produk ini.']);
        }

        $year = (int) substr($expenseDate, 0, 4);
        $month = (int) substr($expenseDate, 5, 2);
        $budget = FinanceAnnualBudget::query()->where('year', $year)->first();
        $allocation = $budget?->monthlyAllocations()->where('month', $month)->value('amount');
        if ($budget === null || $allocation === null) {
            throw ValidationException::withMessages(['expense_date' => 'Atur anggaran tahunan dan alokasi bulan transaksi terlebih dahulu.']);
        }

        $monthSpent = (float) FinanceExpense::query()
            ->where('period', sprintf('%04d-%02d', $year, $month))
            ->when($currentExpense !== null, fn (Builder $query) => $query->where('id', '!=', $currentExpense->getKey()))
            ->sum('total_amount');
        $yearSpent = (float) FinanceExpense::query()
            ->where('period', 'like', sprintf('%04d-%%', $year))
            ->when($currentExpense !== null, fn (Builder $query) => $query->where('id', '!=', $currentExpense->getKey()))
            ->sum('total_amount');
        if ($monthSpent + $newAmount > (float) $allocation || $yearSpent + $newAmount > (float) $budget->total_amount) {
            throw ValidationException::withMessages(['unit_price' => 'Pengeluaran melebihi anggaran yang masih tersedia pada bulan atau tahun tersebut.']);
        }
    }

    private function ensureProposalFundsAvailable(PublicProductProposal $proposal, float $amount, ?FinanceExpense $currentExpense = null): void
    {
        if ($proposal->status !== 'accepted' || (float) $proposal->approved_budget <= 0) {
            throw ValidationException::withMessages(['public_product_proposal_id' => 'Pengajuan harus diterima dan memiliki anggaran final sebelum pengeluaran ditautkan. Pencatatan ini tidak menyatakan dana sudah dicairkan.']);
        }
        $used = FinanceExpense::query()->where('public_product_proposal_id', $proposal->getKey())
            ->when($currentExpense !== null, fn (Builder $query) => $query->where('id', '!=', $currentExpense->getKey()))->sum('total_amount');
        if ((float) $used + $amount > (float) $proposal->approved_budget) {
            throw ValidationException::withMessages(['unit_price' => 'Total pengeluaran melebihi anggaran final yang disetujui untuk produk ini.']);
        }
    }

    private function ensureBudgetAvailable(float $amount, string $date, ?FinanceExpense $currentExpense = null): void
    {
        $year = (int) substr($date, 0, 4);
        $month = (int) substr($date, 5, 2);
        $budget = FinanceAnnualBudget::query()->where('year', $year)->first();
        $allocation = $budget?->monthlyAllocations()->where('month', $month)->value('amount');
        if ($budget === null || $allocation === null) {
            throw ValidationException::withMessages(['expense_date' => 'Atur anggaran tahunan dan alokasi bulan transaksi terlebih dahulu.']);
        }
        $period = sprintf('%04d-%02d', $year, $month);
        $spentMonth = FinanceExpense::query()->where('period', $period)->when($currentExpense !== null, fn (Builder $query) => $query->where('id', '!=', $currentExpense->getKey()))->sum('total_amount');
        $spentYear = FinanceExpense::query()->where('period', 'like', sprintf('%04d-%%', $year))->when($currentExpense !== null, fn (Builder $query) => $query->where('id', '!=', $currentExpense->getKey()))->sum('total_amount');
        if ((float) $spentMonth + $amount > (float) $allocation || (float) $spentYear + $amount > (float) $budget->total_amount) {
            throw ValidationException::withMessages(['unit_price' => 'Pengeluaran melebihi anggaran yang masih tersedia pada bulan atau tahun tersebut.']);
        }
    }

    private function ensureAllocationCap(float $amount, ?string $name, ?int $productId, string $date, ?FinanceExpense $currentExpense = null): void
    {
        if (blank($name) && $productId === null) {
            return;
        }
        if ($productId !== null) {
            $registeredProduct = Product::query()->find($productId);
            if ($registeredProduct === null) {
                throw ValidationException::withMessages(['product_id' => 'Produk harus terdaftar dan aktif sebelum pengeluaran dicatat.']);
            }
            $proposals = PublicProductProposal::query()
                ->where('status', 'accepted')
                ->whereRaw('LOWER(TRIM(product_name)) = LOWER(TRIM(?))', [$registeredProduct->name])
                ->get(['id', 'approved_budget']);
            if ($proposals->isNotEmpty()) {
                $approvedProductBudget = (float) $proposals->sum('approved_budget');
                if ($approvedProductBudget <= 0) {
                    throw ValidationException::withMessages(['product_id' => 'Tetapkan anggaran final produk ini di Rencana Keuangan sebelum mencatat pengeluaran.']);
                }
                $usedForProposal = FinanceExpense::query()
                    ->where(function (Builder $query) use ($registeredProduct): void {
                        $query->where('product_id', $registeredProduct->getKey())
                            ->orWhereRaw('LOWER(TRIM(product_name)) = LOWER(TRIM(?))', [$registeredProduct->name]);
                    })
                    ->when($currentExpense !== null, fn (Builder $query) => $query->where('id', '!=', $currentExpense->getKey()))
                    ->sum('total_amount');
                if ((float) $usedForProposal + $amount > $approvedProductBudget) {
                    throw ValidationException::withMessages(['items' => 'Total pengeluaran produk melebihi anggaran final yang ditetapkan di Rencana Keuangan.']);
                }
            }
        }
        $year = (int) substr($date, 0, 4);
        $month = (int) substr($date, 5, 2);
        $allocations = FinanceBudgetAllocation::query()->where('year', $year)
            ->where(function (Builder $query) use ($name, $productId): void {
                if ($productId !== null) {
                    $query->where('product_id', $productId);
                }
                if (filled($name)) {
                    $query->orWhere('name', $name)->orWhere('product_name', $name);
                }
            })
            ->where(fn (Builder $query) => $query->whereNull('month')->orWhere('month', $month));
        $limit = (float) $allocations->sum('amount');
        if ($limit <= 0) {
            return;
        }
        $usedQuery = FinanceExpense::query()->where('period', 'like', sprintf('%04d-%%', $year))
            ->where(function (Builder $query) use ($name, $productId): void {
                if ($productId !== null) {
                    $query->where('product_id', $productId);
                }
                if (filled($name)) {
                    $query->orWhere('product_name', $name)->orWhere('activity_name', $name)
                        ->orWhereHas('proposal', fn (Builder $proposal) => $proposal->where('product_name', $name));
                }
            })
            ->when($currentExpense !== null, fn (Builder $query) => $query->where('id', '!=', $currentExpense->getKey()));
        if ((float) $usedQuery->sum('total_amount') + $amount > $limit) {
            throw ValidationException::withMessages(['unit_price' => 'Pengeluaran akan melebihi anggaran khusus produk atau kegiatan tersebut.']);
        }
    }

    /** @param array<string, mixed> $details */
    private function recordActivity(PublicProductProposal $proposal, ?User $actor, string $event, array $details): void
    {
        $proposal->activities()->create([
            'actor_id' => $actor?->getKey(),
            'actor_name' => $actor?->name ?? 'Pengaju',
            'event' => $event,
            'details' => $details,
        ]);
    }
}
