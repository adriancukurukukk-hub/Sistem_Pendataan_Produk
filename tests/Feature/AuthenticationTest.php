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
        $user = User::where('email', 'ayu@example.test')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('a-strong-password', $user->password));
        $this->get(route('pages.products'))->assertForbidden();

        $this->post(route('logout'))->assertRedirect(route('pages.dashboard'));
        $this->post(route('login.store'), [
            'email' => 'ayu@example.test',
            'password' => 'a-strong-password',
        ])->assertRedirect(route('pages.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registered_user_can_login_and_logout_without_admin_access(): void
    {
        $user = User::factory()->create(['password' => 'a-strong-password']);

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'a-strong-password',
        ])->assertRedirect(route('pages.dashboard'));

        $this->assertAuthenticatedAs($user);
        Auth::forgetGuards();
        $this->getJson('/api/categories')->assertForbidden();
        $this->post(route('logout'))->assertRedirect(route('pages.dashboard'));
        $this->assertGuest();
        $this->get(route('pages.products'))->assertRedirect(route('login'));
    }

    public function test_unknown_login_account_is_rejected_without_creating_a_user(): void
    {
        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'unknown@example.test',
            'password' => 'a-strong-password',
        ])->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('users', ['email' => 'unknown@example.test']);
    }

    public function test_configured_admin_can_login_using_a_hashed_database_password(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $adminEmail = strtolower((string) config('auth.admin.email'));
        $adminPassword = (string) config('auth.admin.password');
        $admin = User::where('email', $adminEmail)->firstOrFail();

        $this->post(route('login.store'), [
            'email' => $adminEmail,
            'password' => $adminPassword,
        ])->assertRedirect(route('pages.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertTrue(Hash::check($adminPassword, $admin->fresh()->password));
        $this->get(route('pages.products'))->assertOk();
    }

    public function test_login_and_register_are_full_pages_without_popups(): void
    {
        $this->get(route('pages.dashboard'))->assertOk()
            ->assertSee('href="'.route('login').'"', false)
            ->assertSee('href="'.route('register').'"', false)
            ->assertDontSee('authPopup', false)
            ->assertDontSee('<iframe title="Form masuk atau daftar"', false);

        $this->get(route('login'))->assertOk()
            ->assertSee('action="'.route('login.store').'"', false)
            ->assertDontSee('action="'.route('register.store').'"', false);

        $this->get(route('register'))->assertOk()
            ->assertSee('action="'.route('register.store').'"', false)
            ->assertDontSee('action="'.route('login.store').'"', false);
    }

    public function test_admin_email_cannot_be_claimed_with_another_password(): void
    {
        config(['auth.admin.email' => 'admin@test.local', 'auth.admin.password' => 'rahasia12345']);

        $this->post(route('register.store'), [
            'name' => 'Penyusup',
            'email' => 'ADMIN@test.local',
            'password' => 'password-lain',
            'password_confirmation' => 'password-lain',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'admin@test.local']);
    }

    public function test_too_many_login_attempts_return_to_the_form(): void
    {
        foreach (range(1, 7) as $attempt) {
            $response = $this->post(route('login.store'), ['email' => 'x@test.local', 'password' => 'salah']);
        }

        $response->assertRedirect(route('login'))->assertSessionHasErrors('email');
    }
}
