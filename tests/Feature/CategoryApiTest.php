<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    public function test_default_categories_are_listed_alphabetically_with_product_counts(): void
    {
        $this->postJson('/api/products', $this->product(['technology_category' => 'IoT']))->assertCreated();
        $this->postJson('/api/products', $this->product(['technology_category' => 'IoT']))->assertCreated();

        $response = $this->getJson('/api/categories?per_page=100')->assertOk()->assertJsonPath('meta.total', 5);
        $data = collect($response->json('data'));

        $this->assertSame(['AI', 'AIoT', 'IoT', 'Machine Learning', 'Robotika'], $data->pluck('name')->all());
        $this->assertSame(2, $data->firstWhere('name', 'IoT')['products_count']);
        $this->assertSame(0, $data->firstWhere('name', 'AI')['products_count']);
    }

    public function test_categories_can_be_created_shown_updated_searched_and_deleted(): void
    {
        $id = $this->postJson('/api/categories', ['name' => 'Computer Vision', 'description' => 'Pengolahan citra.'])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Computer Vision')
            ->assertJsonPath('data.products_count', 0)
            ->json('data.id');

        $this->getJson("/api/categories/{$id}")->assertOk()->assertJsonPath('data.description', 'Pengolahan citra.');
        $this->getJson('/api/categories?search=citra')->assertOk()->assertJsonPath('meta.total', 1)->assertJsonPath('data.0.id', $id);
        $this->patchJson("/api/categories/{$id}", ['description' => null])
            ->assertOk()->assertJsonPath('data.description', null)->assertJsonPath('data.name', 'Computer Vision');

        $this->deleteJson("/api/categories/{$id}")->assertNoContent();
        $this->getJson("/api/categories/{$id}")->assertNotFound();
    }

    public function test_category_validation_returns_indonesian_messages(): void
    {
        $this->postJson('/api/categories', [])->assertUnprocessable()
            ->assertJsonPath('errors.name.0', 'Nama kategori wajib diisi.');
        $this->postJson('/api/categories', ['name' => 'AI'])->assertUnprocessable()
            ->assertJsonPath('errors.name.0', 'Nama kategori sudah digunakan.');

        $id = Category::query()->where('name', 'AI')->value('id');
        $this->patchJson("/api/categories/{$id}", ['name' => 'AI', 'description' => 'Tetap boleh.'])->assertOk();
        $this->patchJson("/api/categories/{$id}", ['name' => 'IoT'])->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->get('/api/categories?per_page=101')->assertUnprocessable()->assertJsonValidationErrors('per_page');
    }

    public function test_renaming_moves_products_and_deleting_a_used_category_is_refused(): void
    {
        $productId = $this->postJson('/api/products', $this->product(['technology_category' => 'AI']))
            ->assertCreated()->json('data.id');
        $category = Category::query()->where('name', 'AI')->firstOrFail();

        $this->patchJson("/api/categories/{$category->id}", ['name' => 'Kecerdasan Buatan'])
            ->assertOk()->assertJsonPath('data.products_count', 1);
        $this->getJson("/api/products/{$productId}")->assertJsonPath('data.technology_category', 'Kecerdasan Buatan');

        $this->deleteJson("/api/categories/{$category->id}")->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        $this->deleteJson("/api/products/{$productId}")->assertNoContent();
        $this->deleteJson("/api/categories/{$category->id}")->assertNoContent();
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_products_must_use_an_existing_category(): void
    {
        $this->postJson('/api/products', $this->product(['technology_category' => 'Tidak Ada']))
            ->assertUnprocessable()->assertJsonValidationErrors('technology_category');
        $this->getJson('/api/products?technology_category=Tidak%20Ada')
            ->assertUnprocessable()->assertJsonValidationErrors('technology_category');

        $this->postJson('/api/categories', ['name' => 'Computer Vision'])->assertCreated();
        $this->postJson('/api/products', $this->product(['technology_category' => 'Computer Vision']))->assertCreated();
        $this->getJson('/api/products?technology_category=Computer%20Vision')->assertOk()->assertJsonPath('meta.total', 1);
    }

    private function product(array $overrides = []): array
    {
        return array_replace([
            'name' => 'Produk AI Center',
            'technology_category' => 'AI',
            'product_form' => 'Web',
            'development_status' => 'Konsep',
            'haki_status' => 'Belum Diajukan',
        ], $overrides);
    }
}
