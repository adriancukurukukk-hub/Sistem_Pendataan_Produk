<?php

namespace Tests\Feature;

use App\Models\ProductSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminProductWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_uses_database_submission_statistics_and_latest_entries(): void
    {
        $administrator = User::factory()->create(['role' => 'admin']);
        $submitter = User::factory()->create(['role' => 'user']);
        $this->createSubmission($submitter, 'waiting_review', 'Robot Air');
        $this->createSubmission($submitter, 'approved', 'Peta Pintar');
        $this->assertTrue($administrator->is_active);

        $this->actingAs($administrator)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total pengajuan')
            ->assertSee('Under Review')
            ->assertSee('Robot Air')
            ->assertSee('Peta Pintar');
    }

    public function test_admin_can_filter_submissions_and_export_matching_excel_pdf_and_print_reports(): void
    {
        $administrator = User::factory()->create(['role' => 'admin']);
        $submitter = User::factory()->create(['role' => 'user']);
        $matching = $this->createSubmission($submitter, 'waiting_review', 'Robot Air');
        $this->createSubmission(User::factory()->create(['role' => 'user']), 'approved', 'Kamera Jalan');

        $this->actingAs($administrator)
            ->get(route('pages.product-submissions', ['search' => $matching->number, 'status' => 'waiting_review']))
            ->assertOk()
            ->assertSee('Robot Air')
            ->assertDontSee('Kamera Jalan');

        $filters = ['user_id' => $submitter->id, 'status' => 'waiting_review'];
        $this->get(route('product-submissions.export', ['format' => 'xlsx'] + $filters))
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->assertDownload('laporan-pengajuan-produk.xlsx');

        $this->get(route('product-submissions.export', ['format' => 'pdf'] + $filters))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertSee('%PDF-1.4', false);

        $this->get(route('product-submissions.export', ['format' => 'print'] + $filters))
            ->assertOk()
            ->assertSee('Robot Air')
            ->assertDontSee('Kamera Jalan');
    }

    public function test_admin_cannot_remove_the_last_active_administrator_or_disable_themselves(): void
    {
        $administrator = User::factory()->create(['role' => 'admin']);
        $otherAdministrator = User::factory()->create(['role' => 'user']);

        $this->actingAs($administrator)
            ->patch(route('admin.users.update', $administrator), ['role' => 'admin', 'is_active' => 0])
            ->assertSessionHasErrors('account');

        $this->assertDatabaseHas('users', ['id' => $administrator->id, 'role' => 'admin', 'is_active' => true]);
    }

    public function test_admin_can_deactivate_another_user_and_the_account_loses_access(): void
    {
        $administrator = User::factory()->create(['role' => 'admin']);
        $submitter = User::factory()->create(['role' => 'user']);

        $this->actingAs($administrator)
            ->patch(route('admin.users.update', $submitter), ['role' => 'user', 'is_active' => 0])
            ->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $submitter->id, 'is_active' => false]);
        $this->actingAs($submitter)->get(route('pages.product-submissions'))->assertForbidden();
    }

    public function test_inactive_accounts_cannot_access_admin_pages_or_sign_in(): void
    {
        $inactiveAdministrator = User::factory()->create([
            'role' => 'admin',
            'is_active' => false,
            'password' => 'a-strong-password',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $inactiveAdministrator->email,
            'password' => 'a-strong-password',
        ])->assertSessionHasErrors('email');

        $this->actingAs($inactiveAdministrator)->get(route('admin.dashboard'))->assertForbidden();
    }

    private function createSubmission(User $submitter, string $status, string $name): ProductSubmission
    {
        $submission = $submitter->productSubmissions()->create([
            'name' => $name,
            'technology_category' => 'AI',
            'product_form' => 'Web',
            'main_function' => 'Mendukung proses kerja.',
            'development_status' => 'Prototipe',
            'haki_status' => 'Belum Diajukan',
            'status' => $status,
        ]);

        $submission->forceFill(['number' => 'PRD-2026-'.str_pad((string) $submission->getKey(), 6, '0', STR_PAD_LEFT)])->save();

        return $submission;
    }
}
