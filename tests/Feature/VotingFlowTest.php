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

    public function test_guest_is_redirected_to_login_when_accessing_voting_or_beranda(): void
    {
        $this->get(route('voting.index'))
            ->assertRedirect(route('login'));

        $this->get(route('beranda'))
            ->assertRedirect(route('login'));
    }

    public function test_pemilih_gets_forbidden_outside_active_election_schedule(): void
    {
        $periode = PeriodePemilihan::create([
            'nama_periode' => 'Pemira Mendatang',
            'status' => 'aktif',
            'tanggal_mulai' => now()->addDays(2)->toDateString(),
            'tanggal_selesai' => now()->addDays(5)->toDateString(),
        ]);

        $pemilih = Pemilih::create([
            'id_periode' => $periode->id_periode,
            'nik' => '3201010101010010',
            'nama_lengkap' => 'Andi Wijaya',
            'status_pilih' => 'belum',
        ]);

        $this->actingAs($pemilih, 'pemilih')
            ->get(route('voting.index'))
            ->assertForbidden();
    }

    public function test_pemilih_can_cast_vote_once_during_active_schedule(): void
    {
        $periode = PeriodePemilihan::create([
            'nama_periode' => 'Pemilihan Lurah 2026',
            'status' => 'aktif',
            'tanggal_mulai' => now()->subDay()->toDateString(),
            'tanggal_selesai' => now()->addDays(3)->toDateString(),
        ]);

        $kandidat = Kandidat::create([
            'id_periode' => $periode->id_periode,
            'no_urut' => 1,
            'nama_kandidat' => 'Calon Lurah 1',
            'visi' => 'Visi 1',
            'misi' => 'Misi 1',
        ]);

        $pemilih = Pemilih::create([
            'id_periode' => $periode->id_periode,
            'nik' => '3201010101010011',
            'nama_lengkap' => 'Dewi Lestari',
            'status_pilih' => 'belum',
        ]);

        $response = $this->actingAs($pemilih, 'pemilih')
            ->postJson(route('voting.store'), [
                'id_kandidat' => $kandidat->id,
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'voted_kandidat_id' => $kandidat->id,
            ]);

        $this->assertDatabaseHas('pencatatan_suara', [
            'id_periode' => $periode->id_periode,
            'id_kandidat' => $kandidat->id,
            'id_pemilih' => $pemilih->id_pemilih,
        ]);

        $pemilih->refresh();
        $this->assertSame('sudah', $pemilih->status_pilih);

        // Attempting to vote a second time is blocked by CekBelumMemilih middleware
        $this->actingAs($pemilih, 'pemilih')
            ->post(route('voting.store'), [
                'id_kandidat' => $kandidat->id,
            ])
            ->assertRedirect(route('beranda'));

        $this->assertDatabaseCount('pencatatan_suara', 1);
    }
}
