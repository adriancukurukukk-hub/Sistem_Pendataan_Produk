<?php

namespace App\Http\Controllers;

use App\Models\FinanceAnnualBudget;
use App\Models\FinanceExpense;
use App\Models\FinanceMonthlyBudget;
use App\Models\PublicProductProposal;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class FinanceAdminController extends Controller
{
    private const MONTHS = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function proposalOptions(): JsonResponse
    {
        $proposals = PublicProductProposal::query()->where('status', 'accepted')->where('disbursement_status', 'bisa dicairkan')
            ->where('disbursed_amount', '>', 0)->orderBy('product_name')->get(['id', 'product_name', 'slot', 'public_proposal_period_id', 'disbursed_amount']);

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

        return response()->json(['data' => $query->latest('expense_date')->latest('id')->paginate(20)]);
    }

    public function storeExpense(Request $request): JsonResponse
    {
        $data = $this->validateExpense($request);
        $receiptPath = null;
        if ($request->hasFile('receipt')) {
            $receiptPath = $request->file('receipt')->store('finance-expenses/receipts', 'local');
            if ($receiptPath === false) {
                throw new \RuntimeException('Bukti transaksi gagal disimpan.');
            }
        }

        try {
            $expense = DB::transaction(function () use ($data, $receiptPath, $request): FinanceExpense {
                $proposal = PublicProductProposal::query()->lockForUpdate()->findOrFail($data['public_product_proposal_id']);
                $this->ensureFundsAvailable($proposal, (float) $data['quantity'] * (float) $data['unit_price'], $data['expense_date']);
                $expense = FinanceExpense::create([
                    ...$data,
                    'transaction_number' => 'TRX-'.now()->format('Y').'-'.Str::upper(Str::random(10)),
                    'total_amount' => number_format((float) $data['quantity'] * (float) $data['unit_price'], 2, '.', ''),
                    'period' => substr($data['expense_date'], 0, 7),
                    'receipt_path' => $receiptPath,
                    'receipt_name' => $request->file('receipt')?->getClientOriginalName(),
                    'created_by' => $request->user()->getKey(),
                ]);

                return $expense->load('proposal:id,product_name,slot,public_proposal_period_id');
            });
        } catch (Throwable $exception) {
            if ($receiptPath !== null) {
                Storage::disk('local')->delete($receiptPath);
            }
            throw $exception;
        }

        return response()->json(['data' => $expense], 201);
    }

    public function showExpense(FinanceExpense $expense): JsonResponse
    {
        return response()->json(['data' => $expense->load('proposal:id,product_name,slot,public_proposal_period_id')]);
    }

    public function updateExpense(Request $request, FinanceExpense $expense): JsonResponse
    {
        $data = $this->validateExpense($request, false);
        $oldReceipt = $expense->receipt_path;
        $newReceipt = null;
        if ($request->hasFile('receipt')) {
            $newReceipt = $request->file('receipt')->store('finance-expenses/receipts', 'local');
            if ($newReceipt === false) {
                throw new \RuntimeException('Bukti transaksi gagal disimpan.');
            }
        }

        try {
            $updated = DB::transaction(function () use ($data, $expense, $newReceipt, $request): FinanceExpense {
                $expense = FinanceExpense::query()->lockForUpdate()->findOrFail($expense->getKey());
                $proposal = PublicProductProposal::query()->lockForUpdate()->findOrFail($data['public_product_proposal_id']);
                $total = (float) $data['quantity'] * (float) $data['unit_price'];
                $this->ensureFundsAvailable($proposal, $total, $data['expense_date'], $expense);
                $expense->update([
                    ...$data,
                    'total_amount' => number_format($total, 2, '.', ''),
                    'period' => substr($data['expense_date'], 0, 7),
                    'receipt_path' => $newReceipt ?? $expense->receipt_path,
                    'receipt_name' => $newReceipt !== null ? $request->file('receipt')->getClientOriginalName() : $expense->receipt_name,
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
        if ($expense->receipt_path !== null) {
            Storage::disk('local')->delete($expense->receipt_path);
        }
        $expense->delete();

        return response()->json([], 204);
    }

    public function receipt(FinanceExpense $expense): StreamedResponse
    {
        abort_if(blank($expense->receipt_path), 404);
        abort_unless(Storage::disk('local')->exists($expense->receipt_path), 404);

        return Storage::disk('local')->download($expense->receipt_path, $expense->receipt_name, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** @return array<string, mixed> */
    private function validateExpense(Request $request, bool $requireReceipt = true): array
    {
        return $request->validate([
            'public_product_proposal_id' => ['required', 'integer', 'exists:public_product_proposals,id'],
            'item_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'unit_price' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'expense_date' => ['required', 'date_format:Y-m-d'],
            'receipt' => [$requireReceipt ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);
    }

    private function ensureFundsAvailable(PublicProductProposal $proposal, float $newAmount, string $expenseDate, ?FinanceExpense $currentExpense = null): void
    {
        if ($proposal->status !== 'accepted' || $proposal->disbursement_status !== 'bisa dicairkan' || (float) $proposal->disbursed_amount <= 0) {
            throw ValidationException::withMessages(['public_product_proposal_id' => 'Produk harus disetujui dan dananya sudah dicairkan sebelum pengeluaran dicatat.']);
        }

        $used = FinanceExpense::query()
            ->where('public_product_proposal_id', $proposal->getKey())
            ->when($currentExpense !== null, fn (Builder $query) => $query->where('id', '!=', $currentExpense->getKey()))
            ->sum('total_amount');
        if ((float) $used + $newAmount > (float) $proposal->disbursed_amount) {
            throw ValidationException::withMessages(['quantity' => 'Total pengeluaran melebihi dana yang sudah dicairkan untuk produk ini.']);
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
