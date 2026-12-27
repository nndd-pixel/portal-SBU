<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_visiting_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_login_page_renders_and_public_registration_is_unavailable(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke Panel Admin')
            ->assertSee('Tidak ada pendaftaran publik');

        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Pengguna Baru',
            'email' => 'baru@portal.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertNotFound();
    }

    public function test_active_admin_can_login_and_reach_dashboard(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@portal.test',
            'password' => 'rahasia-admin',
        ]);

        $this->post(route('login.store'), [
            'email' => 'ADMIN@portal.test',
            'password' => 'rahasia-admin',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Selamat datang')
            ->assertSee('Ringkasan Konten');
    }

    public function test_authenticated_user_visiting_login_is_redirected_to_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_editor_can_login_and_see_editor_dashboard(): void
    {
        $editor = User::factory()->editor()->create([
            'email' => 'editor@portal.test',
            'password' => 'rahasia-editor',
        ]);

        $this->post(route('login.store'), [
            'email' => 'editor@portal.test',
            'password' => 'rahasia-editor',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($editor);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Ringkasan Berita &amp; Pengumuman', false)
            ->assertDontSee('Ringkasan Konten');
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'pengguna@portal.test',
            'password' => 'kata-sandi-benar',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'pengguna@portal.test',
                'password' => 'kata-sandi-salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->inactive()->create([
            'email' => 'nonaktif@portal.test',
            'password' => 'kata-sandi-benar',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'nonaktif@portal.test',
                'password' => 'kata-sandi-benar',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        $email = 'throttle@portal.test';

        User::factory()->create([
            'email' => $email,
            'password' => 'kata-sandi-benar',
        ]);

        RateLimiter::clear($email.'|127.0.0.1');

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('login'))
                ->post(route('login.store'), [
                    'email' => $email,
                    'password' => 'kata-sandi-salah',
                ])
                ->assertRedirect(route('login'))
                ->assertSessionHasErrors([
                    'email' => 'Email atau kata sandi yang Anda masukkan salah.',
                ]);
        }

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => $email,
                'password' => 'kata-sandi-benar',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            (string) session('errors')->first('email'),
        );
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_deactivated_user_is_logged_out_on_next_admin_request(): void
    {
        $editor = User::factory()->editor()->create(['is_active' => true]);

        $this->actingAs($editor);

        $editor->update(['is_active' => false]);

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
