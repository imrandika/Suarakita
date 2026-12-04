<?php

namespace Tests\Feature;

use App\Models\Kandidat;
use App\Models\Pemilih;
use App\Models\PencatatanSuara;
use App\Models\PeriodePemilihan;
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

    public function test_admin_can_create_update_toggle_and_delete_periode(): void
    {
        $admin = $this->createAdmin();

        $periodeLama = PeriodePemilihan::create([
            'nama_periode' => 'Pemira 2025',
            'status' => 'aktif',
            'tanggal_mulai' => now()->subDays(10)->toDateString(),
            'tanggal_selesai' => now()->subDays(9)->toDateString(),
        ]);

        $this->actingAs($admin, 'web')
            ->post(route('admin.periode.store'), [
                'nama_periode' => 'Pemira 2026',
                'status' => 'aktif',
                'tanggal_mulai' => now()->addDay()->toDateString(),
                'tanggal_selesai' => now()->addDays(2)->toDateString(),
            ])
            ->assertRedirect();

        $this->assertSame('selesai', $periodeLama->fresh()->status);
        $this->assertDatabaseHas('periode_pemilihan', [
            'nama_periode' => 'Pemira 2026',
            'status' => 'aktif',
        ]);

        $this->actingAs($admin, 'web')
            ->patch(route('admin.periode.toggle', $periodeLama))
            ->assertRedirect();

        $this->assertSame('aktif', $periodeLama->fresh()->status);

        $periodeBaru = PeriodePemilihan::where('nama_periode', 'Pemira 2026')->firstOrFail();
        $this->actingAs($admin, 'web')
            ->delete(route('admin.periode.destroy', $periodeBaru))
            ->assertRedirect();

        $this->assertDatabaseMissing('periode_pemilihan', ['id_periode' => $periodeBaru->id_periode]);
    }

    public function test_admin_can_manage_kandidat_and_delete_is_blocked_if_has_suara(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $periode = PeriodePemilihan::create([
            'nama_periode' => 'Pemira 2026',
            'status' => 'aktif',
            'tanggal_mulai' => now()->subDay()->toDateString(),
            'tanggal_selesai' => now()->addDay()->toDateString(),
        ]);

        $this->actingAs($admin, 'web')
            ->post(route('admin.kandidat.store'), [
                'id_periode' => $periode->id_periode,
                'no_urut' => 1,
                'nama_kandidat' => 'Ketua A',
                'visi' => 'Visi A',
                'misi' => 'Misi A',
                'foto' => UploadedFile::fake()->image('paslon1.jpg'),
            ])
            ->assertRedirect(route('admin.kandidat.index'));

        $kandidat = Kandidat::firstOrFail();
        Storage::disk('public')->assertExists($kandidat->foto);

        $pemilih = Pemilih::create([
            'id_periode' => $periode->id_periode,
            'nik' => '3201010101010020',
            'nama_lengkap' => 'Warga 1',
            'status_pilih' => 'sudah',
        ]);

        PencatatanSuara::create([
            'id_periode' => $periode->id_periode,
            'id_kandidat' => $kandidat->id,
            'id_pemilih' => $pemilih->id_pemilih,
            'waktu_catat' => now(),
        ]);

        $this->actingAs($admin, 'web')
            ->delete(route('admin.kandidat.destroy', $kandidat))
            ->assertSessionHasErrors('kandidat');

        $this->assertDatabaseHas('kandidat', ['id' => $kandidat->id]);
    }

    public function test_admin_can_crud_pemilih_and_finished_periode_locks_dpt(): void
    {
        $admin = $this->createAdmin();

        $periode = PeriodePemilihan::create([
            'nama_periode' => 'Pemira 2026',
            'status' => 'aktif',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->addDays(2)->toDateString(),
        ]);

        $this->actingAs($admin, 'web')
            ->post(route('admin.pemilih.store'), [
                'id_periode' => $periode->id_periode,
                'nik' => '3201010101010050',
                'nama_lengkap' => 'Terdaftar Awal',
                'alamat' => 'Jl. Mawar',
                'rt_rw' => '001/001',
            ])
            ->assertRedirect();

        $pemilih = Pemilih::where('nik', '3201010101010050')->firstOrFail();

        $this->actingAs($admin, 'web')
            ->put(route('admin.pemilih.update', $pemilih), [
                'id_periode' => $periode->id_periode,
                'nik' => '3201010101010050',
                'nama_lengkap' => 'Nama Diperbarui',
                'alamat' => 'Jl. Melati',
                'rt_rw' => '002/001',
            ])
            ->assertRedirect();

        $this->assertSame('Nama Diperbarui', $pemilih->fresh()->nama_lengkap);

        $periode->update(['status' => 'selesai']);

        $this->actingAs($admin, 'web')
            ->post(route('admin.pemilih.store'), [
                'id_periode' => $periode->id_periode,
                'nik' => '3201010101010051',
                'nama_lengkap' => 'Sisipan',
            ])
            ->assertSessionHasErrors('dpt');

        $this->actingAs($admin, 'web')
            ->delete(route('admin.pemilih.destroy', $pemilih))
            ->assertSessionHasErrors('dpt');

        $this->assertDatabaseCount('pemilih', 1);
    }

    public function test_quick_count_json_and_admin_views_render_successfully(): void
    {
        $admin = $this->createAdmin();

        $periode = PeriodePemilihan::create([
            'nama_periode' => 'Pemira 2026',
            'status' => 'aktif',
            'tanggal_mulai' => now()->subDay()->toDateString(),
            'tanggal_selesai' => now()->addDay()->toDateString(),
        ]);

        $k1 = Kandidat::create([
            'id_periode' => $periode->id_periode,
            'no_urut' => 1,
            'nama_kandidat' => 'Ketua Satu',
            'visi' => 'V1',
            'misi' => 'M1',
        ]);

        $p1 = Pemilih::create([
            'id_periode' => $periode->id_periode,
            'nik' => '3201010101010060',
            'nama_lengkap' => 'Pemilih 1',
            'status_pilih' => 'sudah',
        ]);

        Pemilih::create([
            'id_periode' => $periode->id_periode,
            'nik' => '3201010101010061',
            'nama_lengkap' => 'Pemilih 2',
            'status_pilih' => 'belum',
        ]);

        PencatatanSuara::create([
            'id_periode' => $periode->id_periode,
            'id_kandidat' => $k1->id,
            'id_pemilih' => $p1->id_pemilih,
            'waktu_catat' => now(),
        ]);

        $this->actingAs($admin, 'web')->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin, 'web')->get(route('admin.periode.index'))->assertOk();
        $this->actingAs($admin, 'web')->get(route('admin.pemilih.index'))->assertOk();
        $this->actingAs($admin, 'web')->get(route('admin.kandidat.index'))->assertOk();
        $this->actingAs($admin, 'web')->get(route('admin.suara.index'))->assertOk();

        $this->actingAs($admin, 'web')
            ->getJson(route('admin.quick-count'))
            ->assertOk()
            ->assertJson([
                'total_dpt' => 2,
                'suara_masuk' => 1,
                'belum_memilih' => 1,
                'persentase_partisipasi' => 50,
                'kandidat' => [
                    [
                        'id' => $k1->id,
                        'no_urut' => 1,
                        'nama_kandidat' => 'Ketua Satu',
                        'total_suara' => 1,
                    ],
                ],
            ]);
    }

    public function test_export_pdf_and_excel_work_after_election_ends(): void
    {
        $admin = $this->createAdmin();

        $periode = PeriodePemilihan::create([
            'nama_periode' => 'Pemira 2026',
            'status' => 'aktif',
            'tanggal_mulai' => now()->subDay()->toDateString(),
            'tanggal_selesai' => now()->addDay()->toDateString(),
        ]);

        $this->actingAs($admin, 'web')
            ->get(route('admin.suara.export-excel'))
            ->assertSessionHasErrors('export');

        $this->actingAs($admin, 'web')
            ->get(route('admin.suara.export-pdf'))
            ->assertSessionHasErrors('export');

        $periode->update([
            'tanggal_mulai' => now()->subDays(5)->toDateString(),
            'tanggal_selesai' => now()->subDay()->toDateString(),
        ]);

        $k1 = Kandidat::create([
            'id_periode' => $periode->id_periode,
            'no_urut' => 1,
            'nama_kandidat' => 'Ketua Satu',
            'visi' => 'V1',
            'misi' => 'M1',
        ]);

        $p1 = Pemilih::create([
            'id_periode' => $periode->id_periode,
            'nik' => '3201010101010070',
            'nama_lengkap' => 'Pemilih Export',
            'status_pilih' => 'sudah',
        ]);

        PencatatanSuara::create([
            'id_periode' => $periode->id_periode,
            'id_kandidat' => $k1->id,
            'id_pemilih' => $p1->id_pemilih,
            'waktu_catat' => now(),
        ]);

        $this->actingAs($admin, 'web')
            ->get(route('admin.suara.export-excel'))
            ->assertOk();

        $this->actingAs($admin, 'web')
            ->get(route('admin.suara.export-pdf'))
            ->assertOk();
    }
}
