<?php

namespace Tests\Feature;

use App\Models\Pemilih;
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

    public function test_pemilih_who_has_not_voted_is_redirected_to_voting_index_on_login(): void
    {
        $pemilih = Pemilih::create([
            'nim' => '220101001',
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi@mahasiswa.ac.id',
            'password' => 'Password123!',
            'status_memilih' => false,
        ]);

        $response = $this->post(route('login.store'), [
            'login' => '220101001',
            'password' => 'Password123!',
        ]);

        $response->assertRedirect(route('voting.index'));
        $this->assertAuthenticatedAs($pemilih, 'pemilih');
    }

    public function test_pemilih_who_has_already_voted_is_redirected_to_voting_selesai_on_login(): void
    {
        $pemilih = Pemilih::create([
            'nim' => '220101002',
            'nama_lengkap' => 'Siti Aminah',
            'email' => 'siti@mahasiswa.ac.id',
            'password' => 'Password123!',
            'status_memilih' => true,
            'waktu_memilih' => now(),
        ]);

        $response = $this->post(route('login.store'), [
            'login' => '220101002',
            'password' => 'Password123!',
        ]);

        $response->assertRedirect(route('voting.selesai'));
        $this->assertAuthenticatedAs($pemilih, 'pemilih');
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'login' => '999999999',
                'password' => 'salah-password',
            ])->assertSessionHasErrors('login');
        }

        $response = $this->post(route('login.store'), [
            'login' => '999999999',
            'password' => 'salah-password',
        ]);

        $response->assertSessionHasErrors('login');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login',
            session('errors')->first('login')
        );
    }

    public function test_logout_clears_authentication_and_redirects_home(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin, 'web')
            ->post(route('logout'))
            ->assertRedirect(route('home'));

        $this->assertGuest('web');
    }
}
