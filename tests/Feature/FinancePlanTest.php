<?php

namespace Tests\Feature;

use App\Models\FinanceActivityLog;
use App\Models\FinancePeriod;
use App\Models\FinanceSubmission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancePlanTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_create_at_most_three_monthly_submissions_and_submit_zero_amount(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);

        $this->get(route('pages.finance'))->assertForbidden();

        $this->get(route('pages.finance.submissions'))->assertOk()
            ->assertSee('Riwayat pengajuan periode sebelumnya')
            ->assertSee('id="createFinanceSubmission"', false)
            ->assertSee('Pengajuan Keuangan')
            ->assertDontSee('Rencana Keuangan')
            ->assertDontSee('LAPORAN TAHUNAN');

        $submissionIds = [];
        foreach (range(1, 3) as $slot) {
            $response = $this->postJson('/api/finance/submissions', ['month' => '2026-12'])->assertCreated();
            $this->assertSame($slot, $response->json('data.slot'));
            $submissionIds[] = $response->json('data.id');
        }

        $this->postJson('/api/finance/submissions', ['month' => '2026-12'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('submission');

        $this->putJson("/api/finance/submissions/{$submissionIds[0]}/items", [
            'items' => [['name' => 'Nama saja']],
        ])->assertUnprocessable()->assertJsonValidationErrors(['items.0.price', 'items.0.description']);
        $this->putJson("/api/finance/submissions/{$submissionIds[0]}/items", ['items' => []])->assertOk();
        $this->postJson("/api/finance/submissions/{$submissionIds[0]}/submit", [])->assertOk()
            ->assertJsonPath('data.amount', '0.00')
            ->assertJsonPath('data.state', 'submitted');

        $this->putJson("/api/finance/submissions/{$submissionIds[0]}/items", ['items' => []])
            ->assertUnprocessable();

        $period = $this->getJson('/api/finance/periods/2026-12')->assertOk();
        $this->assertCount(3, $period->json('data.submissions'));
        $this->assertDatabaseHas('finance_activity_logs', [
            'finance_submission_id' => $submissionIds[0],
            'actor_id' => $user->id,
            'event' => 'submitted',
        ]);
    }

    public function test_users_can_only_read_and_edit_their_own_submissions(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $this->actingAs($owner);

        $submissionId = $this->postJson('/api/finance/submissions', ['month' => '2026-12'])
            ->assertCreated()->json('data.id');
        $this->assertNotNull($submissionId);

        $this->actingAs($otherUser);
        $this->putJson("/api/finance/submissions/{$submissionId}/items", ['items' => []])->assertForbidden();
        $this->postJson("/api/finance/submissions/{$submissionId}/submit", [])->assertForbidden();
        $this->getJson('/api/finance/periods/2026-12')->assertOk()->assertJsonCount(0, 'data.submissions');
    }

    public function test_items_approval_disbursement_return_and_activity_are_persisted(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin Penguji']);
        $this->actingAs($user);

        $submissionId = $this->postJson('/api/finance/submissions', ['month' => '2026-12'])
            ->assertCreated()->json('data.id');
        $this->putJson("/api/finance/submissions/{$submissionId}/items", [
            'items' => [['name' => 'Sensor', 'price' => 125000, 'description' => 'Sensor untuk ruang uji']],
        ])->assertOk()->assertJsonPath('data.amount', '125000.00');
        $this->postJson("/api/finance/submissions/{$submissionId}/submit", [])->assertOk();

        $this->actingAs($admin);
        $this->get(route('pages.finance'))->assertOk()
            ->assertSee('LAPORAN TAHUNAN')
            ->assertSee('Rencana Keuangan')
            ->assertDontSee('Pengajuan Keuangan')
            ->assertDontSee('id="createFinanceSubmission"', false);
        $this->patchJson("/api/finance/submissions/{$submissionId}/disbursement", ['status' => 'bisa dicairkan'])
            ->assertUnprocessable();
        $this->patchJson("/api/finance/submissions/{$submissionId}/approvals", [
            'approved_unit' => true,
            'approved_finance' => true,
            'approved_foundation' => true,
        ])->assertOk()
            ->assertJsonPath('data.approved_unit_by', 'Admin Penguji')
            ->assertJsonPath('data.approved_foundation', true);
        $this->assertNotNull(FinanceSubmission::findOrFail($submissionId)->approved_unit_at);

        $this->patchJson("/api/finance/submissions/{$submissionId}/disbursement", ['status' => 'bisa dicairkan'])
            ->assertOk()->assertJsonPath('data.disbursement_status', 'bisa dicairkan');
        $this->patchJson("/api/finance/submissions/{$submissionId}/return", ['note' => 'Mohon ganti spesifikasi item.'])
            ->assertOk()->assertJsonPath('data.state', 'returned');

        $this->actingAs($user);
        $this->putJson("/api/finance/submissions/{$submissionId}/items", [
            'items' => [['name' => 'Sensor baru', 'price' => 0, 'description' => 'Penggantian spesifikasi']],
        ])->assertOk()->assertJsonPath('data.amount', '0.00');
        $this->postJson("/api/finance/submissions/{$submissionId}/submit", [])->assertOk();

        $this->assertGreaterThanOrEqual(7, FinanceActivityLog::query()->where('finance_submission_id', $submissionId)->count());
        $this->assertDatabaseHas('finance_submissions', [
            'id' => $submissionId,
            'user_id' => $user->id,
            'state' => 'submitted',
            'approved_unit' => false,
            'disbursement_status' => 'tidak bisa dicairkan',
        ]);
    }

    public function test_admin_can_view_monthly_report_and_users_cannot_access_it(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);
        $this->getJson('/api/finance/reports/2026')->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $period = FinancePeriod::query()->create(['month' => '2026-12']);
        $period->submissions()->create([
            'user_id' => $user->id,
            'slot' => 1,
            'state' => 'submitted',
            'amount' => '200.00',
            'submitted_at' => now(),
        ]);
        $this->actingAs($admin);
        $this->getJson('/api/finance/periods/2026-12')->assertOk()->assertJsonCount(1, 'data.submissions');
        $this->getJson('/api/finance/reports/2026')->assertOk()
            ->assertJsonPath('data.total', '200.00');
    }
}
