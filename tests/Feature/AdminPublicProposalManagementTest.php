<?php

namespace Tests\Feature;

use App\Models\PublicProductProposal;
use App\Models\PublicProposalPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPublicProposalManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_review_a_proposal_without_overwriting_the_requested_budget_and_archive_it(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $proposal = PublicProductProposal::create([
            'number' => 'PRP-2026-000001', 'name' => 'Ayu Rahma', 'team_leader' => 'Ayu Rahma', 'team_members' => 'Budi Santoso',
            'study_program' => 'Teknik Informatika', 'semester' => 6, 'email' => 'ayu@example.test', 'phone' => '081234567890',
            'product_name' => 'Robot Edukasi', 'description' => 'Robot pendukung pembelajaran.', 'status' => 'pending',
        ]);
        $requested = $proposal->items()->create(['name' => 'Mikrokontroler', 'requested_amount' => 500000, 'description' => 'Papan kendali']);

        $this->actingAs($admin);
        $this->get(route('admin.proposals.dashboard'))->assertOk()->assertSee('Dashboard Pengajuan')->assertSee('Robot Edukasi')->assertDontSee('class="pm-subnav"');
        $this->get(route('admin.proposals.review'))->assertOk()->assertSee('Antrian pemeriksaan');
        $this->get(route('admin.proposals.index', ['search' => 'Robot']))->assertOk()->assertSee('Robot Edukasi');
        $this->get(route('admin.proposals.accepted'))->assertOk();
        $this->get(route('admin.proposals.rejected'))->assertOk();
        $this->get(route('admin.proposals.budgets'))->assertOk()->assertSee('Data Anggaran Pengajuan');
        $this->get(route('admin.proposals.periods'))->assertOk()->assertSee('Atur periode pengajuan');
        $nextMonth = now()->addMonth()->format('Y-m');
        $this->put(route('admin.proposals.periods.save'), ['month' => $nextMonth, 'quota' => 5, 'is_open' => 1])->assertSessionHas('success');
        $this->assertDatabaseHas('public_proposal_periods', ['month' => $nextMonth, 'quota' => 5, 'is_open' => 1]);
        $this->patch(route('admin.proposals.details.update', $proposal), [
            'team_leader' => 'Ayu Rahma', 'team_members' => 'Budi Santoso', 'email' => 'ayu@example.test', 'phone' => '081234567890',
            'study_program' => 'Teknik Informatika', 'semester' => 6, 'product_name' => 'Robot Edukasi Revisi',
            'description' => 'Robot pendukung pembelajaran.', 'link' => null,
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('public_product_proposals', ['id' => $proposal->id, 'product_name' => 'Robot Edukasi Revisi']);
        $this->assertDatabaseHas('public_product_proposal_activities', ['public_product_proposal_id' => $proposal->id, 'event' => 'proposal_details_updated']);
        $this->get(route('admin.proposals.show', $proposal))->assertOk()->assertSee('Koreksi data pengajuan');
        $this->patch(route('admin.proposals.review.start', $proposal))->assertSessionHas('success');
        $this->patch(route('admin.proposals.items.update', $proposal), ['items' => [[
            'requested_item_id' => $requested->id, 'name' => 'Mikrokontroler', 'quantity' => 2, 'unit_price' => 200000, 'description' => 'Dua unit papan kendali',
        ]]])->assertSessionHas('success');

        $this->assertDatabaseHas('public_product_proposal_items', ['id' => $requested->id, 'requested_amount' => 500000]);
        $this->assertDatabaseHas('public_product_proposals', ['id' => $proposal->id, 'approved_budget' => 400000]);
        $this->patch(route('admin.proposals.update', $proposal), ['status' => 'accepted', 'approved_budget' => 400000])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('public_product_proposals', ['id' => $proposal->id, 'status' => 'accepted', 'reviewed_by' => $admin->id]);
        $this->patch(route('admin.proposals.archive.store', $proposal), ['archive_note' => 'Selesai diproses'])->assertSessionHas('success');
        $this->assertNotNull($proposal->fresh()->archived_at);
        $this->get(route('admin.proposals.archive'))->assertOk()->assertSee('Robot Edukasi')->assertSee('PRP-2026-000001');
        $this->assertDatabaseHas('public_product_proposal_activities', ['public_product_proposal_id' => $proposal->id, 'event' => 'budget_updated']);
    }

    public function test_public_submission_obeys_admin_period_and_quota_settings(): void
    {
        Storage::fake('local');
        $month = now()->format('Y-m');
        PublicProposalPeriod::query()->create(['month' => $month, 'quota' => 0, 'is_open' => true]);
        $payload = [
            'email' => 'ayu@example.test', 'phone' => '081234567890', 'team_leader' => 'Ayu Rahma', 'study_program' => 'Teknik Informatika',
            'semester' => 6, 'product_name' => 'Robot Edukasi', 'description' => 'Robot pembelajaran.',
            'items' => [['name' => 'Sensor', 'requested_amount' => 200000, 'description' => 'Sensor jarak']],
            'attachment' => UploadedFile::fake()->create('proposal.pdf', 50, 'application/pdf'),
        ];
        $this->post(route('public.proposals.store'), $payload)->assertSessionHasErrors('period');
        $this->assertDatabaseCount('public_product_proposals', 0);

        PublicProposalPeriod::query()->where('month', $month)->update(['quota' => 2, 'is_open' => false]);
        $this->post(route('public.proposals.store'), $payload)->assertSessionHasErrors('period');
        $this->assertDatabaseCount('public_product_proposals', 0);
    }

    public function test_only_admin_can_open_the_management_pages_and_final_decisions_require_reasons(): void
    {
        $proposal = PublicProductProposal::create([
            'name' => 'Ayu Rahma', 'team_leader' => 'Ayu Rahma', 'email' => 'ayu@example.test', 'product_name' => 'Robot Edukasi',
            'description' => 'Proposal pengembangan.', 'status' => 'under_review',
        ]);
        $this->get(route('admin.proposals.dashboard'))->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => 'user']))
            ->get(route('admin.proposals.dashboard'))->assertForbidden();
        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->patch(route('admin.proposals.update', $proposal), ['status' => 'rejected', 'review_notes' => ''])
            ->assertSessionHasErrors('review_notes');
        $this->assertDatabaseHas('public_product_proposals', ['id' => $proposal->id, 'status' => 'under_review']);
    }
}
