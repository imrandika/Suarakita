<?php

namespace Tests\Feature;

use App\Models\Pemilih;
use App\Models\PeriodePemilihan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UnifiedAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_with_email_and_is_redirected_to_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => 'panitia@pemira.ac.id',
            'password' => Hash::make('PasswordPanitia123!'),
            'role' => 'admin',
        ]);

        $response = $this->post(route('login.store'), [
            'login' => $admin->email,
            'password' => 'PasswordPanitia123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'web');
    }

    public function test_admin_can_register_via_register_admin_page(): void
    {
        $response = $this->post(route('admin.register.store'), [
            'name' => 'Panitia Baru',
            'email' => 'baru@suarakita.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'email' => 'baru@suarakita.test',
            'role' => 'admin',
        ]);
    }

    public function test_non_admin_user_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create([
            'email' => 'viewer@pemira.ac.id',
            'password' => Hash::make('Secret12345!'),
            'role' => 'viewer',
        ]);

        $this->actingAs($user, 'web')
            ->get(route('admin.quick-count'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('login');
    }

    public function test_pemilih_can_login_with_nik_when_periode_is_active(): void
    {
        $periode = PeriodePemilihan::create([
            'nama_periode' => 'Pemilihan Lurah 2026',
            'status' => 'aktif',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->addDays(7)->toDateString(),
        ]);

        $pemilih = Pemilih::create([
            'id_periode' => $periode->id_periode,
            'nik' => '3201010101010001',
            'nama_lengkap' => 'Andi Saputra',
            'alamat' => 'Jl. Merdeka No. 10',
            'rt_rw' => '001/002',
            'status_pilih' => 'belum',
        ]);

        $response = $this->post(route('login.store'), [
            'login' => '3201010101010001',
        ]);

        $response->assertRedirect(route('beranda'));
        $this->assertAuthenticatedAs($pemilih, 'pemilih');
    }

    public function test_pemilih_login_fails_when_no_active_periode_exists(): void
    {
        $response = $this->post(route('login.store'), [
            'login' => '3201010101010001',
        ]);

        $response->assertSessionHasErrors('login');
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        PeriodePemilihan::create([
            'nama_periode' => 'Pemilihan Lurah 2026',
            'status' => 'aktif',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->addDays(7)->toDateString(),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'login' => '9999999999999999',
            ])->assertSessionHasErrors('login');
        }

        $response = $this->post(route('login.store'), [
            'login' => '9999999999999999',
        ]);

        $response->assertSessionHasErrors('login');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            session('errors')->first('login')
        );
    }

    public function test_logout_clears_authentication_and_redirects_to_login(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'web')
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest('web');
    }
}
