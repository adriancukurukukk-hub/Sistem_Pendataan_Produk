<?php

namespace Tests\Feature;

use App\Models\PublicProductProposal;
use App\Models\PublicProposalPeriod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPublicProposalManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_proposals_filters_can_be_combined_using_requested_budget_and_real_programs(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $today = now()->toDateString();
        $matchingProposal = PublicProductProposal::create([
            'number' => 'PRP-2026-000101', 'name' => 'Ayu Rahma', 'team_leader' => 'Ayu Rahma',
            'study_program' => 'Teknik Informatika', 'email' => 'ayu@example.test',
            'product_name' => 'Robot Edukasi', 'description' => 'Proposal robot.', 'status' => 'under_review',
        ]);
        $matchingProposal->items()->createMany([
            ['name' => 'Sensor', 'requested_amount' => 60000, 'description' => 'Sensor jarak'],
            ['name' => 'Kontroler', 'requested_amount' => 50000, 'description' => 'Papan kendali'],
        ]);
        $this->assertSame(110000.0, (float) $matchingProposal->items()->sum('requested_amount'));
        $this->assertContains($matchingProposal->id, DB::table('public_product_proposal_items')
            ->select('public_product_proposal_id')
            ->groupBy('public_product_proposal_id')
            ->havingRaw('SUM(requested_amount) >= ?', [100000])
            ->pluck('public_product_proposal_id')
            ->all());

        $wrongStatus = PublicProductProposal::create([
            'number' => 'PRP-2026-000102', 'name' => 'Budi Santoso', 'team_leader' => 'Budi Santoso',
            'study_program' => 'Teknik Informatika', 'email' => 'budi@example.test',
            'product_name' => 'Robot Edukasi Mini', 'description' => 'Proposal robot.', 'status' => 'pending',
        ]);
        $wrongStatus->items()->create(['name' => 'Sensor', 'requested_amount' => 110000, 'description' => 'Sensor jarak']);

        $wrongProgram = PublicProductProposal::create([
            'number' => 'PRP-2026-000103', 'name' => 'Citra Dewi', 'team_leader' => 'Citra Dewi',
            'study_program' => 'Sistem Informasi', 'email' => 'citra@example.test',
            'product_name' => 'Robot Edukasi Pro', 'description' => 'Proposal robot.', 'status' => 'under_review',
        ]);
        $wrongProgram->items()->create(['name' => 'Sensor', 'requested_amount' => 110000, 'description' => 'Sensor jarak']);

        $wrongBudget = PublicProductProposal::create([
            'number' => 'PRP-2026-000104', 'name' => 'Dian Putri', 'team_leader' => 'Dian Putri',
            'study_program' => 'Teknik Informatika', 'email' => 'dian@example.test',
            'product_name' => 'Robot Edukasi Hemat', 'description' => 'Proposal robot.', 'status' => 'under_review',
        ]);
        $wrongBudget->items()->create(['name' => 'Sensor', 'requested_amount' => 90000, 'description' => 'Sensor jarak']);

        DB::table('public_product_proposals')->where('id', $wrongProgram->id)->update(['created_at' => now()->subDays(10)]);

        foreach ([
            ['search' => 'PRP-2026-000101'],
            ['status' => 'under_review'],
            ['program' => 'Teknik Informatika'],
            ['from' => $today],
            ['to' => $today],
            ['budget_min' => 100000],
            ['budget_max' => 120000],
            ['sort' => 'budget_desc'],
        ] as $singleFilter) {
            $filterResponse = $this->actingAs($admin)->get(route('admin.proposals.index', $singleFilter));
            $filterResponse->assertOk()->assertSee('Robot Edukasi');
        }

        $this->actingAs($admin)
            ->get(route('admin.proposals.index', [
                'search' => 'PRP-2026-000101',
                'status' => 'under_review',
                'program' => 'Teknik Informatika',
                'from' => $today,
                'to' => $today,
                'budget_min' => 100000,
                'budget_max' => 120000,
                'sort' => 'budget_desc',
            ]))
            ->assertOk()
            ->assertSee('Robot Edukasi')
            ->assertDontSee('Robot Edukasi Mini')
            ->assertDontSee('Robot Edukasi Pro')
            ->assertDontSee('Robot Edukasi Hemat')
            ->assertSee('value="PRP-2026-000101"', false)
            ->assertSee('Menampilkan 1–1 dari 1 hasil', false);
    }

    public function test_all_proposals_searches_leader_email_and_product_and_validates_filter_ranges(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        PublicProductProposal::create([
            'number' => 'PRP-2026-000201', 'name' => 'Nadia Putri', 'team_leader' => 'Nadia Putri',
            'study_program' => 'Teknik Informatika', 'email' => 'nadia@example.test',
            'product_name' => 'Aplikasi Kampus', 'description' => 'Aplikasi pendukung kampus.', 'status' => 'pending',
        ]);
        $this->actingAs($admin);

        foreach (['Nadia Putri', 'nadia@example.test', 'Aplikasi Kampus'] as $searchTerm) {
            $this->get(route('admin.proposals.index', ['search' => $searchTerm]))
                ->assertOk()
                ->assertSee('Aplikasi Kampus');
        }

        $this->get(route('admin.proposals.index', ['search' => 'tidak-ada-hasil']))
            ->assertOk()
            ->assertSee('Belum ada pengajuan yang sesuai filter.')
            ->assertSee('Reset Filter');

        $this->get(route('admin.proposals.index'))
            ->assertOk()
            ->assertSee('Aplikasi Kampus');

        $this->from(route('admin.proposals.index'))
            ->get(route('admin.proposals.index', ['from' => now()->addDay()->toDateString(), 'to' => now()->toDateString()]))
            ->assertRedirect(route('admin.proposals.index'))
            ->assertSessionHasErrors(['from', 'to']);

        $this->from(route('admin.proposals.index'))
            ->get(route('admin.proposals.index', ['budget_min' => 200000, 'budget_max' => 100000]))
            ->assertRedirect(route('admin.proposals.index'))
            ->assertSessionHasErrors('budget_max');
    }

    public function test_all_proposals_supports_database_sorting_and_pagination_with_active_filters(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $products = [
            ['name' => 'Produk Z', 'amount' => 500000, 'created_at' => now()->subDays(3)],
            ['name' => 'Produk A', 'amount' => 100000, 'created_at' => now()->subDays(2)],
            ['name' => 'Produk M', 'amount' => 250000, 'created_at' => now()->subDay()],
        ];

        foreach ($products as $index => $product) {
            $proposal = PublicProductProposal::create([
                'number' => sprintf('PRP-2026-%06d', 300 + $index), 'name' => 'Ketua '.$product['name'],
                'team_leader' => 'Ketua '.$product['name'], 'study_program' => 'Teknik Informatika',
                'email' => 'ketua'.$index.'@example.test', 'product_name' => $product['name'],
                'description' => 'Proposal pengujian urutan.', 'status' => 'pending',
            ]);
            $proposal->items()->create(['name' => 'Komponen', 'requested_amount' => $product['amount'], 'description' => 'Komponen produk']);
            DB::table('public_product_proposals')->where('id', $proposal->id)->update(['created_at' => $product['created_at']]);
        }

        $this->actingAs($admin);
        $sortExpectations = [
            'product_asc' => ['Produk A', 'Produk M', 'Produk Z'],
            'product_desc' => ['Produk Z', 'Produk M', 'Produk A'],
            'budget_desc' => ['Produk Z', 'Produk M', 'Produk A'],
            'budget_asc' => ['Produk A', 'Produk M', 'Produk Z'],
            'oldest' => ['Produk Z', 'Produk A', 'Produk M'],
            'latest' => ['Produk M', 'Produk A', 'Produk Z'],
        ];

        foreach ($sortExpectations as $sort => $orderedProducts) {
            $content = $this->get(route('admin.proposals.index', ['sort' => $sort]))->assertOk()->getContent();
            $previousPosition = -1;
            foreach ($orderedProducts as $productName) {
                $position = strpos($content, $productName);
                $this->assertNotFalse($position);
                $this->assertGreaterThan($previousPosition, $position, $sort.' harus mengurutkan '.$productName.' pada posisi yang benar.');
                $previousPosition = $position;
            }
        }

        for ($index = 1; $index <= 16; $index++) {
            PublicProductProposal::create([
                'number' => sprintf('PRP-2026-%06d', 400 + $index), 'name' => 'Ketua Batch '.$index,
                'team_leader' => 'Ketua Batch '.$index, 'study_program' => 'Sistem Informasi',
                'email' => 'batch'.$index.'@example.test', 'product_name' => sprintf('Produk Batch %02d', $index),
                'description' => 'Proposal untuk pengujian pagination.', 'status' => 'pending',
            ]);
        }

        $this->get(route('admin.proposals.index', ['search' => 'Batch']))
            ->assertOk()
            ->assertSee('Menampilkan 1–15 dari 16 hasil', false)
            ->assertSee('page=2', false)
            ->assertSee('search=Batch', false);

        $this->get(route('admin.proposals.index', ['search' => 'Batch', 'page' => 2]))
            ->assertOk()
            ->assertSee('Menampilkan 16–16 dari 16 hasil', false);
    }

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

    public function test_admin_can_save_a_schedule_with_start_and_end_dates_in_the_selected_month(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $month = '2026-12';
        $startsAt = now()->setDate(2026, 12, 17)->setTime(10, 0);
        $endsAt = now()->setDate(2026, 12, 31)->setTime(10, 0);

        $this->actingAs($admin)
            ->put(route('admin.proposals.periods.save'), [
                'month' => $month,
                'starts_at' => $startsAt->format('Y-m-d\\TH:i'),
                'ends_at' => $endsAt->format('Y-m-d\\TH:i'),
                'is_unlimited' => 0,
                'quota' => 10,
                'is_open' => 1,
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('public_proposal_periods', [
            'month' => $month,
            'quota' => 10,
            'is_open' => true,
            'is_unlimited' => false,
        ]);
    }

    public function test_landing_page_opens_a_jakarta_schedule_when_its_start_time_has_passed(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-17 10:52:00', 'Asia/Jakarta'));

        try {
            PublicProposalPeriod::query()->create([
                'month' => '2026-12',
                'quota' => 3,
                'is_open' => true,
                'starts_at' => Carbon::parse('2026-12-17 10:00:00', 'Asia/Jakarta'),
                'ends_at' => Carbon::parse('2026-12-31 10:00:00', 'Asia/Jakarta'),
            ]);

            $this->get(route('public.home'))
                ->assertOk()
                ->assertSee('PENGAJUAN DIBUKA')
                ->assertSee('Pengajuan Desember 2026 sedang dibuka')
                ->assertSee('i-calendar-check');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_edit_period_link_loads_the_selected_period_into_the_schedule_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        PublicProposalPeriod::query()->create([
            'month' => '2026-12',
            'quota' => 5,
            'is_open' => true,
            'starts_at' => Carbon::parse('2026-12-17 10:00:00', 'Asia/Jakarta'),
            'ends_at' => Carbon::parse('2026-12-31 10:00:00', 'Asia/Jakarta'),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.proposals.periods', ['year' => 2026, 'month' => '2026-12']))
            ->assertOk()
            ->assertSee('value="2026-12"', false)
            ->assertSee('value="2026-12-17T10:00"', false)
            ->assertSee('value="2026-12-31T10:00"', false)
            ->assertSee('value="5"', false)
            ->assertSee('month=2026-12#schedule-form', false);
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
