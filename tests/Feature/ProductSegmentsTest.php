<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSegmentsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_dashboard_summarizes_products(): void
    {
        $this->getJson('/api/dashboard')->assertOk()
            ->assertJsonPath('data.total', 0)->assertJsonCount(7, 'data.by_status')->assertJsonCount(0, 'data.recent');

        $this->seedProducts();

        $this->getJson('/api/dashboard')->assertOk()
            ->assertJsonPath('data.total', 3)
            ->assertJsonPath('data.hardware', 1)
            ->assertJsonPath('data.software', 2)
            ->assertJsonPath('data.in_development', 2)
            ->assertJsonPath('data.by_status.Prototipe', 1)
            ->assertJsonPath('data.by_status.Selesai', 1)
            ->assertJsonPath('data.by_status.Konsep', 0)
            ->assertJsonCount(3, 'data.recent')
            ->assertJsonPath('data.recent.0.name', 'Aplikasi');
    }

    public function test_dashboard_summary_is_not_available_to_guests(): void
    {
        $this->app['auth']->forgetGuards();

        $this->getJson('/api/dashboard')->assertUnauthorized();
    }

    public function test_products_can_be_filtered_by_type_and_development_state(): void
    {
        $this->seedProducts();

        $this->getJson('/api/products?product_type=hardware')->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson('/api/products?product_type=software')->assertOk()->assertJsonPath('meta.total', 2);
        $this->getJson('/api/products?in_development=1')->assertOk()->assertJsonPath('meta.total', 2);
        $this->getJson('/api/products?in_development=1&product_type=software')->assertOk()->assertJsonPath('meta.total', 1);
        $this->getJson('/api/products?development_status=Prototipe')->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonPath('data.0.development_status', 'Prototipe');
        $this->getJson('/api/products?product_type=other')->assertUnprocessable()->assertJsonValidationErrors('product_type');
    }

    private function seedProducts(): void
    {
        foreach ([
            ['Sensor', 'Perangkat/Robot', 'Prototipe'],
            ['Portal', 'Web', 'Selesai'],
            ['Aplikasi', 'Mobile', 'Uji Coba'],
        ] as [$name, $form, $status]) {
            $this->postJson('/api/products', [
                'name' => $name,
                'technology_category' => 'AI',
                'product_form' => $form,
                'development_status' => $status,
                'haki_status' => 'Belum Diajukan',
            ])->assertCreated();
        }
    }
}
