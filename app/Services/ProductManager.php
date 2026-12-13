<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductDocument;
use App\Models\User;
use Closure;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class ProductManager
{
    public function save(Product $product, array $data, ?User $actor = null): Product
    {
        $image = $data['image'] ?? null;
        unset($data['image']);

        return $this->mutate(function (array &$written, array &$retired) use ($product, $data, $image, $actor): Product {
            $product = $product->exists ? $this->lock($product) : $product;
            $before = $product->exists ? $this->activitySnapshot($product) : null;
            $product->fill($data);
            $this->validateState($product, $data);
            $product->save();

            if ($image instanceof UploadedFile) {
                $this->replaceProductImage($product, $image, $written, $retired);
            }

            if (array_key_exists('team_members', $data)) {
                $product->teamMembers()->delete();
                $product->teamMembers()->createMany($data['team_members']);
            }

            foreach (['source_links' => 'source', 'demo_links' => 'demo'] as $field => $kind) {
                if (array_key_exists($field, $data)) {
                    $product->links()->where('kind', $kind)->delete();
                    $product->links()->createMany(array_map(
                        fn (string $url): array => ['kind' => $kind, 'url' => $url],
                        $data[$field],
                    ));
                }
            }

            foreach (['manual_book_file' => 'manual-book', 'haki_file' => 'haki'] as $field => $kind) {
                if (isset($data[$field])) {
                    $this->replaceDocument($product, $kind, $data[$field], $written, $retired);
                }
            }

            $product->refresh();

            if ($actor !== null) {
                $product->activities()->create([
                    'actor_id' => $actor->getKey(),
                    'actor_name' => $actor->name,
                    'event' => $before === null ? 'created' : 'updated',
                    'before' => $before,
                    'after' => $this->activitySnapshot($product),
                ]);
            }

            return $product;
        });
    }

    public function delete(Product $product, ?User $actor = null): void
    {
        $this->mutate(function (array &$written, array &$retired) use ($product, $actor): void {
            $product = $this->lock($product);
            $before = $this->activitySnapshot($product);
            $product->delete();

            if ($actor !== null) {
                $product->activities()->create([
                    'actor_id' => $actor->getKey(),
                    'actor_name' => $actor->name,
                    'event' => 'soft_deleted',
                    'before' => $before,
                ]);
            }
        });
    }

    public function saveDocument(Product $product, string $kind, UploadedFile $file): ProductDocument
    {
        return $this->mutate(fn (array &$written, array &$retired): ProductDocument => $this->replaceDocument(
            $this->lock($product), $kind, $file, $written, $retired,
        ));
    }

    public function deleteDocument(Product $product, string $kind): void
    {
        $this->mutate(function (array &$written, array &$retired) use ($product, $kind): void {
            $document = $this->lock($product)->documents()->where('kind', $kind)->firstOrFail();
            $retired['local'][] = $document->path;
            $document->delete();
        });
    }

    private function lock(Product $product): Product
    {
        return Product::query()->lockForUpdate()->findOrFail($product->getKey());
    }

    /** @return array<string, mixed> */
    private function activitySnapshot(Product $product): array
    {
        return [
            ...$product->only([
                'name', 'technology_category', 'product_form', 'image_path', 'description', 'main_function',
                'how_it_works', 'lead_engineer', 'person_in_charge', 'affiliation', 'start_date', 'end_date',
                'development_status', 'tech_stack', 'hardware_components', 'haki_status', 'haki_type',
                'haki_number', 'funding_source', 'asset_ownership',
            ]),
            'team_members' => $product->teamMembers()->orderBy('id')->pluck('name')->all(),
            'source_links' => $product->links()->where('kind', 'source')->orderBy('id')->pluck('url')->all(),
            'demo_links' => $product->links()->where('kind', 'demo')->orderBy('id')->pluck('url')->all(),
            'documents' => $product->documents()->orderBy('kind')->get(['kind', 'original_name', 'size'])->toArray(),
        ];
    }

    private function validateState(Product $product, array $data): void
    {
        $errors = [];
        if ($product->start_date && $product->end_date && $product->end_date->lt($product->start_date)) {
            $errors['end_date'] = 'Tanggal selesai tidak boleh lebih awal daripada tanggal mulai.';
        }

        if ($product->haki_status === 'Terdaftar') {
            foreach (['haki_type', 'haki_number'] as $field) {
                if (blank($product->{$field})) {
                    $errors[$field] = 'Jenis dan nomor HAKI wajib diisi jika status HAKI Terdaftar.';
                }
            }
        }

        if (array_key_exists('manual_book_available', $data)) {
            $hasManual = isset($data['manual_book_file']) || (
                $product->exists && $product->documents()->where('kind', 'manual-book')->exists()
            );

            if ((bool) $data['manual_book_available'] !== $hasManual) {
                if ($hasManual) {
                    $errors['manual_book_available'] = 'Hapus manual book lewat endpoint dokumen untuk mengubah status menjadi tidak tersedia.';
                } else {
                    $errors['manual_book_file'] = 'File manual book wajib diunggah jika statusnya tersedia.';
                }
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }

    private function replaceDocument(
        Product $product,
        string $kind,
        UploadedFile $file,
        array &$written,
        array &$retired,
    ): ProductDocument {
        $document = $product->documents()->firstOrNew(['kind' => $kind]);
        $directory = "product-documents/{$product->id}";
        $name = Str::uuid();
        $written['local'][] = "{$directory}/{$name}";
        $path = Storage::disk('local')->putFileAs($directory, $file, $name);
        if ($path === false) {
            throw new RuntimeException('Dokumen produk gagal disimpan.');
        }

        if ($document->exists) {
            $retired['local'][] = $document->path;
        }

        $document->fill([
            'path' => $path,
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
            'size' => $file->getSize(),
        ])->save();

        return $document;
    }

    private function replaceProductImage(
        Product $product,
        UploadedFile $file,
        array &$written,
        array &$retired,
    ): void {
        $directory = "product-images/{$product->id}";
        $name = Str::uuid().'.'.$file->extension();
        $path = Storage::disk('public')->putFileAs($directory, $file, $name);
        if ($path === false) {
            throw new RuntimeException('Gambar produk gagal disimpan.');
        }

        $written['public'][] = $path;
        if ($product->image_path) {
            $retired['public'][] = $product->image_path;
        }

        $product->image_path = $path;
        $product->save();
    }

    private function mutate(Closure $operation): mixed
    {
        $written = ['local' => [], 'public' => []];
        $retired = ['local' => [], 'public' => []];

        try {
            $result = DB::transaction(function () use ($operation, &$written, &$retired): mixed {
                return $operation($written, $retired);
            });
        } catch (Throwable $exception) {
            $this->removeFiles($written);

            throw $exception;
        }

        $this->removeFiles($retired);

        return $result;
    }

    /**
     * @param  array{local: list<string>, public: list<string>}  $filesByDisk
     */
    private function removeFiles(array $filesByDisk): void
    {
        foreach ($filesByDisk as $disk => $paths) {
            foreach ($paths as $path) {
                try {
                    if (! Storage::disk($disk)->delete($path)) {
                        report(new RuntimeException("File produk gagal dihapus dari penyimpanan {$disk}."));
                    }
                } catch (Throwable $exception) {
                    report($exception);
                }
            }
        }
    }
}
