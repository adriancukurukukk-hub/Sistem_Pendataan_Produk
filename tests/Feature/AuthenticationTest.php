<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_view_the_dashboard_and_product_details_but_not_management_pages(): void
    {
        $this->get(route('pages.dashboard'))->assertOk();
        $this->getJson('/api/dashboard')->assertOk();
        $this->getJson('/api/products')->assertOk();
        $this->get(route('pages.products'))->assertRedirect(route('login'));
        $this->get(route('pages.categories'))->assertRedirect(route('login'));
        $this->getJson('/api/categories')->assertUnauthorized();
        $this->postJson('/api/categories', ['name' => 'Private'])->assertUnauthorized();
    }

    public function test_registration_creates_a_hashed_password_and_authenticates_the_user(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Ayu Rahma',
            'email' => 'ayu@example.test',
            'password' => 'a-strong-password',
            'password_confirmation' => 'a-strong-password',
        ])->assertRedirect(route('pages.dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'ayu@example.test']);
        $this->assertTrue(Hash::check('a-strong-password', User::where('email', 'ayu@example.test')->firstOrFail()->password));
        $this->get(route('pages.products'))->assertOk();
    }

    public function test_login_redirects_to_the_requested_management_page_and_logout_clears_the_session(): void
    {
        $user = User::factory()->create(['password' => 'a-strong-password']);

        $this->get(route('pages.products'))->assertRedirect(route('login'));
        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'a-strong-password',
        ])->assertRedirect(route('pages.products'));

        $this->assertAuthenticatedAs($user);
        Auth::forgetGuards();
        $this->getJson('/api/categories')->assertOk()->assertJsonPath('meta.total', 5);
        $this->post(route('logout'))->assertRedirect(route('pages.dashboard'));
        $this->assertGuest();
        $this->get(route('pages.products'))->assertRedirect(route('login'));
    }
}