<?php

namespace Tests\Feature;

use App\Mail\PublicProductProposalReceived;
use App\Mail\PublicProductProposalStatusUpdated;
use App\Models\PublicProductProposal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicProductProposalTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_send_a_proposal_without_an_account_and_admin_is_notified(): void
    {
        config(['auth.admin.email' => 'admin@example.test']);
        Mail::fake();
        Storage::fake('local');

        $this->from(route('public.home').'#pengajuan')->post(route('public.proposals.store'), [
            'email' => 'ayu@example.test',
            'team_leader' => 'Ayu Rahma',
            'team_members' => 'Ayu Rahma, Budi Santoso',
            'study_program' => 'Teknik Informatika',
            'semester' => 6,
            'product_name' => 'Robot Edukasi',
            'description' => 'Robot untuk membantu pembelajaran dasar robotika.',
            'attachment' => UploadedFile::fake()->create('proposal.pdf', 20, 'application/pdf'),
        ])->assertRedirect(route('public.home').'#pengajuan')
            ->assertSessionHas('success');

        $proposal = PublicProductProposal::query()->firstOrFail();
        $this->assertSame('pending', $proposal->status);
        $this->assertGuest();
        Mail::assertSent(PublicProductProposalReceived::class, fn (PublicProductProposalReceived $mail): bool => $mail->proposal->is($proposal));
    }

    public function test_proposal_pdf_is_stored_privately(): void
    {
        Storage::fake('local');

        $this->post(route('public.proposals.store'), [
            'email' => 'ayu@example.test',
            'team_leader' => 'Ayu Rahma',
            'team_members' => 'Ayu Rahma, Budi Santoso',
            'study_program' => 'Teknik Informatika',
            'semester' => 6,
            'product_name' => 'Robot Edukasi',
            'description' => 'Deskripsi produk yang cukup untuk dikirim.',
            'attachment' => UploadedFile::fake()->create('proposal.pdf', 20, 'application/pdf'),
        ])->assertRedirect(route('public.home').'#pengajuan');

        $proposal = PublicProductProposal::query()->firstOrFail();
        Storage::disk('local')->assertExists($proposal->attachment_path);
    }

    public function test_admin_can_view_review_and_delete_submissions_while_guests_cannot_open_admin_routes(): void
    {
        Mail::fake();
        $proposal = PublicProductProposal::create([
            'name' => 'Ayu Rahma',
            'team_leader' => 'Ayu Rahma',
            'team_members' => 'Ayu Rahma, Budi Santoso',
            'study_program' => 'Teknik Informatika',
            'semester' => 6,
            'email' => 'ayu@example.test',
            'product_name' => 'Robot Edukasi',
            'description' => 'Deskripsi produk.',
            'status' => 'pending',
        ]);

        $this->get(route('admin.proposals.index'))->assertRedirect('/login');
        $this->get(route('admin.proposals.show', $proposal))->assertRedirect('/login');

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $this->get(route('admin.proposals.index'))->assertOk()->assertSee('Robot Edukasi');
        $this->get(route('admin.proposals.show', $proposal))->assertOk()->assertSee('Ayu Rahma');
        $this->patch(route('admin.proposals.update', $proposal), [
            'status' => 'accepted',
            'review_notes' => 'Proposal memenuhi kriteria program.',
            'approved_budget' => 2500000,
        ])
            ->assertSessionHas('success');
        $this->assertDatabaseHas('public_product_proposals', [
            'id' => $proposal->id,
            'status' => 'accepted',
            'reviewed_by' => $admin->id,
            'review_notes' => 'Proposal memenuhi kriteria program.',
            'approved_budget' => 2500000,
        ]);
        Mail::assertSent(PublicProductProposalStatusUpdated::class);
        $this->delete(route('admin.proposals.destroy', $proposal))->assertRedirect(route('admin.proposals.index'));
        $this->assertDatabaseMissing('public_product_proposals', ['id' => $proposal->id]);
    }

    public function test_proposal_requires_a_valid_pdf_file(): void
    {
        $this->from(route('public.home').'#pengajuan')->post(route('public.proposals.store'), [
            'email' => 'ayu@example.test',
            'team_leader' => 'Ayu Rahma',
            'team_members' => 'Ayu Rahma',
            'study_program' => 'Teknik Informatika',
            'semester' => 6,
            'product_name' => 'Robot Edukasi',
            'description' => 'Deskripsi produk.',
        ])->assertRedirect(route('public.home').'#pengajuan')
            ->assertSessionHasErrors('attachment');

        $this->assertDatabaseCount('public_product_proposals', 0);
    }

    public function test_landing_page_contains_the_three_required_stages_and_proposal_form(): void
    {
        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('id="tahapan"', false)
            ->assertSee('id="pengajuan"', false)
            ->assertSee('Upload Proposal Produk')
            ->assertSee('Proses Seleksi Administrator')
            ->assertSee('Hasil Pengajuan & Pencairan Anggaran', false)
            ->assertSee('Semester 14')
            ->assertSee('accept=".pdf,application/pdf"', false)
            ->assertSee('images/products/pinky-bot.jpeg')
            ->assertSee('images/products/robotic-angklung.jpeg')
            ->assertSee('images/products/mr-great.jpeg');
    }
}
