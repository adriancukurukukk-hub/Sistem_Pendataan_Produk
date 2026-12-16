<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_products_include_related_data_and_can_be_searched_filtered_and_paginated(): void
    {
        $first = $this->postJson('/api/products', $this->identity([
            'name' => 'Sensor Ruangan',
            'technology_category' => 'IoT',
            'team_members' => [['name' => 'Rani'], ['name' => 'Dimas']],
            'source_links' => ['https://github.com/team/sensor', 'https://example.com/source'],
            'demo_links' => ['https://example.com/demo', 'https://example.com/video'],
            'tech_stack' => ['languages' => ['C++'], 'frameworks' => ['Arduino']],
            'hardware_components' => [['name' => 'ESP32', 'description' => 'Membaca sensor.']],
        ]))->assertCreated();
        $id = $first->json('data.id');

        $this->getJson("/api/products/{$id}")
            ->assertOk()
            ->assertJsonCount(2, 'data.team_members')
            ->assertJsonCount(2, 'data.source_links')
            ->assertJsonCount(2, 'data.demo_links')
            ->assertJsonPath('data.tech_stack.languages.0', 'C++')
            ->assertJsonPath('data.hardware_components.0.name', 'ESP32');

        $this->postJson('/api/products', $this->identity(['name' => 'Sensor Kamera']))->assertCreated();
        $this->postJson('/api/products', $this->identity(['name' => 'Kamera', 'technology_category' => 'IoT']))->assertCreated();

        $this->getJson('/api/products?search=sensor&technology_category=IoT&per_page=1')
            ->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id);
        $this->getJson('/api/products?per_page=1&page=2')
            ->assertOk()->assertJsonPath('meta.total', 3)->assertJsonPath('meta.current_page', 2)
            ->assertJsonCount(1, 'data');

        $this->patchJson("/api/products/{$id}", [
            'team_members' => [['name' => 'Nina']],
            'source_links' => [],
            'demo_links' => ['https://example.com/new-demo'],
        ])->assertOk()->assertJsonCount(1, 'data.team_members')->assertJsonPath('data.team_members.0.name', 'Nina')
            ->assertJsonPath('data.source_links', [])->assertJsonPath('data.demo_links', ['https://example.com/new-demo']);

        $this->patchJson("/api/products/{$id}", [
            'main_function' => 'Mengolah data sensor.',
            'how_it_works' => 'Sensor mengirim data ke aplikasi.',
            'tech_stack' => [
                'languages' => ['PHP'],
                'frameworks' => ['Laravel'],
                'tools' => ['Git'],
            ],
            'hardware_components' => [
                ['name' => 'ESP32', 'description' => 'Mengirim data sensor melalui Wi-Fi.'],
            ],
        ])->assertOk()
            ->assertJsonPath('data.main_function', 'Mengolah data sensor.')
            ->assertJsonPath('data.how_it_works', 'Sensor mengirim data ke aplikasi.')
            ->assertJsonPath('data.tech_stack.languages.0', 'PHP')
            ->assertJsonPath('data.hardware_components.0.description', 'Mengirim data sensor melalui Wi-Fi.');

        $this->deleteJson("/api/products/{$id}")->assertNoContent();
        $this->get("/api/products/{$id}")->assertNotFound()->assertJsonStructure(['message']);
        $this->assertDatabaseHas('products', ['id' => $id]);
        $this->assertDatabaseHas('product_team_members', ['product_id' => $id]);
        $this->assertDatabaseHas('product_links', ['product_id' => $id]);
        $this->assertDatabaseHas('product_activities', ['product_id' => $id, 'event' => 'soft_deleted']);
    }

    public function test_product_form_can_save_full_detail_arrays(): void
    {
        $this->post('/api/products', $this->identity([
            'name' => 'Robot Pintar',
            'main_function' => 'Membantu proses belajar.',
            '_team_members_json' => '[{"name":"Rani"}]',
            '_source_links_json' => '["https://example.com/source"]',
            '_demo_links_json' => '["https://example.com/demo"]',
            '_tech_stack_json' => '{"languages":["PHP"],"frameworks":["Laravel"],"tools":["Git"]}',
            '_hardware_components_json' => '[{"name":"ESP32","description":"Mengirim data."}]',
        ]))->assertCreated()
            ->assertJsonPath('data.main_function', 'Membantu proses belajar.')
            ->assertJsonPath('data.team_members.0.name', 'Rani')
            ->assertJsonPath('data.source_links.0', 'https://example.com/source')
            ->assertJsonPath('data.demo_links.0', 'https://example.com/demo')
            ->assertJsonPath('data.tech_stack.languages.0', 'PHP')
            ->assertJsonPath('data.hardware_components.0.name', 'ESP32');
    }

    public function test_validation_applies_to_merged_state_and_returns_json(): void
    {
        $this->post('/api/products')->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'technology_category', 'product_form', 'development_status', 'haki_status']);

        $this->postJson('/api/products', $this->identity([
            'technology_category' => 'Other',
            'product_form' => 'Other',
            'development_status' => 'Complete',
            'haki_status' => 'Other',
            'source_links' => ['invalid'],
            'demo_links' => ['ftp://example.com/demo'],
        ]))->assertUnprocessable()->assertJsonValidationErrors([
            'technology_category', 'product_form', 'development_status', 'haki_status', 'source_links.0', 'demo_links.0',
        ]);

        $this->postJson('/api/products', $this->identity([
            'start_date' => '2026-01-03',
            'end_date' => '2026-01-02',
            'haki_status' => 'Terdaftar',
            'manual_book_available' => true,
        ]))->assertUnprocessable()->assertJsonValidationErrors(['end_date', 'haki_type', 'haki_number', 'manual_book_file']);
        $this->assertDatabaseCount('products', 0);

        $id = $this->postJson('/api/products', $this->identity(['start_date' => '2026-01-03']))
            ->assertCreated()->json('data.id');

        $this->patchJson("/api/products/{$id}", ['end_date' => '2026-01-01'])
            ->assertUnprocessable()->assertJsonValidationErrors('end_date');
        $this->patchJson("/api/products/{$id}", ['haki_status' => 'Terdaftar'])
            ->assertUnprocessable()->assertJsonValidationErrors(['haki_type', 'haki_number']);
        $this->patchJson("/api/products/{$id}", [
            'end_date' => '2026-01-04',
            'haki_status' => 'Terdaftar',
            'haki_type' => 'Hak Cipta',
            'haki_number' => 'EC2026001',
        ])->assertOk()->assertJsonPath('data.end_date', '2026-01-04');
        $this->patchJson("/api/products/{$id}", ['haki_number' => null])
            ->assertUnprocessable()->assertJsonValidationErrors('haki_number');
        $this->get('/api/products?per_page=101')->assertUnprocessable()->assertJsonValidationErrors('per_page');
    }

    public function test_public_product_api_hides_internal_fields_and_haki_documents(): void
    {
        $created = $this->post('/api/products', $this->identity([
            'person_in_charge' => 'Nama Internal',
            'lead_engineer' => 'Teknisi Internal',
            'haki_status' => 'Terdaftar',
            'haki_type' => 'Hak Cipta',
            'haki_number' => 'EC2026001',
            'funding_source' => 'AI Center',
            'asset_ownership' => 'Pribadi',
            'haki_file' => $this->pdf('bukti.pdf'),
        ]))->assertCreated();
        $id = $created->json('data.id');

        $this->getJson("/api/admin/products/{$id}")
            ->assertOk()
            ->assertJsonPath('data.person_in_charge', 'Nama Internal')
            ->assertJsonPath('data.haki_number', 'EC2026001')
            ->assertJsonPath(
                'data.documents.haki.download_url',
                route('admin.products.documents.show', ['product' => $id, 'kind' => 'haki'], absolute: false),
            );

        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->getJson("/api/products/{$id}")
            ->assertOk()
            ->assertJsonMissingPath('data.person_in_charge')
            ->assertJsonMissingPath('data.lead_engineer')
            ->assertJsonMissingPath('data.haki_number')
            ->assertJsonMissingPath('data.funding_source')
            ->assertJsonMissingPath('data.asset_ownership')
            ->assertJsonMissingPath('data.documents.haki');

        $this->getJson("/api/products/{$id}/documents/haki")->assertStatus(405);
        $this->get("/api/admin/products/{$id}/documents/haki")->assertForbidden();
    }

    public function test_documents_can_be_uploaded_downloaded_replaced_and_deleted(): void
    {
        $disk = Storage::fake('local');
        $created = $this->post('/api/products', $this->identity([
            'manual_book_available' => '1',
            'manual_book_file' => UploadedFile::fake()->createWithContent('manual.txt', 'manual content'),
            'haki_file' => UploadedFile::fake()->createWithContent('bukti.docx', 'document content'),
        ]))->assertCreated()->assertJsonPath('data.manual_book_available', true)
            ->assertJsonPath('data.documents.manual-book.original_name', 'manual.txt')
            ->assertJsonPath('data.documents.haki.original_name', 'bukti.docx')
            ->assertJsonMissingPath('data.documents.haki.path');
        $id = $created->json('data.id');
        $url = "/api/products/{$id}/documents";
        $files = $disk->allFiles();
        $this->assertCount(2, $files);
        $this->get("{$url}/manual-book")->assertOk()->assertDownload('manual.txt')
            ->assertHeader('Content-Type', 'application/octet-stream');
        $hakiUrl = route('admin.products.documents.show', ['product' => $id, 'kind' => 'haki'], absolute: false);
        $this->get($hakiUrl)->assertOk()->assertDownload('bukti.docx')
            ->assertHeader('Content-Type', 'application/octet-stream');

        $this->post("{$url}/manual-book", ['file' => UploadedFile::fake()->createWithContent('manual-baru.txt', 'manual content')])
            ->assertOk()->assertJsonPath('data.original_name', 'manual-baru.txt');
        $this->assertCount(2, $disk->allFiles());
        $this->assertCount(1, array_diff($files, $disk->allFiles()));

        $this->post("{$url}/manual-book", ['file' => UploadedFile::fake()->create('kurang.txt', 10241, 'text/plain')])
            ->assertUnprocessable()->assertJsonValidationErrors('file');
        $this->post("{$url}/haki", ['file' => UploadedFile::fake()->createWithContent('catatan.txt', 'ordinary text')])
            ->assertOk()->assertJsonPath('data.original_name', 'catatan.txt');
        $this->patchJson("/api/products/{$id}", ['manual_book_available' => false])
            ->assertUnprocessable()->assertJsonValidationErrors('manual_book_available');

        $this->deleteJson("{$url}/manual-book")->assertNoContent();
        $this->get("{$url}/manual-book")->assertNotFound();
        $this->getJson("/api/products/{$id}")->assertJsonPath('data.manual_book_available', false);
        $this->assertCount(1, $disk->allFiles());

        $this->post("{$url}/manual-book", ['file' => $this->pdf('manual.pdf')])->assertCreated();
        $this->getJson("/api/products/{$id}")->assertJsonPath('data.manual_book_available', true);
        $this->deleteJson("/api/products/{$id}")->assertNoContent();
        $this->assertDatabaseHas('product_documents', ['product_id' => $id, 'kind' => 'manual-book']);
        $this->assertCount(2, $disk->allFiles());
    }

    public function test_product_images_are_preserved_when_a_product_is_soft_deleted(): void
    {
        $disk = Storage::fake('public');
        $created = $this->post('/api/products', $this->identity([
            'image' => UploadedFile::fake()->image('product.png'),
        ]))->assertCreated();
        $id = $created->json('data.id');
        $oldPath = $created->json('data.image_path');

        $this->assertIsString($oldPath);
        $disk->assertExists($oldPath);
        $created->assertJsonPath('data.image_url', $disk->url($oldPath));

        $updated = $this->post("/api/products/{$id}", [
            '_method' => 'PATCH',
            'image' => UploadedFile::fake()->image('replacement.png'),
        ])->assertOk();
        $newPath = $updated->json('data.image_path');

        $this->assertNotSame($oldPath, $newPath);
        $disk->assertMissing($oldPath);
        $disk->assertExists($newPath);

        $this->patchJson("/api/products/{$id}", ['description' => 'Tanpa mengganti gambar.'])
            ->assertOk()->assertJsonPath('data.image_path', $newPath);

        $this->deleteJson("/api/products/{$id}")->assertNoContent();
        $disk->assertExists($newPath);
        $this->assertDatabaseHas('products', ['id' => $id]);
    }

    public function test_failed_document_write_rolls_back_product_and_removes_staged_files(): void
    {
        $disk = Storage::fake('local');
        DB::unprepared("CREATE TEMP TRIGGER reject_haki BEFORE INSERT ON product_documents
            WHEN NEW.kind = 'haki' BEGIN SELECT RAISE(ABORT, 'test document failure'); END");

        try {
            $this->post('/api/products', $this->identity([
                'team_members' => [['name' => 'Nina']],
                'manual_book_file' => $this->pdf('manual.pdf'),
                'haki_file' => $this->pdf('bukti.pdf'),
            ]))->assertInternalServerError();
        } finally {
            DB::unprepared('DROP TRIGGER reject_haki');
        }

        $this->assertDatabaseCount('products', 0);
        $this->assertDatabaseCount('product_team_members', 0);
        $this->assertDatabaseCount('product_documents', 0);
        $this->assertSame([], $disk->allFiles());
    }

    private function identity(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Produk AI Center',
            'technology_category' => 'AI',
            'product_form' => 'Web',
            'development_status' => 'Konsep',
            'haki_status' => 'Belum Diajukan',
        ], $overrides);
    }

    private function pdf(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "%PDF-1.4\n1 0 obj\n<< /Type /Catalog >>\nendobj\n%%EOF");
    }
}
