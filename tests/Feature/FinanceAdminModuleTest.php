<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FinanceAdminModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_record_income_direct_expense_and_read_the_cash_summary(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $this->putJson('/api/finance/admin/opening-balance', ['opening_balance' => 1000])->assertOk();
        $this->putJson('/api/finance/admin/budget', ['year' => 2026, 'total_amount' => 10000])->assertOk();
        $this->putJson('/api/finance/admin/budget/2026/months/12', ['amount' => 5000])->assertOk();
        $this->postJson('/api/finance/admin/incomes', [
            'income_date' => '2026-12-12', 'source_name' => 'Hibah kampus', 'category' => 'Hibah', 'amount' => 5000,
        ])->assertCreated();

        $this->post('/api/finance/admin/expenses', [
            'source' => 'direct', 'category' => 'Operasional', 'product_name' => 'Laboratorium AI',
            'item_name' => 'Kabel data', 'description' => 'Kabel untuk perangkat uji', 'quantity' => 2,
            'unit_price' => 500, 'expense_date' => '2026-12-12', 'receipt' => UploadedFile::fake()->create('nota.pdf', 50, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertCreated()->assertJsonPath('data.source', 'direct');

        $this->getJson('/api/finance/admin/workspace?year=2026')->assertOk()
            ->assertJsonPath('data.summary.cash_balance', 5000)
            ->assertJsonPath('data.summary.income', 5000)
            ->assertJsonPath('data.summary.expense', 1000);
        $this->getJson('/api/finance/admin/transactions?year=2026&type=expense&category=Operasional&search=Kabel')->assertOk()->assertJsonCount(1, 'data');
        $this->get('/api/finance/admin/export?year=2026')->assertDownload('laporan-keuangan-2026.csv');
        $this->get('/api/finance/admin/export?year=2026&format=pdf')->assertDownload('laporan-keuangan-2026.pdf');
    }

    public function test_expenses_cannot_exceed_available_cash_and_finance_admin_endpoints_are_restricted(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->actingAs($user);
        $this->getJson('/api/finance/admin/workspace?year=2026')->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);
        $this->putJson('/api/finance/admin/opening-balance', ['opening_balance' => 100])->assertOk();
        $this->putJson('/api/finance/admin/budget', ['year' => 2026, 'total_amount' => 1000])->assertOk();
        $this->putJson('/api/finance/admin/budget/2026/months/12', ['amount' => 1000])->assertOk();
        $this->post('/api/finance/admin/expenses', [
            'source' => 'direct', 'category' => 'Operasional', 'product_name' => 'Kegiatan uji',
            'item_name' => 'Perangkat', 'description' => 'Pengeluaran uji', 'quantity' => 1,
            'unit_price' => 101, 'expense_date' => '2026-12-12', 'receipt' => UploadedFile::fake()->create('nota.pdf', 50, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertUnprocessable()->assertJsonValidationErrors('unit_price');
    }
}
