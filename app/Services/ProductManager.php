<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductDocument;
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
    public function save(Product $product, array $data): Product
    {
        return $this->mutate(function (array &$written, array &$retired) use ($product, $data): Product {
            $product = $product->exists ? $this->lock($product) : $product;
            $product->fill($data);
            $this->validateState($product, $data);
            $product->save();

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

            return $product->refresh();
        });
    }

    public function delete(Product $product): void
    {
        $this->mutate(function (array &$written, array &$retired) use ($product): void {
            $product = $this->lock($product);
            $retired = $product->documents()->pluck('path')->all();
            $product->delete();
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
            $retired[] = $document->path;
            $document->delete();
        });
    }

    private function lock(Product $product): Product
    {
        return Product::query()->lockForUpdate()->findOrFail($product->getKey());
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
        $name = Str::uuid().'.pdf';
        $written[] = "{$directory}/{$name}";
        $path = Storage::disk('local')->putFileAs($directory, $file, $name);
        if ($path === false) {
            throw new RuntimeException('Dokumen produk gagal disimpan.');
        }

        if ($document->exists) {
            $retired[] = $document->path;
        }

        $document->fill([
            'path' => $path,
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
            'size' => $file->getSize(),
        ])->save();

        return $document;
    }

    private function mutate(Closure $operation): mixed
    {
        $written = [];
        $retired = [];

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

    private function removeFiles(array $paths): void
    {
        foreach ($paths as $path) {
            try {
                if (! Storage::disk('local')->delete($path)) {
                    report(new RuntimeException('Dokumen produk gagal dihapus dari penyimpanan.'));
                }
            } catch (Throwable $exception) {
                report($exception);
            }
        }
    }
}
