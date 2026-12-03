<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProductPagesTest extends TestCase
{
    public function test_dashboard_is_the_home_page_and_main_sections_have_separate_routes(): void
    {
        $this->get('/')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk()->assertSee('data-page="dashboard"', false);
        $this->get('/products')->assertOk()->assertSee('data-page="products"', false);
        $this->get('/categories')->assertOk()->assertSee('data-page="categories"', false);
    }

    public function test_product_creation_editing_and_details_have_dedicated_pages(): void
    {
        $this->get('/products/create')
            ->assertOk()
            ->assertSee('data-page="products"', false)
            ->assertSee('data-mode="create"', false);

        $this->get('/products/42/edit')
            ->assertOk()
            ->assertSee('data-mode="edit"', false)
            ->assertSee('data-product-id="42"', false);

        $this->get('/products/42')
            ->assertOk()
            ->assertSee('data-page="product-detail"', false)
            ->assertSee('data-product-id="42"', false);
    }
}
