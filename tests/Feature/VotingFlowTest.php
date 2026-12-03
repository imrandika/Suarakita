<?php

namespace Tests\Feature;

use App\Models\Kandidat;
use App\Models\Pemilih;
use App\Models\PeriodePemilihan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VotingFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_voting(): void
    {
        $this->get(route('voting.index'))
            ->assertRedirect(route('login'));
    }

    public function test_pemilih_gets_forbidden_outside_active_election_schedule(): void
    {
        $periode = PeriodePemilihan::create([
            'nama_kegiatan' => 'Pemira 2026',
            'waktu_mulai' => now()->addHour(),
            'waktu_selesai' => now()->addHours(5),
            'status_aktif' => true,
        ]);

        $pemilih = Pemilih::create([
            'periode_id' => $periode->id,
            'nim' => '220101010',
            'nama_lengkap' => 'Andi Wijaya',
            'email' => 'andi@mahasiswa.ac.id',
            'password' => 'Password123!',
            'status_memilih' => false,
        ]);

        $this->actingAs($pemilih, 'pemilih')
            ->get(route('voting.index'))
            ->assertForbidden();
    }

    public function test_pemilih_can_cast_anonymous_vote_once_during_active_schedule(): void
    {
        $periode = PeriodePemilihan::create([
            'nama_kegiatan' => 'Pemira 2026',
            'waktu_mulai' => now()->subHour(),
            'waktu_selesai' => now()->addHours(3),
            'status_aktif' => true,
        ]);

        $kandidat = Kandidat::create([
            'periode_id' => $periode->id,
            'nomor_urut' => 1,
            'nama_ketua' => 'Calon Ketua 1',
            'nama_wakil' => 'Calon Wakil 1',
            'visi' => 'Visi 1',
            'misi' => 'Misi 1',
        ]);

        $pemilih = Pemilih::create([
            'periode_id' => $periode->id,
            'nim' => '220101011',
            'nama_lengkap' => 'Dewi Lestari',
            'email' => 'dewi@mahasiswa.ac.id',
            'password' => 'Password123!',
            'status_memilih' => false,
        ]);

        $response = $this->actingAs($pemilih, 'pemilih')
            ->post(route('voting.store'), [
                'kandidat_id' => $kandidat->id,
            ]);

        $response->assertRedirect(route('voting.selesai'));

        $this->assertDatabaseHas('suara', [
            'periode_id' => $periode->id,
            'kandidat_id' => $kandidat->id,
        ]);

        $pemilih->refresh();
        $this->assertTrue($pemilih->status_memilih);
        $this->assertNotNull($pemilih->waktu_memilih);

        // Attempting to vote a second time is blocked by CekBelumMemilih middleware
        $this->actingAs($pemilih, 'pemilih')
            ->post(route('voting.store'), [
                'kandidat_id' => $kandidat->id,
            ])
            ->assertRedirect(route('voting.selesai'));

        $this->assertDatabaseCount('suara', 1);
    }

    public function test_pemilih_cannot_vote_for_kandidat_from_inactive_periode(): void
    {
        $periodeAktif = PeriodePemilihan::create([
            'nama_kegiatan' => 'Pemira 2026',
            'waktu_mulai' => now()->subHour(),
            'waktu_selesai' => now()->addHours(3),
            'status_aktif' => true,
        ]);

        $periodeLain = PeriodePemilihan::create([
            'nama_kegiatan' => 'Pemira 2025',
            'waktu_mulai' => now()->subYear(),
            'waktu_selesai' => now()->subYear()->addHours(5),
            'status_aktif' => false,
        ]);

        $kandidatLain = Kandidat::create([
            'periode_id' => $periodeLain->id,
            'nomor_urut' => 1,
            'nama_ketua' => 'Ketua Lama',
            'visi' => 'Visi Lama',
            'misi' => 'Misi Lama',
        ]);

        $pemilih = Pemilih::create([
            'periode_id' => $periodeAktif->id,
            'nim' => '220101012',
            'nama_lengkap' => 'Rizky Pratama',
            'email' => 'rizky@mahasiswa.ac.id',
            'password' => 'Password123!',
            'status_memilih' => false,
        ]);

        $this->actingAs($pemilih, 'pemilih')
            ->post(route('voting.store'), [
                'kandidat_id' => $kandidatLain->id,
            ])
            ->assertSessionHasErrors('kandidat_id');

        $this->assertDatabaseCount('suara', 0);
    }
}
