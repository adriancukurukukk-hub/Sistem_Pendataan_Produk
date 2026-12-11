<?php

namespace App\Http\Controllers;

use App\Mail\PublicProductProposalReceived;
use App\Mail\PublicProductProposalStatusUpdated;
use App\Models\PublicProductProposal;
use App\Models\PublicProposalPeriod;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PublicProductProposalController extends Controller
{
    private const SUPPORTING_FILE_TYPES = 'pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,webp';

    public function create(): RedirectResponse
    {
        return redirect()->to(route('public.home').'#pengajuan');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:32', 'regex:/^[0-9+() .-]+$/'],
            'team_leader' => ['required', 'string', 'max:255'],
            'study_program' => ['required', 'string', 'max:255'],
            'semester' => ['required', 'integer', 'between:1,14'],
            'product_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:12000'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.requested_amount' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'items.*.description' => ['required', 'string', 'max:5000'],
            'attachment' => ['required', 'file', 'mimes:'.self::SUPPORTING_FILE_TYPES, 'max:20480'],
        ]);

        $storedFiles = [];
        try {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('public-product-proposals/documents', 'local');
            if ($attachmentPath === false) {
                throw new \RuntimeException('Dokumen proposal gagal disimpan.');
            }
            $storedFiles[] = $attachmentPath;
            $attachmentName = mb_substr($file->getClientOriginalName(), 0, 255);
            $items = $data['items'];
            unset($data['items']);

            $proposal = DB::transaction(function () use ($data, $items, $attachmentPath, $attachmentName): PublicProductProposal {
                $month = now()->format('Y-m');
                $period = PublicProposalPeriod::query()->firstOrCreate(['month' => $month]);
                $period = PublicProposalPeriod::query()->lockForUpdate()->findOrFail($period->getKey());
                $usedSlots = $period->proposals()->lockForUpdate()->pluck('slot')->all();
                $slot = collect([1, 2, 3])->first(fn (int $candidate): bool => ! in_array($candidate, $usedSlots, true));

                if ($slot === null) {
                    throw ValidationException::withMessages([
                        'period' => 'Periode pengajuan bulan ini telah mencapai batas tiga pengajuan.',
                    ]);
                }

                $proposal = PublicProductProposal::create([
                    ...$data,
                    'name' => $data['team_leader'],
                    'attachment_path' => $attachmentPath,
                    'attachment_name' => $attachmentName,
                    'public_proposal_period_id' => $period->getKey(),
                    'slot' => $slot,
                    'status' => 'pending',
                    'disbursement_status' => 'tidak bisa dicairkan',
                    'email_status' => 'not_sent',
                ]);
                $proposal->items()->createMany($items);
                $this->recordActivity($proposal, null, 'submitted', [
                    'month' => $month,
                    'slot' => $slot,
                    'items' => $items,
                ]);

                return $proposal->load(['period', 'items']);
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($storedFiles);
            throw $exception;
        }

        try {
            $adminEmail = (string) config('auth.admin.email');
            if ($adminEmail !== '') {
                Mail::to($adminEmail)->send(new PublicProductProposalReceived($proposal));
            }
        } catch (Throwable $exception) {
            Log::warning('Email notifikasi pengajuan produk publik gagal dikirim.', [
                'proposal_id' => $proposal->getKey(),
                'exception' => $exception::class,
            ]);
        }

        return redirect()->to(route('public.home').'#pengajuan')->with('success', 'Pengajuan berhasil dikirim. Tim AI Center akan menghubungi Anda setelah pemeriksaan.');
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(array_keys(PublicProductProposal::STATUSES))],
            'month' => ['nullable', 'date_format:Y-m'],
        ]);
        $query = PublicProductProposal::query()
            ->with('period')
            ->withSum('items as requested_total', 'requested_amount')
            ->when(filled($filters['status'] ?? null), fn (Builder $query) => $query->where('status', $filters['status']))
            ->when(filled($filters['month'] ?? null), function (Builder $query) use ($filters): void {
                $month = Carbon::createFromFormat('!Y-m', $filters['month']);
                $query->whereBetween('created_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()]);
            })
            ->when(filled($filters['search'] ?? null), function (Builder $query) use ($filters): void {
                $term = '%'.trim($filters['search']).'%';
                $query->where(fn (Builder $items) => $items->where('name', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('phone', 'like', $term)
                    ->orWhere('product_name', 'like', $term));
            });

        $proposals = (clone $query)->latest()->paginate(15)->withQueryString();
        $year = (int) ($request->query('year') ?: now()->year);
        $summary = [
            'total' => PublicProductProposal::query()->count(),
            'pending' => PublicProductProposal::query()->where('status', 'pending')->count(),
            'accepted' => PublicProductProposal::query()->where('status', 'accepted')->count(),
            'rejected' => PublicProductProposal::query()->where('status', 'rejected')->count(),
            'cashable' => PublicProductProposal::query()->where('disbursement_status', 'bisa dicairkan')->count(),
            'not_cashable' => PublicProductProposal::query()->where('disbursement_status', 'tidak bisa dicairkan')->count(),
            'period_total' => PublicProductProposal::query()->whereHas('period', fn (Builder $period) => $period->where('month', now()->format('Y-m')))->count(),
        ];
        $periods = PublicProposalPeriod::query()->withCount('proposals')->where('month', 'like', sprintf('%04d-%%', $year))->latest('month')->get();

        return view('admin.proposals.index', compact('proposals', 'summary', 'periods', 'year'));
    }

    public function show(PublicProductProposal $proposal): View
    {
        $proposal->load(['period', 'items', 'activities']);

        return view('admin.proposals.show', compact('proposal'));
    }

    public function update(Request $request, PublicProductProposal $proposal): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,accepted,rejected'],
            'review_notes' => ['nullable', 'string', 'max:10000'],
            'approved_budget' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'result_attachment' => ['nullable', 'file', 'mimes:'.self::SUPPORTING_FILE_TYPES, 'max:20480'],
        ]);
        $requestedAmount = (float) $proposal->items()->sum('requested_amount');
        $approvedItemTotal = (float) $proposal->items()->where('approved', true)->sum('approved_amount');
        $approvedAmount = (float) ($data['approved_budget'] ?? $approvedItemTotal);
        if ($data['status'] === 'accepted' && ($approvedAmount > $requestedAmount || abs($approvedAmount - $approvedItemTotal) > 0.009)) {
            throw ValidationException::withMessages(['approved_budget' => 'Total anggaran disetujui harus sama dengan jumlah item yang disetujui dan tidak melebihi kebutuhan yang diajukan.']);
        }
        if ($data['status'] === 'accepted') {
            $data['approved_budget'] = $approvedAmount;
        }

        $oldAttachment = $proposal->result_attachment_path;
        $newAttachment = null;
        if ($request->hasFile('result_attachment')) {
            $newAttachment = $request->file('result_attachment')->store('public-product-proposals/results', 'local');
            if ($newAttachment === false) {
                throw new \RuntimeException('Lampiran hasil pengajuan gagal disimpan.');
            }
            $data['result_attachment_path'] = $newAttachment;
            $data['result_attachment_name'] = mb_substr($request->file('result_attachment')->getClientOriginalName(), 0, 255);
        }
        unset($data['result_attachment']);

        try {
            DB::transaction(function () use ($proposal, $data, $request): void {
                $proposal = PublicProductProposal::query()->lockForUpdate()->findOrFail($proposal->getKey());
                abort_if((float) $proposal->disbursed_amount > 0, 422, 'Keputusan tidak dapat diubah setelah dana dicairkan.');
                $before = $proposal->only(['status', 'review_notes', 'approved_budget']);
                if (in_array($data['status'], ['pending', 'rejected'], true)) {
                    $data['approved_budget'] = null;
                    $data['approved_unit'] = false;
                    $data['approved_unit_by'] = null;
                    $data['approved_unit_at'] = null;
                    $data['approved_unit_note'] = null;
                    $data['approved_finance'] = false;
                    $data['approved_finance_by'] = null;
                    $data['approved_finance_at'] = null;
                    $data['approved_finance_note'] = null;
                    $data['approved_foundation'] = false;
                    $data['approved_foundation_by'] = null;
                    $data['approved_foundation_at'] = null;
                    $data['approved_foundation_note'] = null;
                    $data['disbursement_status'] = 'tidak bisa dicairkan';
                    $proposal->items()->update(['approved' => false, 'approved_amount' => null]);
                }
                $proposal->update([
                    ...$data,
                    'reviewed_by' => $request->user()->getKey(),
                    'reviewed_at' => now(),
                ]);
                $this->recordActivity($proposal, $request->user(), 'decision_updated', [
                    'before' => $before,
                    'after' => $proposal->only(['status', 'review_notes', 'approved_budget']),
                ]);
            });
        } catch (Throwable $exception) {
            if ($newAttachment !== null) {
                Storage::disk('local')->delete($newAttachment);
            }
            throw $exception;
        }

        if ($oldAttachment && $newAttachment !== null) {
            Storage::disk('local')->delete($oldAttachment);
        }

        return back()->with('success', 'Hasil pemeriksaan tersimpan. Gunakan tombol email untuk mengirimkan hasil kepada pengaju.');
    }

    public function updateItems(Request $request, PublicProductProposal $proposal): RedirectResponse
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.id' => ['nullable', 'integer'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.requested_amount' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'items.*.description' => ['required', 'string', 'max:5000'],
            'items.*.approved' => ['required', 'boolean'],
            'items.*.approved_amount' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
        ]);

        DB::transaction(function () use ($proposal, $validated, $request): void {
            $proposal = PublicProductProposal::query()->lockForUpdate()->findOrFail($proposal->getKey());
            abort_if($proposal->status === 'rejected' || $proposal->disbursed_amount !== null, 422, 'Item tidak dapat diubah setelah ditolak atau dicairkan.');
            $existingIds = $proposal->items()->pluck('id')->all();
            $receivedIds = [];
            foreach ($validated['items'] as $item) {
                $id = $item['id'] ?? null;
                if ($id !== null && ! in_array($id, $existingIds, true)) {
                    throw ValidationException::withMessages(['items' => 'Salah satu item tidak terhubung dengan pengajuan ini.']);
                }
                $approved = (bool) $item['approved'];
                $approvedAmount = $approved ? (float) ($item['approved_amount'] ?? $item['requested_amount']) : null;
                if ($approved && $approvedAmount > (float) $item['requested_amount']) {
                    throw ValidationException::withMessages(['items' => 'Anggaran item yang disetujui melebihi nominal pengajuan item.']);
                }
                $attributes = [
                    'name' => $item['name'],
                    'requested_amount' => $item['requested_amount'],
                    'description' => $item['description'],
                    'approved' => $approved,
                    'approved_amount' => $approvedAmount,
                ];
                if ($id === null) {
                    $created = $proposal->items()->create($attributes);
                    $receivedIds[] = $created->getKey();
                } else {
                    $proposal->items()->whereKey($id)->update($attributes);
                    $receivedIds[] = $id;
                }
            }
            $proposal->items()->whereNotIn('id', $receivedIds)->delete();
            $approvedTotal = (float) $proposal->items()->where('approved', true)->sum('approved_amount');
            $proposal->forceFill(['approved_budget' => $approvedTotal])->save();
            $this->recordActivity($proposal, $request->user(), 'items_reviewed', ['approved_budget' => $approvedTotal, 'items' => $validated['items']]);
        });

        return back()->with('success', 'Daftar kebutuhan dan nominal yang disetujui berhasil disimpan.');
    }

    public function updateApprovals(Request $request, PublicProductProposal $proposal): RedirectResponse
    {
        $data = $request->validate([
            'approved_unit' => ['required', 'boolean'],
            'approved_unit_note' => ['nullable', 'string', 'max:2000'],
            'approved_finance' => ['required', 'boolean'],
            'approved_finance_note' => ['nullable', 'string', 'max:2000'],
            'approved_foundation' => ['required', 'boolean'],
            'approved_foundation_note' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($proposal, $data, $request): void {
            $proposal = PublicProductProposal::query()->lockForUpdate()->findOrFail($proposal->getKey());
            if ($proposal->status !== 'accepted') {
                throw ValidationException::withMessages(['approvals' => 'Persetujuan tiga pihak hanya dapat diproses untuk pengajuan yang diterima.']);
            }
            if ((float) $proposal->disbursed_amount > 0 && (
                ! $data['approved_unit'] || ! $data['approved_finance'] || ! $data['approved_foundation']
            )) {
                throw ValidationException::withMessages(['approvals' => 'Persetujuan tidak dapat dicabut setelah pencairan tercatat.']);
            }

            $changes = [];
            foreach ([
                'approved_unit' => ['approved_unit_by', 'approved_unit_at'],
                'approved_finance' => ['approved_finance_by', 'approved_finance_at'],
                'approved_foundation' => ['approved_foundation_by', 'approved_foundation_at'],
            ] as $field => [$byField, $atField]) {
                $wasApproved = (bool) $proposal->{$field};
                $isApproved = (bool) $data[$field];
                $noteField = $field.'_note';
                if ($wasApproved !== $isApproved || $proposal->{$noteField} !== ($data[$noteField] ?? null)) {
                    $changes[$field] = ['from' => $wasApproved, 'to' => $isApproved, 'note' => $data[$noteField] ?? null];
                }
                $proposal->{$field} = $isApproved;
                $proposal->{$byField} = $isApproved ? $request->user()->name : null;
                $proposal->{$atField} = $isApproved ? ($wasApproved ? $proposal->{$atField} : now()) : null;
                $proposal->{$noteField} = $data[$noteField] ?? null;
            }

            if (! $proposal->hasAllApprovals()) {
                $proposal->disbursement_status = 'tidak bisa dicairkan';
            }
            $proposal->save();
            if ($changes !== []) {
                $this->recordActivity($proposal, $request->user(), 'approvals_updated', $changes);
            }
        });

        return back()->with('success', 'Persetujuan dan riwayat pemeriksaan berhasil diperbarui.');
    }

    public function updateDisbursementStatus(Request $request, PublicProductProposal $proposal): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:bisa dicairkan,tidak bisa dicairkan']]);
        DB::transaction(function () use ($proposal, $data, $request): void {
            $proposal = PublicProductProposal::query()->lockForUpdate()->findOrFail($proposal->getKey());
            if ($data['status'] === 'bisa dicairkan' && ($proposal->status !== 'accepted' || ! $proposal->hasAllApprovals())) {
                throw ValidationException::withMessages(['status' => 'Pengajuan harus diterima dan seluruh persetujuan harus lengkap sebelum dapat dicairkan.']);
            }
            if ($data['status'] === 'tidak bisa dicairkan' && (float) $proposal->disbursed_amount > 0) {
                throw ValidationException::withMessages(['status' => 'Status tidak dapat dicabut setelah pencairan tercatat.']);
            }
            $previous = $proposal->disbursement_status;
            $proposal->update(['disbursement_status' => $data['status']]);
            if ($previous !== $data['status']) {
                $this->recordActivity($proposal, $request->user(), 'disbursement_status_updated', ['from' => $previous, 'to' => $data['status']]);
            }
        });

        return back()->with('success', 'Status pencairan diperbarui.');
    }

    public function recordDisbursement(Request $request, PublicProductProposal $proposal): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'max:999999999999.99'],
            'disbursed_at' => ['required', 'date_format:Y-m-d'],
        ]);
        DB::transaction(function () use ($proposal, $data, $request): void {
            $proposal = PublicProductProposal::query()->lockForUpdate()->findOrFail($proposal->getKey());
            if ($proposal->status !== 'accepted' || $proposal->disbursement_status !== 'bisa dicairkan' || ! $proposal->hasAllApprovals()) {
                throw ValidationException::withMessages(['amount' => 'Pencairan belum dapat dicatat karena persetujuan belum lengkap.']);
            }
            $totalDisbursed = (float) $proposal->disbursed_amount + (float) $data['amount'];
            if ($totalDisbursed > (float) $proposal->approved_budget) {
                throw ValidationException::withMessages(['amount' => 'Total pencairan melebihi anggaran yang disetujui.']);
            }
            $before = (float) $proposal->disbursed_amount;
            $proposal->update(['disbursed_amount' => $totalDisbursed, 'disbursed_at' => $data['disbursed_at']]);
            $this->recordActivity($proposal, $request->user(), 'funds_disbursed', [
                'amount' => (float) $data['amount'],
                'total_disbursed' => $totalDisbursed,
                'from' => $before,
                'disbursed_at' => $data['disbursed_at'],
            ]);
        });

        return back()->with('success', 'Pencairan dana berhasil dicatat.');
    }

    public function sendResult(Request $request, PublicProductProposal $proposal): RedirectResponse
    {
        abort_if($proposal->status === 'pending', 422, 'Tetapkan hasil pengajuan sebelum mengirim email.');
        $proposal->update(['email_status' => 'sending', 'email_error' => null]);

        try {
            Mail::to($proposal->email)->send(new PublicProductProposalStatusUpdated($proposal->load('period', 'items')));
            $proposal->update(['email_status' => 'sent', 'email_sent_at' => now(), 'email_error' => null]);
            $this->recordActivity($proposal, $request->user(), 'result_email_sent', ['email' => $proposal->email]);

            return back()->with('success', 'Email hasil pengajuan berhasil dikirim.');
        } catch (Throwable $exception) {
            $proposal->update(['email_status' => 'failed', 'email_error' => mb_substr($exception->getMessage(), 0, 2000)]);
            Log::error('Email hasil pengajuan produk gagal dikirim.', ['proposal_id' => $proposal->getKey(), 'exception' => $exception::class]);

            return back()->withErrors(['email' => 'Email hasil gagal dikirim. Periksa konfigurasi mail dan coba lagi.']);
        }
    }

    public function destroy(PublicProductProposal $proposal): RedirectResponse
    {
        abort_if($proposal->expenses()->exists(), 422, 'Pengajuan ini memiliki catatan pengeluaran dan tidak dapat dihapus.');
        Storage::disk('local')->delete(array_filter([
            $proposal->image_path,
            $proposal->attachment_path,
            $proposal->result_attachment_path,
        ]));
        $proposal->delete();

        return redirect()->route('admin.proposals.index')->with('success', 'Pengajuan produk dihapus.');
    }

    public function file(PublicProductProposal $proposal, Request $request): StreamedResponse
    {
        abort_unless($request->user() instanceof User && $request->user()->isAdministrator(), 403);
        $kind = (string) $request->query('kind', 'proposal');
        $file = match ($kind) {
            'image' => [$proposal->image_path, basename((string) $proposal->image_path), true],
            'result' => [$proposal->result_attachment_path, $proposal->result_attachment_name, false],
            default => [$proposal->attachment_path, $proposal->attachment_name, false],
        };
        abort_if(blank($file[0]), 404);
        abort_unless(Storage::disk('local')->exists($file[0]), 404);
        $headers = ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff'];

        return $file[2]
            ? Storage::disk('local')->response($file[0], $file[1], $headers)
            : Storage::disk('local')->download($file[0], $file[1], $headers);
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
