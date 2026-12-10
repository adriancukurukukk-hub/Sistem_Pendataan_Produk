<?php

namespace App\Services;

use App\Models\FinancePeriod;
use App\Models\FinanceSubmission;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FinancePlanManager
{
    /** @return array{month: string, submissions: Collection<int, FinanceSubmission>} */
    public function period(string $month, User $viewer): array
    {
        $period = FinancePeriod::query()->where('month', $month)->first();
        $submissions = collect();

        if ($period !== null) {
            $query = $period->submissions()
                ->with(['items', 'user:id,name,email', 'activities']);

            if (! $viewer->isAdministrator()) {
                $query->where('user_id', $viewer->getKey());
            } else {
                $query->whereNotNull('user_id');
            }

            $submissions = $query->get();
        }

        return ['month' => $month, 'submissions' => $submissions];
    }

    /** @return Collection<int, FinancePeriod> */
    public function history(User $viewer): Collection
    {
        return FinancePeriod::query()
            ->whereHas('submissions', function ($query) use ($viewer): void {
                $query->whereNotNull('user_id');

                if (! $viewer->isAdministrator()) {
                    $query->where('user_id', $viewer->getKey());
                }
            })
            ->orderByDesc('month')
            ->get(['id', 'month']);
    }

    public function createSubmission(string $month, User $user): FinanceSubmission
    {
        return DB::transaction(function () use ($month, $user): FinanceSubmission {
            $period = FinancePeriod::query()->firstOrCreate(['month' => $month]);
            $period = FinancePeriod::query()->lockForUpdate()->findOrFail($period->getKey());
            $submissions = $period->submissions()
                ->where('user_id', $user->getKey())
                ->lockForUpdate()
                ->get(['id', 'slot']);

            if ($submissions->count() >= 3) {
                throw ValidationException::withMessages([
                    'submission' => 'Periode ini sudah memiliki tiga pengajuan.',
                ]);
            }

            $usedSlots = $submissions->pluck('slot')->all();
            $slot = collect([1, 2, 3])->first(fn (int $candidate): bool => ! in_array($candidate, $usedSlots, true));

            $submission = $period->submissions()->create([
                'user_id' => $user->getKey(),
                'slot' => $slot,
                'amount' => 0,
                'state' => 'draft',
                'disbursement_status' => 'tidak bisa dicairkan',
            ]);

            $this->recordActivity($submission, $user, 'created', ['month' => $month, 'slot' => $slot]);

            return $submission->load(['items', 'user:id,name,email', 'activities']);
        });
    }

    /** @param array<int, array{name: string, price: string|int|float, description: string}> $items */
    public function replaceItems(FinanceSubmission $submission, array $items, User $actor): FinanceSubmission
    {
        return DB::transaction(function () use ($submission, $items, $actor): FinanceSubmission {
            $submission = FinanceSubmission::query()->lockForUpdate()->findOrFail($submission->getKey());

            if (! in_array($submission->state, ['draft', 'returned'], true)) {
                throw ValidationException::withMessages([
                    'submission' => 'Pengajuan yang sudah dikirim hanya dapat diubah setelah dikembalikan untuk revisi.',
                ]);
            }

            $previousItems = $submission->items()->get(['name', 'price', 'description'])->toArray();
            $submission->items()->delete();
            $submission->items()->createMany($items);

            $totalCents = array_sum(array_map(
                static fn (array $item): int => (int) round((float) $item['price'] * 100),
                $items,
            ));
            $submission->forceFill([
                'amount' => number_format($totalCents / 100, 2, '.', ''),
                'approved_unit' => false,
                'approved_unit_by' => null,
                'approved_unit_at' => null,
                'approved_finance' => false,
                'approved_finance_by' => null,
                'approved_finance_at' => null,
                'approved_foundation' => false,
                'approved_foundation_by' => null,
                'approved_foundation_at' => null,
                'disbursement_status' => 'tidak bisa dicairkan',
            ])->save();

            $this->recordActivity($submission, $actor, 'items_updated', [
                'before' => $previousItems,
                'after' => $items,
                'amount' => $submission->amount,
            ]);

            return $submission->load(['items', 'user:id,name,email', 'activities']);
        });
    }

    public function submit(FinanceSubmission $submission, User $actor): FinanceSubmission
    {
        return DB::transaction(function () use ($submission, $actor): FinanceSubmission {
            $submission = FinanceSubmission::query()->lockForUpdate()->findOrFail($submission->getKey());

            if (! in_array($submission->state, ['draft', 'returned'], true)) {
                throw ValidationException::withMessages([
                    'submission' => 'Pengajuan ini sudah dikirim dan tidak dapat dikirim ulang.',
                ]);
            }

            $previousState = $submission->state;
            $submission->forceFill([
                'state' => 'submitted',
                'submitted_at' => now(),
                'returned_at' => null,
                'return_note' => null,
            ])->save();

            $this->recordActivity($submission, $actor, 'submitted', [
                'from' => $previousState,
                'amount' => $submission->amount,
            ]);

            return $submission->load(['items', 'user:id,name,email', 'activities']);
        });
    }

    /** @param array{approved_unit: bool, approved_finance: bool, approved_foundation: bool} $approvals */
    public function updateApprovals(FinanceSubmission $submission, array $approvals, User $actor): FinanceSubmission
    {
        return DB::transaction(function () use ($submission, $approvals, $actor): FinanceSubmission {
            $submission = FinanceSubmission::query()->lockForUpdate()->findOrFail($submission->getKey());

            if ($submission->state !== 'submitted') {
                throw ValidationException::withMessages(['approvals' => 'Persetujuan hanya dapat diberikan pada pengajuan yang sudah dikirim.']);
            }

            $approverFields = [
                'approved_unit' => ['approved_unit_by', 'approved_unit_at'],
                'approved_finance' => ['approved_finance_by', 'approved_finance_at'],
                'approved_foundation' => ['approved_foundation_by', 'approved_foundation_at'],
            ];
            $changes = [];

            foreach ($approverFields as $approvalField => [$nameField, $dateField]) {
                $approved = (bool) $approvals[$approvalField];
                $wasApproved = (bool) $submission->{$approvalField};

                if ($approved === $wasApproved) {
                    continue;
                }

                $submission->{$approvalField} = $approved;
                $submission->{$nameField} = $approved ? $actor->name : null;
                $submission->{$dateField} = $approved ? now() : null;
                $changes[$approvalField] = ['from' => $wasApproved, 'to' => $approved];
            }

            if (! $submission->hasAllApprovals()) {
                $submission->disbursement_status = 'tidak bisa dicairkan';
            }

            $submission->save();

            if ($changes !== []) {
                $this->recordActivity($submission, $actor, 'approvals_updated', $changes);
            }

            return $submission->load(['items', 'user:id,name,email', 'activities']);
        });
    }

    public function updateDisbursementStatus(FinanceSubmission $submission, string $status, User $actor): FinanceSubmission
    {
        return DB::transaction(function () use ($submission, $status, $actor): FinanceSubmission {
            $submission = FinanceSubmission::query()->lockForUpdate()->findOrFail($submission->getKey());

            if ($submission->state !== 'submitted' || ! $submission->hasAllApprovals()) {
                throw ValidationException::withMessages([
                    'status' => 'Status pencairan hanya dapat diubah setelah semua persetujuan diberikan.',
                ]);
            }

            $previousStatus = $submission->disbursement_status;
            $submission->update(['disbursement_status' => $status]);

            if ($previousStatus !== $status) {
                $this->recordActivity($submission, $actor, 'disbursement_updated', [
                    'from' => $previousStatus,
                    'to' => $status,
                ]);
            }

            return $submission->load(['items', 'user:id,name,email', 'activities']);
        });
    }

    public function returnForRevision(FinanceSubmission $submission, string $note, User $actor): FinanceSubmission
    {
        return DB::transaction(function () use ($submission, $note, $actor): FinanceSubmission {
            $submission = FinanceSubmission::query()->lockForUpdate()->findOrFail($submission->getKey());

            if ($submission->state !== 'submitted') {
                throw ValidationException::withMessages(['submission' => 'Hanya pengajuan yang sudah dikirim yang dapat dikembalikan.']);
            }

            $resetApprovals = [
                'approved_unit' => $submission->approved_unit,
                'approved_finance' => $submission->approved_finance,
                'approved_foundation' => $submission->approved_foundation,
                'disbursement_status' => $submission->disbursement_status,
            ];
            $submission->forceFill([
                'state' => 'returned',
                'returned_at' => now(),
                'return_note' => $note,
                'approved_unit' => false,
                'approved_unit_by' => null,
                'approved_unit_at' => null,
                'approved_finance' => false,
                'approved_finance_by' => null,
                'approved_finance_at' => null,
                'approved_foundation' => false,
                'approved_foundation_by' => null,
                'approved_foundation_at' => null,
                'disbursement_status' => 'tidak bisa dicairkan',
            ])->save();

            $this->recordActivity($submission, $actor, 'returned_for_revision', [
                'note' => $note,
                'reset' => $resetApprovals,
            ]);

            return $submission->load(['items', 'user:id,name,email', 'activities']);
        });
    }

    /** @return array{year: int, months: Collection<int, object>, total: string} */
    public function annualReport(int $year): array
    {
        $months = FinanceSubmission::query()
            ->join('finance_periods', 'finance_periods.id', '=', 'finance_submissions.finance_period_id')
            ->where('finance_periods.month', 'like', sprintf('%04d-%%', $year))
            ->whereNotNull('finance_submissions.user_id')
            ->where('finance_submissions.state', '!=', 'draft')
            ->selectRaw('finance_periods.month as month, COUNT(finance_submissions.id) as submissions_count, SUM(finance_submissions.amount) as total_amount')
            ->groupBy('finance_periods.month')
            ->orderBy('finance_periods.month')
            ->get();

        return [
            'year' => $year,
            'months' => $months,
            'total' => number_format((float) $months->sum('total_amount'), 2, '.', ''),
        ];
    }

    /** @param array<string, mixed> $details */
    private function recordActivity(FinanceSubmission $submission, User $actor, string $event, array $details): void
    {
        $submission->activities()->create([
            'actor_id' => $actor->getKey(),
            'actor_name' => $actor->name,
            'event' => $event,
            'details' => $details,
        ]);
    }
}
