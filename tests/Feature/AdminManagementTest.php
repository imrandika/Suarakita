<?php

namespace Tests\Feature;

use App\Models\Kandidat;
use App\Models\Pemilih;
use App\Models\PeriodePemilihan;
use App\Models\Suara;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_create_and_toggle_periode_and_logs_audit(): void
    {
        $admin = $this->createAdmin();

        $periodeLama = PeriodePemilihan::create([
            'nama_kegiatan' => 'Pemira 2025',
            'waktu_mulai' => now()->subDays(10),
            'waktu_selesai' => now()->subDays(9),
            'status_aktif' => true,
        ]);

        $this->actingAs($admin, 'web')
            ->post(route('admin.periode.store'), [
                'nama_kegiatan' => 'Pemira 2026',
                'waktu_mulai' => now()->addDay()->toDateTimeString(),
                'waktu_selesai' => now()->addDays(2)->toDateTimeString(),
                'status_aktif' => true,
            ])
            ->assertRedirect();

        $this->assertFalse($periodeLama->fresh()->status_aktif);
        $this->assertDatabaseHas('periode_pemilihan', [
            'nama_kegiatan' => 'Pemira 2026',
            'status_aktif' => true,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'aksi' => 'CREATE',
            'modul' => 'PERIODE',
        ]);

        $this->actingAs($admin, 'web')
            ->patch(route('admin.periode.toggle', $periodeLama))
            ->assertRedirect();

        $this->assertTrue($periodeLama->fresh()->status_aktif);
    }

    public function test_admin_can_manage_kandidat_and_delete_is_blocked_if_has_suara(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $periode = PeriodePemilihan::create([
            'nama_kegiatan' => 'Pemira 2026',
            'waktu_mulai' => now()->subHour(),
            'waktu_selesai' => now()->addHour(),
            'status_aktif' => true,
        ]);

        $this->actingAs($admin, 'web')
            ->post(route('admin.kandidat.store'), [
                'periode_id' => $periode->id,
                'nomor_urut' => 1,
                'nama_ketua' => 'Ketua A',
                'nama_wakil' => 'Wakil A',
                'visi' => 'Visi A',
                'misi' => 'Misi A',
                'foto' => UploadedFile::fake()->image('paslon1.jpg'),
            ])
            ->assertRedirect();

        $kandidat = Kandidat::firstOrFail();
        Storage::disk('public')->assertExists($kandidat->foto);

        Suara::create([
            'periode_id' => $periode->id,
            'kandidat_id' => $kandidat->id,
        ]);

        $this->actingAs($admin, 'web')
            ->delete(route('admin.kandidat.destroy', $kandidat))
            ->assertSessionHasErrors('kandidat');

        $this->assertDatabaseHas('kandidat', ['id' => $kandidat->id]);
    }

    public function test_admin_cannot_add_or_delete_pemilih_after_election_started(): void
    {
        $admin = $this->createAdmin();

        $periode = PeriodePemilihan::create([
            'nama_kegiatan' => 'Pemira Berlangsung',
            'waktu_mulai' => now()->subMinutes(30),
            'waktu_selesai' => now()->addHours(2),
            'status_aktif' => true,
        ]);

        $pemilih = Pemilih::create([
            'periode_id' => $periode->id,
            'nim' => '220101050',
            'nama_lengkap' => 'Terdaftar Awal',
            'email' => 'awal@mahasiswa.ac.id',
            'password' => 'Password123!',
        ]);

        $this->actingAs($admin, 'web')
            ->post(route('admin.pemilih.store'), [
                'nim' => '220101051',
                'nama_lengkap' => 'Sisipan',
                'email' => 'sisipan@mahasiswa.ac.id',
                'password' => 'Password123!',
            ])
            ->assertSessionHasErrors('dpt');

        $this->actingAs($admin, 'web')
            ->delete(route('admin.pemilih.destroy', $pemilih))
            ->assertSessionHasErrors('dpt');

        $this->assertDatabaseCount('pemilih', 1);
    }

    public function test_quick_count_json_returns_accurate_counts(): void
    {
        $admin = $this->createAdmin();

        $periode = PeriodePemilihan::create([
            'nama_kegiatan' => 'Pemira 2026',
            'waktu_mulai' => now()->subHour(),
            'waktu_selesai' => now()->addHour(),
            'status_aktif' => true,
        ]);

        $k1 = Kandidat::create([
            'periode_id' => $periode->id,
            'nomor_urut' => 1,
            'nama_ketua' => 'Ketua Satu',
            'nama_wakil' => 'Wakil Satu',
            'visi' => 'V1',
            'misi' => 'M1',
        ]);

        Pemilih::create([
            'periode_id' => $periode->id,
            'nim' => '220101060',
            'nama_lengkap' => 'Pemilih 1',
            'email' => 'p1@mahasiswa.ac.id',
            'password' => 'Password123!',
            'status_memilih' => true,
            'waktu_memilih' => now(),
        ]);

        Pemilih::create([
            'periode_id' => $periode->id,
            'nim' => '220101061',
            'nama_lengkap' => 'Pemilih 2',
            'email' => 'p2@mahasiswa.ac.id',
            'password' => 'Password123!',
            'status_memilih' => false,
        ]);

        Suara::create([
            'periode_id' => $periode->id,
            'kandidat_id' => $k1->id,
        ]);

        $response = $this->actingAs($admin, 'web')
            ->getJson(route('admin.quick-count'));

        $response->assertOk()
            ->assertJson([
                'total_dpt' => 2,
                'suara_masuk' => 1,
                'belum_memilih' => 1,
                'persentase_partisipasi' => 50,
                'kandidat' => [
                    [
                        'id' => $k1->id,
                        'nomor_urut' => 1,
                        'nama_paslon' => 'Ketua Satu & Wakil Satu',
                        'total_suara' => 1,
                    ],
                ],
            ]);
    }

    public function test_export_excel_is_blocked_before_election_ends_and_works_after_election_ends(): void
    {
        $admin = $this->createAdmin();

        $periode = PeriodePemilihan::create([
            'nama_kegiatan' => 'Pemira 2026',
            'waktu_mulai' => now()->subHour(),
            'waktu_selesai' => now()->addHour(),
            'status_aktif' => true,
        ]);

        $this->actingAs($admin, 'web')
            ->get(route('admin.suara.export-excel'))
            ->assertSessionHasErrors('export');

        $periode->update([
            'waktu_mulai' => now()->subHours(5),
            'waktu_selesai' => now()->subMinute(),
        ]);

        $k1 = Kandidat::create([
            'periode_id' => $periode->id,
            'nomor_urut' => 1,
            'nama_ketua' => 'Ketua Satu',
            'visi' => 'V1',
            'misi' => 'M1',
        ]);

        Suara::create([
            'periode_id' => $periode->id,
            'kandidat_id' => $k1->id,
        ]);

        $response = $this->actingAs($admin, 'web')
            ->get(route('admin.suara.export-excel'));

        $response->assertOk();
    }
}
