<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_available_for_guests(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Panel Admin Fakultas Teknik')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('_token', false);
    }

    public function test_admin_can_login_with_env_credentials_and_logout(): void
    {
        $this->seed(AdminUserSeeder::class);

        $response = $this->post(route('login'), [
            'email' => config('portal.admin_email'),
            'password' => config('portal.admin_password'),
            'remember' => true,
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs(User::where('email', config('portal.admin_email'))->firstOrFail());

        $this->get(route('admin.dashboard'))->assertOk();

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $this->seed(AdminUserSeeder::class);

        $this->from(route('login'))
            ->post(route('login'), [
                'email' => config('portal.admin_email'),
                'password' => 'kata-sandi-salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_validates_input(): void
    {
        $this->post(route('login'), [
            'email' => 'bukan-email',
            'password' => '',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $this->seed(AdminUserSeeder::class);

        $payload = [
            'email' => config('portal.admin_email'),
            'password' => 'salah',
        ];

        for ($i = 0; $i < 5; $i++) {
            $this->from(route('login'))
                ->post(route('login'), $payload)
                ->assertRedirect(route('login'))
                ->assertSessionHasErrors('email');
        }

        $this->post(route('login'), $payload)->assertStatus(429);
        $this->assertGuest();
    }

    public function test_guests_cannot_access_admin_pages(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_editor_gets_403_on_user_management(): void
    {
        $editor = User::factory()->editor()->create([
            'password' => Hash::make('rahasia-editor'),
        ]);

        $this->actingAs($editor)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee(route('admin.users.index'), false);
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($admin->name);
    }

    public function test_there_is_no_public_registration(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Publik',
            'email' => 'publik@example.com',
            'password' => 'password',
        ])->assertNotFound();
    }

    public function test_footer_link_switches_between_guest_and_authenticated_user(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Login Admin')
            ->assertSee('href="'.route('login').'"', false)
            ->assertDontSee('>Dashboard</a>', false);

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('href="'.route('admin.dashboard').'"', false)
            ->assertDontSee('Login Admin');
    }

    public function test_authenticated_user_opening_login_page_is_redirected_to_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_layout_has_lihat_website_link_to_home(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Lihat Website')
            ->assertSee('href="'.route('home').'"', false);
    }
}
