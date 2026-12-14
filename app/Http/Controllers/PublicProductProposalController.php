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
                DB::table('public_proposal_periods')->insertOrIgnore(['month' => $month, 'quota' => 3, 'is_open' => true, 'created_at' => now(), 'updated_at' => now()]);
                $period = PublicProposalPeriod::query()->where('month', $month)->lockForUpdate()->firstOrFail();
                if (! $period->is_open) {
                    throw ValidationException::withMessages(['period' => 'Periode pengajuan bulan ini sedang ditutup.']);
                }
                $usedSlots = $period->proposals()->lockForUpdate()->pluck('slot')->all();
                $slot = $period->quota > 0
                    ? collect(range(1, $period->quota))->first(fn (int $candidate): bool => ! in_array($candidate, $usedSlots, true))
                    : null;

                if ($slot === null) {
                    throw ValidationException::withMessages([
                        'period' => 'Kuota pengajuan periode ini telah penuh.',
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
                $proposal->forceFill(['number' => sprintf('PRP-%s-%06d', now()->format('Y'), $proposal->getKey())])->save();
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

    public function management(Request $request, string $section): View
    {
        abort_unless(in_array($section, ['dashboard', 'all', 'review', 'accepted', 'rejected', 'budgets', 'periods', 'archive'], true), 404);
        $filterRules = [
            'year' => ['nullable', 'integer', 'between:2000,2100'],
        ];
        if ($section === 'all') {
            $filterRules += [
                'search' => ['nullable', 'string', 'max:255'],
                'status' => ['nullable', 'in:'.implode(',', array_keys(PublicProductProposal::STATUSES))],
                'date' => ['nullable', 'date_format:Y-m-d'],
                'sort' => ['nullable', 'in:latest,oldest,product_asc,product_desc,budget_desc,budget_asc'],
            ];
        }
        $filters = $request->validate($filterRules);

        $baseQuery = PublicProductProposal::query()
            ->with('period')
            ->withSum('items as requested_total', 'requested_amount')
            ->withSum('items as approved_items_total', 'approved_amount')
            ->when($section === 'archive', fn (Builder $query) => $query->whereNotNull('archived_at'), fn (Builder $query) => $query->whereNull('archived_at'))
            ->when($section === 'review', fn (Builder $query) => $query->whereIn('status', ['pending', 'under_review', 'revision_requested']))
            ->when($section === 'accepted', fn (Builder $query) => $query->where('status', 'accepted'))
            ->when($section === 'rejected', fn (Builder $query) => $query->where('status', 'rejected'))
            ->when($section === 'budgets', fn (Builder $query) => $query->whereHas('period', fn (Builder $period) => $period->where('month', 'like', sprintf('%04d-%%', $filters['year'] ?? now()->year))));

        $totalProposals = (clone $baseQuery)->count();
        if ($section === 'all') {
            $baseQuery
                ->when(filled($filters['search'] ?? null), function (Builder $query) use ($filters): void {
                    $searchTerm = '%'.$filters['search'].'%';
                    $query->where(function (Builder $searchQuery) use ($searchTerm): void {
                        $searchQuery
                            ->where('number', 'like', $searchTerm)
                            ->orWhere('product_name', 'like', $searchTerm)
                            ->orWhere('team_leader', 'like', $searchTerm)
                            ->orWhere('name', 'like', $searchTerm)
                            ->orWhere('email', 'like', $searchTerm);
                    });
                })
                ->when(filled($filters['status'] ?? null), fn (Builder $query) => $query->where('status', $filters['status']))
                ->when(filled($filters['date'] ?? null), fn (Builder $query) => $query->whereDate('created_at', $filters['date']));
        }

        $sort = $section === 'all' ? ($filters['sort'] ?? 'latest') : 'latest';
        $proposals = (clone $baseQuery)
            ->when($sort === 'oldest', fn (Builder $query) => $query->orderBy('created_at')->orderBy('id'))
            ->when($sort === 'product_asc', fn (Builder $query) => $query->orderBy('product_name')->orderByDesc('id'))
            ->when($sort === 'product_desc', fn (Builder $query) => $query->orderByDesc('product_name')->orderByDesc('id'))
            ->when($sort === 'budget_desc', fn (Builder $query) => $query->orderByDesc('requested_total')->orderByDesc('id'))
            ->when($sort === 'budget_asc', fn (Builder $query) => $query->orderBy('requested_total')->orderByDesc('id'))
            ->when($sort === 'latest', fn (Builder $query) => $query->orderByDesc('created_at')->orderByDesc('id'))
            ->paginate(15)
            ->appends($filters);
        $year = (int) ($filters['year'] ?? now()->year);
        $currentPeriod = PublicProposalPeriod::query()->withCount('proposals')->where('month', now()->format('Y-m'))->first();
        $selectedPeriod = PublicProposalPeriod::query()->withCount('proposals')->where('month', now()->format('Y-m'))->first();
        $totalsQuery = PublicProductProposal::query()->whereHas('period', fn (Builder $period) => $period->where('month', 'like', sprintf('%04d-%%', $year)));
        $summary = [
            'total' => PublicProductProposal::query()->count(),
            'pending' => PublicProductProposal::query()->where('status', 'pending')->whereNull('archived_at')->count(),
            'under_review' => PublicProductProposal::query()->where('status', 'under_review')->whereNull('archived_at')->count(),
            'revision_requested' => PublicProductProposal::query()->where('status', 'revision_requested')->whereNull('archived_at')->count(),
            'accepted' => PublicProductProposal::query()->where('status', 'accepted')->whereNull('archived_at')->count(),
            'rejected' => PublicProductProposal::query()->where('status', 'rejected')->whereNull('archived_at')->count(),
            'new' => PublicProductProposal::query()->whereNull('archived_at')->where('status', 'pending')->whereDate('created_at', '>=', now()->startOfMonth())->count(),
            'requested_budget' => (float) (clone $totalsQuery)->withSum('items as amount', 'requested_amount')->get()->sum('amount'),
            'approved_budget' => (float) (clone $totalsQuery)->where('status', 'accepted')->sum('approved_budget'),
        ];
        $periods = PublicProposalPeriod::query()->withCount('proposals')->where('month', 'like', sprintf('%04d-%%', $year))->orderByDesc('month')->paginate(15, ['*'], 'period_page')->appends($filters);
        $monthly = collect(range(1, 12))->map(function (int $month) use ($year): array {
            $period = sprintf('%04d-%02d', $year, $month);
            $counts = PublicProductProposal::query()->whereHas('period', fn (Builder $q) => $q->where('month', $period))->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

            return ['month' => $period, 'name' => Carbon::createFromDate($year, $month, 1)->locale('id')->monthName, 'total' => (int) $counts->sum(), 'statuses' => $counts];
        });

        return view('admin.proposals.management', compact('section', 'proposals', 'summary', 'periods', 'currentPeriod', 'selectedPeriod', 'monthly', 'year', 'filters', 'totalProposals'));
    }

    public function startReview(Request $request, PublicProductProposal $proposal): RedirectResponse
    {
        DB::transaction(function () use ($request, $proposal): void {
            $locked = PublicProductProposal::query()->lockForUpdate()->findOrFail($proposal->getKey());
            abort_unless($locked->archived_at === null && in_array($locked->status, ['pending', 'revision_requested'], true), 422, 'Pengajuan ini tidak tersedia untuk memulai pemeriksaan.');
            $before = $locked->status;
            $locked->update(['status' => 'under_review', 'reviewed_by' => $request->user()->getKey(), 'reviewed_at' => now()]);
            $this->recordActivity($locked, $request->user(), 'review_started', ['from' => $before, 'to' => 'under_review']);
        });

        return back()->with('success', 'Pemeriksaan dimulai dan tercatat pada riwayat.');
    }

    public function savePeriod(Request $request): RedirectResponse
    {
        $data = $request->validate(['month' => ['required', 'date_format:Y-m'], 'quota' => ['required', 'integer', 'min:0', 'max:10000'], 'is_open' => ['required', 'boolean']]);
        DB::transaction(function () use ($data): void {
            DB::table('public_proposal_periods')->insertOrIgnore(['month' => $data['month'], 'quota' => 3, 'is_open' => true, 'created_at' => now(), 'updated_at' => now()]);
            $period = PublicProposalPeriod::query()->where('month', $data['month'])->lockForUpdate()->firstOrFail();
            if ((int) $data['quota'] < $period->proposals()->count()) {
                throw ValidationException::withMessages(['quota' => 'Kuota tidak boleh lebih kecil dari jumlah pengajuan yang sudah masuk.']);
            }
            $period->update(['quota' => $data['quota'], 'is_open' => (bool) $data['is_open']]);
        });

        return back()->with('success', 'Periode dan kuota pengajuan berhasil disimpan.');
    }

    public function archive(Request $request, PublicProductProposal $proposal): RedirectResponse
    {
        $data = $request->validate(['archive_note' => ['nullable', 'string', 'max:500']]);
        DB::transaction(function () use ($request, $proposal, $data): void {
            $locked = PublicProductProposal::query()->lockForUpdate()->findOrFail($proposal->getKey());
            abort_if(! in_array($locked->status, ['accepted', 'rejected'], true), 422, 'Hanya pengajuan yang sudah diputuskan yang dapat diarsipkan.');
            $locked->update(['archived_at' => now(), 'archive_note' => $data['archive_note'] ?? null]);
            $this->recordActivity($locked, $request->user(), 'archived', ['note' => $data['archive_note'] ?? null]);
        });

        return back()->with('success', 'Pengajuan dipindahkan ke arsip tanpa menghapus riwayat.');
    }

    public function index(Request $request): View
    {
        return $this->management($request, 'all');
    }

    public function show(PublicProductProposal $proposal): View
    {
        $proposal->load(['period', 'items', 'approvedItems', 'activities']);

        return view('admin.proposals.show', compact('proposal'));
    }

    public function updateDetails(Request $request, PublicProductProposal $proposal): RedirectResponse
    {
        $data = $request->validate([
            'team_leader' => ['required', 'string', 'max:255'],
            'team_members' => ['nullable', 'string', 'max:5000'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:32', 'regex:/^[0-9+() .-]+$/'],
            'study_program' => ['required', 'string', 'max:255'],
            'semester' => ['required', 'integer', 'between:1,14'],
            'product_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:12000'],
            'link' => ['nullable', 'url', 'max:2048'],
        ]);

        DB::transaction(function () use ($proposal, $data, $request): void {
            $locked = PublicProductProposal::query()->lockForUpdate()->findOrFail($proposal->getKey());
            abort_if($locked->archived_at !== null, 422, 'Data pengajuan yang sudah diarsipkan tidak dapat diubah.');
            $before = $locked->only(array_keys($data));
            $locked->update([...$data, 'name' => $data['team_leader']]);
            $after = $locked->only(array_keys($data));
            $changes = collect($data)->keys()->filter(fn (string $key): bool => $before[$key] !== $after[$key])->all();
            if ($changes !== []) {
                $this->recordActivity($locked, $request->user(), 'proposal_details_updated', [
                    'before' => collect($before)->only($changes)->all(),
                    'after' => collect($after)->only($changes)->all(),
                ]);
            }
        });

        return back()->with('success', 'Data pengajuan berhasil diperbarui dan perubahannya tercatat di riwayat.');
    }

    public function update(Request $request, PublicProductProposal $proposal): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:under_review,revision_requested,accepted,rejected'],
            'review_notes' => ['nullable', 'string', 'max:10000', 'required_if:status,revision_requested,rejected'],
            'approved_budget' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'result_attachment' => ['nullable', 'file', 'mimes:'.self::SUPPORTING_FILE_TYPES, 'max:20480'],
        ]);
        $requestedAmount = (float) $proposal->items()->sum('requested_amount');
        $approvedItemTotal = (float) $proposal->approvedItems()->sum('total_amount');
        $approvedAmount = (float) ($data['approved_budget'] ?? $approvedItemTotal);
        if (in_array($data['status'], ['rejected', 'revision_requested'], true) && blank($data['review_notes'] ?? null)) {
            throw ValidationException::withMessages(['review_notes' => $data['status'] === 'rejected' ? 'Alasan penolakan wajib diisi.' : 'Catatan revisi wajib diisi.']);
        }
        if ($data['status'] === 'accepted' && ($proposal->approvedItems()->count() === 0 || $approvedAmount <= 0 || abs($approvedAmount - $approvedItemTotal) > 0.009 || $approvedAmount > $requestedAmount)) {
            throw ValidationException::withMessages(['approved_budget' => 'Setujui item anggaran terlebih dahulu. Total harus lebih dari Rp0, sesuai rincian final, dan tidak melebihi nilai yang diajukan.']);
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
                abort_if($proposal->archived_at !== null || in_array($proposal->status, ['accepted', 'rejected'], true), 422, 'Keputusan akhir tidak dapat diubah setelah ditetapkan.');
                if (in_array($data['status'], ['revision_requested', 'accepted', 'rejected'], true) && $proposal->status !== 'under_review') {
                    throw ValidationException::withMessages(['status' => 'Mulai pemeriksaan sebelum meminta revisi atau menetapkan keputusan akhir.']);
                }
                $before = $proposal->only(['status', 'review_notes', 'approved_budget']);
                if (in_array($data['status'], ['rejected', 'revision_requested'], true)) {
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
            'items.*.requested_item_id' => ['nullable', 'integer'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100000'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'items.*.description' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($proposal, $validated, $request): void {
            $proposal = PublicProductProposal::query()->lockForUpdate()->findOrFail($proposal->getKey());
            abort_if(in_array($proposal->status, ['rejected', 'accepted'], true), 422, 'Anggaran final tidak dapat diubah setelah ada keputusan akhir.');
            $requestedItems = $proposal->items()->get()->keyBy('id');
            $before = $proposal->approvedItems()->get()->toArray();
            $proposal->approvedItems()->delete();
            $approvedTotal = 0.0;
            $approvedByRequest = [];
            foreach ($validated['items'] as $item) {
                $requestItemId = $item['requested_item_id'] ?? null;
                if ($requestItemId !== null && ! $requestedItems->has($requestItemId)) {
                    throw ValidationException::withMessages(['items' => 'Salah satu item tidak terhubung dengan pengajuan ini.']);
                }
                $unitPrice = (float) $item['unit_price'];
                $total = (int) $item['quantity'] * $unitPrice;
                if ($requestItemId !== null && $total > (float) $requestedItems->get($requestItemId)->requested_amount) {
                    throw ValidationException::withMessages(['items' => 'Jumlah item yang disetujui tidak boleh melebihi nominal item yang diajukan.']);
                }
                if ($requestItemId !== null) {
                    $approvedByRequest[$requestItemId] = ($approvedByRequest[$requestItemId] ?? 0) + $total;
                    if ($approvedByRequest[$requestItemId] > (float) $requestedItems->get($requestItemId)->requested_amount) {
                        throw ValidationException::withMessages(['items' => 'Jumlah kumulatif yang disetujui untuk item ini melebihi anggaran awalnya.']);
                    }
                }
                $proposal->approvedItems()->create([...$item, 'public_product_proposal_item_id' => $requestItemId, 'total_amount' => number_format($total, 2, '.', '')]);
                $approvedTotal += $total;
            }
            $proposal->forceFill(['approved_budget' => $approvedTotal])->save();
            $this->recordActivity($proposal, $request->user(), 'budget_updated', ['before' => $before, 'after' => $validated['items'], 'approved_budget' => $approvedTotal]);
        });

        return back()->with('success', 'Anggaran final tersimpan. Anggaran yang diajukan tetap terjaga sebagai data awal.');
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
