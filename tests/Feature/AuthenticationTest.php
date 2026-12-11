<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_has_no_visitor_login_or_registration_controls(): void
    {
        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('IDE GILA,')
            ->assertSee('MR. GREAT')
            ->assertSee('PINKY BOT')
            ->assertSee('ROBOTIC ANGKLUNG')
            ->assertSee('name="attachment"', false)
            ->assertDontSee('Daftar', false)
            ->assertDontSee('Masuk', false);

        $this->get('/login')->assertRedirect('/admin/login');
        $this->get('/register')->assertNotFound();
        $this->get(route('public.proposals.create'))->assertRedirect(route('public.home').'#pengajuan');
    }

    public function test_admin_login_page_is_separate_and_only_administrator_can_login(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'a-strong-password',
            'role' => 'admin',
        ]);

        $this->get(route('admin.login'))->assertOk()->assertSee('Login administrator');
        $this->post(route('admin.login.store'), [
            'email' => $admin->email,
            'password' => 'a-strong-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertTrue(Hash::check('a-strong-password', $admin->fresh()->password));
        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.login'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_non_admin_cannot_sign_in_through_admin_login(): void
    {
        $user = User::factory()->create(['password' => 'a-strong-password', 'role' => 'user']);

        $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'a-strong-password',
        ])->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->actingAs($user)->get(route('admin.proposals.index'))->assertForbidden();
    }
}
