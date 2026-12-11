<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ProductSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductSubmissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_submissions_are_private_and_admin_can_review_and_forward_them(): void
    {
        $category = Category::query()->firstOrCreate(['name' => 'AI'], ['description' => 'Produk AI']);
        $user = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $administrator = User::factory()->create(['role' => 'admin']);
        Storage::fake('local');
        Storage::fake('public');

        $this->actingAs($user)->get(route('pages.product-submissions'))
            ->assertOk()
            ->assertSee('Ajukan Produk')
            ->assertSee('Riwayat Pengajuan')
            ->assertDontSee('Daftar Pengajuan');

        $payload = [
            'name' => 'Klasifikasi Citra',
            'technology_category' => $category->name,
            'product_form' => 'Web',
            'main_function' => 'Mengklasifikasikan gambar.',
            'development_status' => 'Prototipe',
            'haki_status' => 'Belum Diajukan',
            '_tech_stack_json' => json_encode(['languages' => ['Python'], 'frameworks' => ['Laravel'], 'tools' => ['Git']]),
            '_hardware_components_json' => json_encode([]),
            '_team_members_json' => json_encode([['name' => 'Ayu']]),
            '_source_links_json' => json_encode(['https://example.test/source']),
            '_demo_links_json' => json_encode(['https://example.test/demo']),
            'manual_book' => UploadedFile::fake()->create('panduan.anything', 12, 'application/octet-stream'),
            'haki_file' => UploadedFile::fake()->create('haki.anything', 8, 'application/octet-stream'),
        ];

        $this->post(route('product-submissions.store'), $payload)->assertRedirect();
        $submission = ProductSubmission::query()->firstOrFail();
        $this->assertSame($user->id, $submission->user_id);
        $this->assertSame('waiting_review', $submission->status);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $user->id]);
        $this->assertDatabaseHas('product_submission_activities', ['product_submission_id' => $submission->id, 'event' => 'submitted']);
        $this->get(route('product-submissions.file', [$submission, 'manual-book']))->assertOk();

        $this->actingAs($otherUser)->get(route('pages.product-submissions.show', $submission))->assertForbidden();
        $this->actingAs($administrator)->get(route('pages.product-submissions'))
            ->assertOk()->assertSee('Klasifikasi Citra')->assertSee($user->name);
        $this->patch(route('product-submissions.review', $submission), [
            'status' => 'testing',
            'testing_result' => 'Pengujian sementara berjalan.',
            'testing_notes' => 'Pengujian dilakukan pada web demo.',
        ])->assertRedirect();
        $this->assertDatabaseHas('product_submissions', [
            'id' => $submission->id,
            'status' => 'testing',
            'tested_by' => $administrator->id,
        ]);

        $this->patch(route('product-submissions.review', $submission), [
            'status' => 'needs_changes',
            'admin_note' => 'Mohon lengkapi cara kerja produk.',
            'completeness_evaluation' => 'Informasi kerja belum cukup.',
        ])->assertRedirect();

        $this->actingAs($user)->get(route('pages.product-submissions.show', $submission))
            ->assertOk()->assertSee('Mohon lengkapi cara kerja produk.');
        $this->get(route('pages.product-submissions.edit', $submission))->assertOk();
        $this->put(route('product-submissions.update', $submission), [
            ...$payload,
            'how_it_works' => 'Gambar diproses oleh model klasifikasi.',
        ])->assertRedirect();
        $this->assertDatabaseHas('product_submissions', ['id' => $submission->id, 'status' => 'waiting_review']);

        $this->actingAs($administrator)->patch(route('product-submissions.review', $submission), [
            'status' => 'approved',
            'admin_note' => 'Produk disetujui.',
            'testing_result' => 'Berjalan sesuai deskripsi.',
        ])->assertRedirect();
        $this->post(route('product-submissions.forward', $submission))->assertRedirect();
        $submission->refresh();
        $this->assertNotNull($submission->product_id);
        $this->assertDatabaseHas('products', ['id' => $submission->product_id, 'name' => $submission->name]);
        $this->assertDatabaseHas('product_team_members', ['product_id' => $submission->product_id, 'name' => 'Ayu']);
        $this->assertDatabaseHas('product_links', ['product_id' => $submission->product_id, 'kind' => 'source', 'url' => 'https://example.test/source']);
        $this->assertDatabaseHas('product_documents', ['product_id' => $submission->product_id, 'kind' => 'manual-book', 'original_name' => 'panduan.anything']);
        $this->assertDatabaseHas('product_documents', ['product_id' => $submission->product_id, 'kind' => 'haki', 'original_name' => 'haki.anything']);
        $this->post(route('product-submissions.forward', $submission))->assertStatus(422);
    }

    public function test_user_cannot_open_an_administrator_submission_list_or_make_review_decisions(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $submission = new ProductSubmission([
            'number' => 'PRD-2026-000001',
            'user_id' => $user->id,
            'name' => 'Produk User',
            'technology_category' => 'AI',
            'product_form' => 'Web',
            'main_function' => 'Fungsi.',
            'development_status' => 'Konsep',
            'haki_status' => 'Belum Diajukan',
            'status' => 'waiting_review',
        ]);
        $submission->user()->associate($user);
        $submission->save();

        $this->actingAs($user)->patch(route('product-submissions.review', $submission), [
            'status' => 'approved',
        ])->assertForbidden();
    }
}
