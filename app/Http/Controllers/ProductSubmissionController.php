<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveProductSubmissionRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSubmission;
use App\Models\User;
use App\Notifications\ProductSubmissionNotification;
use App\Services\ProductSubmissionReportExporter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class ProductSubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $viewer = $request->user();
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(ProductSubmission::STATUSES)],
            'category' => ['nullable', 'string', 'max:255'],
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'product_form' => ['nullable', Rule::in(Product::PRODUCT_FORMS)],
            'development_status' => ['nullable', Rule::in(Product::DEVELOPMENT_STATUSES)],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'sort' => ['nullable', Rule::in(['created_at', 'name', 'status', 'number'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $query = ProductSubmission::query()
            ->visibleTo($viewer)
            ->with(['user:id,name', 'product:id,name'])
            ->when(filled($filters['search'] ?? null), function (Builder $query) use ($filters, $viewer): void {
                $term = trim($filters['search']);
                $query->where(function (Builder $query) use ($term, $viewer): void {
                    $query->where('name', 'like', "%{$term}%");
                    if ($viewer->isAdministrator()) {
                        $query->orWhere('number', 'like', "%{$term}%")
                            ->orWhereHas('user', fn (Builder $users): Builder => $users
                                ->where('name', 'like', "%{$term}%")
                                ->orWhere('email', 'like', "%{$term}%"));
                    }
                });
            })
            ->when(isset($filters['status']), fn (Builder $query): Builder => $query->where('status', $filters['status']))
            ->when($viewer->isAdministrator() && filled($filters['category'] ?? null), fn (Builder $query): Builder => $query->where('technology_category', $filters['category']))
            ->when($viewer->isAdministrator() && filled($filters['user_id'] ?? null), fn (Builder $query): Builder => $query->where('user_id', $filters['user_id']))
            ->when($viewer->isAdministrator() && filled($filters['product_form'] ?? null), fn (Builder $query): Builder => $query->where('product_form', $filters['product_form']))
            ->when($viewer->isAdministrator() && filled($filters['development_status'] ?? null), fn (Builder $query): Builder => $query->where('development_status', $filters['development_status']))
            ->when($viewer->isAdministrator() && filled($filters['from'] ?? null), fn (Builder $query): Builder => $query->whereDate('created_at', '>=', $filters['from']))
            ->when($viewer->isAdministrator() && filled($filters['to'] ?? null), fn (Builder $query): Builder => $query->whereDate('created_at', '<=', $filters['to']));

        $submissions = $query
            ->orderBy($filters['sort'] ?? 'created_at', $filters['direction'] ?? 'desc')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();
        $statistics = $viewer->isAdministrator()
            ? ProductSubmission::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status')
            : collect();
        $totalSubmissions = $viewer->isAdministrator() ? ProductSubmission::query()->count() : $submissions->total();
        $notifications = $viewer->unreadNotifications()
            ->where('type', ProductSubmissionNotification::class)
            ->latest()
            ->limit(5)
            ->get();
        $notifications->each->markAsRead();

        return view('product-submissions.index', [
            'submissions' => $submissions,
            'statistics' => $statistics,
            'totalSubmissions' => $totalSubmissions,
            'notifications' => $notifications,
            'categories' => Category::query()->orderBy('name')->get(),
            'users' => $viewer->isAdministrator() ? User::query()->orderBy('name')->get(['id', 'name']) : collect(),
        ]);
    }

    public function export(Request $request, string $format, ProductSubmissionReportExporter $exporter): Response
    {
        abort_unless($request->user()->isAdministrator(), 403);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(ProductSubmission::STATUSES)],
            'category' => ['nullable', 'string', 'max:255'],
            'user_id' => ['nullable', 'integer', Rule::exists('users', 'id')],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'sort' => ['nullable', Rule::in(['created_at', 'name', 'status', 'number'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
        ]);

        $submissions = ProductSubmission::query()
            ->with('user:id,name,email')
            ->when(filled($filters['search'] ?? null), function (Builder $query) use ($filters): void {
                $term = '%'.trim($filters['search']).'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('number', 'like', $term)
                        ->orWhereHas('user', fn (Builder $users): Builder => $users
                            ->where('name', 'like', $term)
                            ->orWhere('email', 'like', $term));
                });
            })
            ->when(isset($filters['status']), fn (Builder $query): Builder => $query->where('status', $filters['status']))
            ->when(filled($filters['category'] ?? null), fn (Builder $query): Builder => $query->where('technology_category', $filters['category']))
            ->when(filled($filters['user_id'] ?? null), fn (Builder $query): Builder => $query->where('user_id', $filters['user_id']))
            ->when(filled($filters['from'] ?? null), fn (Builder $query): Builder => $query->whereDate('created_at', '>=', $filters['from']))
            ->when(filled($filters['to'] ?? null), fn (Builder $query): Builder => $query->whereDate('created_at', '<=', $filters['to']))
            ->orderBy($filters['sort'] ?? 'created_at', $filters['direction'] ?? 'desc')
            ->orderByDesc('id')
            ->get();

        if ($format === 'xlsx') {
            $path = $exporter->excel($submissions);

            return response()->download($path, 'laporan-pengajuan-produk.xlsx', [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])->deleteFileAfterSend(true);
        }

        if ($format === 'print') {
            return response()->view('admin.product-submissions.print', compact('submissions'));
        }

        abort_unless($format === 'pdf', 404);
        $lines = [
            'LAPORAN PENGAJUAN PRODUK UCIC AI CENTER',
            'Tanggal cetak: '.now()->format('d/m/Y H:i'),
            'Jumlah data: '.$submissions->count(),
            str_repeat('-', 86),
        ];

        foreach ($submissions as $submission) {
            $lines[] = sprintf(
                '%s | %s | %s | %s | %s',
                $submission->number,
                $submission->name,
                $submission->user?->name ?? '-',
                $submission->technology_category,
                $submission->status,
            );
            $lines[] = 'Tanggal: '.$submission->created_at?->format('d/m/Y H:i').' | Catatan: '.($submission->admin_note ?: '-');
            $lines[] = '';
        }

        return response($exporter->pdf($lines), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="laporan-pengajuan-produk.pdf"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function create(Request $request): View
    {
        abort_if($request->user()->isAdministrator(), 403);

        return view('product-submissions.form', [
            'submission' => new ProductSubmission,
            'categories' => Category::query()->orderBy('name')->get(),
            'editing' => false,
        ]);
    }

    public function store(SaveProductSubmissionRequest $request): RedirectResponse
    {
        abort_if($request->user()->isAdministrator(), 403);
        $data = $request->validated();
        $files = [];

        try {
            $this->storeUploads($data, $files);
            $submission = DB::transaction(function () use ($data, $request): ProductSubmission {
                $submission = $request->user()->productSubmissions()->create([
                    ...$this->submissionFields($data),
                    'status' => 'waiting_review',
                ]);
                $submission->forceFill(['number' => sprintf('PRD-%s-%06d', now()->format('Y'), $submission->getKey())])->save();
                $this->recordActivity($submission, $request->user(), 'created', 'Pengajuan produk dibuat.');
                $this->recordActivity($submission, $request->user(), 'submitted', 'Pengajuan dikirim untuk pemeriksaan.');

                return $submission;
            });
        } catch (Throwable $exception) {
            $this->deleteStoredFiles($files);
            throw $exception;
        }

        User::query()->where('role', 'admin')->get()->each(
            fn (User $administrator) => $administrator->notify(new ProductSubmissionNotification($submission, 'Pengajuan produk baru menunggu pemeriksaan.')),
        );
        $request->user()->notify(new ProductSubmissionNotification($submission, 'Pengajuan produk berhasil dikirim.'));

        return redirect()->route('pages.product-submissions.show', $submission)->with('success', 'Pengajuan produk berhasil dikirim.');
    }

    public function show(Request $request, ProductSubmission $submission): View
    {
        abort_unless($request->user()->isAdministrator() || $submission->user_id === $request->user()->getKey(), 403);
        $submission->load(['user:id,name,email', 'reviewer:id,name', 'tester:id,name', 'activities', 'product:id,name']);

        return view('product-submissions.show', compact('submission'));
    }

    public function edit(Request $request, ProductSubmission $submission): View
    {
        abort_if($request->user()->isAdministrator(), 403);
        abort_unless($submission->user_id === $request->user()->getKey(), 403);
        abort_unless($submission->status === 'needs_changes', 403);

        return view('product-submissions.form', [
            'submission' => $submission,
            'categories' => Category::query()->orderBy('name')->get(),
            'editing' => true,
        ]);
    }

    public function update(SaveProductSubmissionRequest $request, ProductSubmission $submission): RedirectResponse
    {
        abort_if($request->user()->isAdministrator(), 403);
        abort_unless($submission->user_id === $request->user()->getKey(), 403);
        abort_unless($submission->status === 'needs_changes', 403);

        $data = $request->validated();
        $oldFiles = [];
        $newFiles = [];

        try {
            $this->storeUploads($data, $newFiles);
            DB::transaction(function () use ($submission, $data, $request, &$oldFiles): void {
                $locked = ProductSubmission::query()->lockForUpdate()->findOrFail($submission->getKey());
                abort_unless($locked->user_id === $request->user()->getKey() && $locked->status === 'needs_changes', 403);
                $previousStatus = $locked->status;
                $oldFiles = $this->replaceSubmissionFiles($locked, $data);
                $locked->fill($this->submissionFields($data));
                $locked->status = 'waiting_review';
                $locked->admin_note = null;
                $locked->reviewed_by = null;
                $locked->reviewed_at = null;
                $locked->save();
                $this->recordActivity($locked, $request->user(), 'resubmitted', "Pengajuan diperbaiki dan dikirim ulang dari status {$previousStatus}.");
            });
        } catch (Throwable $exception) {
            $this->deleteStoredFiles($newFiles);
            throw $exception;
        }

        $this->deleteStoredFiles($oldFiles);
        User::query()->where('role', 'admin')->get()->each(
            fn (User $administrator) => $administrator->notify(new ProductSubmissionNotification($submission->refresh(), 'User mengirim ulang pengajuan setelah perbaikan.')),
        );

        return redirect()->route('pages.product-submissions.show', $submission)->with('success', 'Perbaikan berhasil dikirim ulang.');
    }

    public function review(Request $request, ProductSubmission $submission): RedirectResponse
    {
        abort_unless($request->user()->isAdministrator(), 403);
        $validated = $request->validate([
            'status' => ['required', Rule::in(['under_review', 'testing', 'needs_changes', 'approved', 'rejected'])],
            'admin_note' => ['nullable', 'string', 'max:10000'],
            'completeness_evaluation' => ['nullable', 'string', 'max:10000'],
            'usefulness_evaluation' => ['nullable', 'string', 'max:10000'],
            'feasibility_evaluation' => ['nullable', 'string', 'max:10000'],
            'testing_result' => ['nullable', 'string', 'max:10000'],
            'testing_notes' => ['nullable', 'string', 'max:10000'],
            'problems' => ['nullable', 'string', 'max:10000'],
            'recommendations' => ['nullable', 'string', 'max:10000'],
        ]);
        if (in_array($validated['status'], ['needs_changes', 'rejected'], true) && blank($validated['admin_note'])) {
            return back()->withErrors(['admin_note' => 'Catatan wajib diisi untuk perbaikan atau penolakan.'])->withInput();
        }

        DB::transaction(function () use ($submission, $validated, $request): void {
            $locked = ProductSubmission::query()->lockForUpdate()->findOrFail($submission->getKey());
            $allowedTransitions = [
                'waiting_review' => ['under_review', 'testing', 'needs_changes', 'approved', 'rejected'],
                'under_review' => ['under_review', 'testing', 'needs_changes', 'approved', 'rejected'],
                'testing' => ['under_review', 'testing', 'needs_changes', 'approved', 'rejected'],
                'needs_changes' => ['needs_changes'],
                'approved' => ['approved'],
                'rejected' => ['rejected'],
            ];
            abort_unless(in_array($validated['status'], $allowedTransitions[$locked->status] ?? [], true), 422);
            $oldStatus = $locked->status;
            $locked->fill($validated);
            $locked->reviewed_by = $request->user()->getKey();
            $locked->reviewed_at = now();
            if ($validated['status'] === 'testing') {
                $locked->tested_by = $request->user()->getKey();
                $locked->tested_at = now();
            }
            $locked->save();
            $this->recordActivity(
                $locked,
                $request->user(),
                $validated['status'],
                filled($validated['admin_note'] ?? null)
                    ? $validated['admin_note']
                    : "Status berubah dari {$oldStatus} menjadi {$validated['status']}.",
                ['status_before' => $oldStatus, 'status_after' => $validated['status']],
            );
        });

        $submission->refresh()->user->notify(new ProductSubmissionNotification(
            $submission->refresh(),
            'Status pengajuan produk berubah menjadi '.str_replace('_', ' ', $validated['status']).'.',
        ));

        return back()->with('success', 'Pemeriksaan dan status pengajuan berhasil disimpan.');
    }

    public function forward(Request $request, ProductSubmission $submission): RedirectResponse
    {
        abort_unless($request->user()->isAdministrator(), 403);
        $createdFiles = [];

        try {
            DB::transaction(function () use ($submission, $request, &$createdFiles): void {
                $locked = ProductSubmission::query()->lockForUpdate()->findOrFail($submission->getKey());
                abort_unless($locked->status === 'approved' && $locked->product_id === null, 422);

                $product = Product::query()->create([
                    'name' => $locked->name,
                    'technology_category' => $locked->technology_category,
                    'product_form' => $locked->product_form,
                    'image_position_x' => $locked->image_position_x,
                    'image_position_y' => $locked->image_position_y,
                    'image_zoom' => $locked->image_zoom,
                    'description' => $locked->description,
                    'main_function' => $locked->main_function,
                    'how_it_works' => $locked->how_it_works,
                    'lead_engineer' => $locked->lead_engineer,
                    'person_in_charge' => $locked->person_in_charge,
                    'affiliation' => $locked->affiliation,
                    'start_date' => $locked->start_date,
                    'end_date' => $locked->end_date,
                    'development_status' => $locked->development_status,
                    'tech_stack' => $locked->tech_stack,
                    'hardware_components' => $locked->hardware_components,
                    'haki_status' => $locked->haki_status,
                    'haki_type' => $locked->haki_type,
                    'haki_number' => $locked->haki_number,
                    'funding_source' => $locked->funding_source,
                    'asset_ownership' => $locked->asset_ownership,
                ]);

                $this->copySubmissionFiles($locked, $product, $createdFiles);
                $product->teamMembers()->createMany($locked->team_members ?? []);
                foreach (['source_links' => 'source', 'demo_links' => 'demo'] as $field => $kind) {
                    $product->links()->createMany(array_map(fn (string $url): array => ['kind' => $kind, 'url' => $url], $locked->{$field} ?? []));
                }

                $locked->forceFill([
                    'product_id' => $product->getKey(),
                    'forwarded_by' => $request->user()->getKey(),
                    'forwarded_at' => now(),
                ])->save();
                $this->recordActivity($locked, $request->user(), 'forwarded', "Diteruskan sebagai produk resmi #{$product->getKey()}.", ['product_id' => $product->getKey()]);
                $product->activities()->create([
                    'actor_id' => $request->user()->getKey(),
                    'actor_name' => $request->user()->name,
                    'event' => 'created_from_submission',
                    'after' => ['submission_id' => $locked->getKey(), 'submission_number' => $locked->number],
                ]);
            });
        } catch (Throwable $exception) {
            $this->deleteStoredFiles($createdFiles);
            throw $exception;
        }

        $submission->refresh()->user->notify(new ProductSubmissionNotification($submission, 'Produk telah dimasukkan ke Pendataan Produk utama.'));

        return back()->with('success', 'Produk berhasil dimasukkan ke Pendataan Produk.');
    }

    public function file(Request $request, ProductSubmission $submission, string $kind): StreamedResponse
    {
        abort_unless($request->user()->isAdministrator() || $submission->user_id === $request->user()->getKey(), 403);
        $file = match ($kind) {
            'image' => [$submission->image_path, $submission->name, true],
            'manual-book' => [$submission->manual_book_path, $submission->manual_book_name, false],
            'haki' => [$submission->haki_file_path, $submission->haki_file_name, false],
            default => abort(404),
        };
        abort_if(blank($file[0]), 404);
        $disk = Storage::disk('local');
        abort_unless($disk->exists($file[0]), 404);

        return $file[2]
            ? $disk->response($file[0], $file[1], ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff'])
            : $disk->download($file[0], $file[1], ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    /** @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function submissionFields(array $data): array
    {
        unset($data['image'], $data['manual_book'], $data['haki_file']);

        return $data;
    }

    /** @param array<string, mixed> $data
     * @param  list<string>  $stored
     */
    /** @param array<string, mixed> $data
     * @param  list<string>  $stored
     */
    private function storeUploads(array &$data, array &$stored): void
    {
        foreach ([
            'image' => ['image_path', 'product-submissions/images'],
            'manual_book' => ['manual_book_path', 'product-submissions/documents'],
            'haki_file' => ['haki_file_path', 'product-submissions/documents'],
        ] as $input => [$pathField, $directory]) {
            if (! isset($data[$input])) {
                continue;
            }

            $file = $data[$input];
            $name = (string) Str::uuid().($file->guessExtension() ? '.'.$file->guessExtension() : '');
            $path = $file->storeAs($directory, $name, 'local');
            if ($path === false) {
                throw new \RuntimeException('File pengajuan gagal disimpan.');
            }
            $stored[] = $path;
            $data[$pathField] = $path;
            if ($input === 'manual_book') {
                $data['manual_book_name'] = mb_substr($file->getClientOriginalName(), 0, 255);
                $data['manual_book_size'] = $file->getSize();
            } elseif ($input === 'haki_file') {
                $data['haki_file_name'] = mb_substr($file->getClientOriginalName(), 0, 255);
                $data['haki_file_size'] = $file->getSize();
            }
        }
    }

    /** @param array<string, mixed> $data
     * @return list<string>
     */
    private function replaceSubmissionFiles(ProductSubmission $submission, array $data): array
    {
        $oldFiles = [];
        foreach (['image_path', 'manual_book_path', 'haki_file_path'] as $field) {
            if (isset($data[$field]) && $submission->{$field}) {
                $oldFiles[] = $submission->{$field};
            }
        }

        return $oldFiles;
    }

    /** @param list<string> $files */
    private function deleteStoredFiles(array $files): void
    {
        foreach ($files as $file) {
            [$disk, $path] = str_contains($file, ':') ? explode(':', $file, 2) : ['local', $file];
            Storage::disk($disk)->delete($path);
        }
    }

    /** @param list<string> $createdFiles */
    private function copySubmissionFiles(ProductSubmission $submission, Product $product, array &$createdFiles): void
    {
        $local = Storage::disk('local');
        if ($submission->image_path && $local->exists($submission->image_path)) {
            $imagePath = 'product-images/'.Str::uuid().'.'.pathinfo($submission->image_path, PATHINFO_EXTENSION);
            $stream = $local->readStream($submission->image_path);
            if ($stream === false || ! Storage::disk('public')->writeStream($imagePath, $stream)) {
                if (is_resource($stream)) {
                    fclose($stream);
                }
                throw new \RuntimeException('Gambar produk gagal diteruskan.');
            }
            fclose($stream);
            $createdFiles[] = 'public:'.$imagePath;
            $product->forceFill(['image_path' => $imagePath])->save();
        }

        foreach ([['manual_book_path', 'manual_book_name', 'manual_book_size', 'manual-book'], ['haki_file_path', 'haki_file_name', 'haki_file_size', 'haki']] as [$pathField, $nameField, $sizeField, $kind]) {
            if (! $submission->{$pathField} || ! $local->exists($submission->{$pathField})) {
                continue;
            }
            $path = "product-documents/{$product->getKey()}/".Str::uuid();
            $local->copy($submission->{$pathField}, $path);
            $createdFiles[] = 'local:'.$path;
            $product->documents()->create([
                'kind' => $kind,
                'path' => $path,
                'original_name' => $submission->{$nameField},
                'size' => $submission->{$sizeField},
            ]);
        }
    }

    /** @param array<string, mixed> $details */
    private function recordActivity(ProductSubmission $submission, User $actor, string $event, string $note, array $details = []): void
    {
        $submission->activities()->create([
            'actor_id' => $actor->getKey(),
            'actor_name' => $actor->name,
            'event' => $event,
            'note' => $note,
            'details' => $details,
        ]);
    }
}
