<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentRequest;
use App\Models\Product;
use App\Services\ProductManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProductDocumentController extends Controller
{
    public function store(DocumentRequest $request, Product $product, string $kind, ProductManager $manager): JsonResponse
    {
        $document = $manager->saveDocument($product, $kind, $request->validated('file'));

        return response()->json(['data' => $document->metadata()], $document->wasRecentlyCreated ? 201 : 200);
    }

    public function show(Request $request, Product $product, string $kind): StreamedResponse
    {
        if ($kind === 'haki') {
            abort_unless($request->user()?->isAdministrator(), 404);
        }

        $document = $product->documents()->where('kind', $kind)->firstOrFail();
        $disk = Storage::disk('local');
        abort_unless($disk->exists($document->path), 404);

        if ($kind === 'manual-book' && $request->query('view') === 'inline'
            && $disk->mimeType($document->path) === 'application/pdf') {
            return $disk->response($document->path, $document->original_name, [
                'Content-Type' => 'application/pdf',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ], 'inline');
        }

        return $disk->download($document->path, $document->original_name, [
            'Content-Type' => 'application/octet-stream',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(Product $product, string $kind, ProductManager $manager): Response
    {
        $manager->deleteDocument($product, $kind);

        return response()->noContent();
    }
}
