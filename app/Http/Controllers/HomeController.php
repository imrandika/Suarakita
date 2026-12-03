<?php

namespace App\Http\Controllers;

use App\Models\Kandidat;
use App\Models\Pemilih;
use App\Models\PeriodePemilihan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    private const CHART_COLORS = [
        '#8F0B13',
        '#D93848',
        '#E67E22',
        '#2563EB',
        '#0F766E',
        '#7C3AED',
    ];

    public function index(): View
    {
        $periode = null;
        $kandidatRecords = collect();
        $hasVoted = false;
        $votedCandidateId = null;

        try {
            if (Schema::hasTable('periode_pemilihan')) {
                $periode = PeriodePemilihan::getAktif();
            }

            if (Schema::hasTable('kandidat')) {
                $kandidatRecords = self::fetchKandidatRecords($periode);

                if (! $periode && $kandidatRecords->isNotEmpty() && Schema::hasTable('periode_pemilihan')) {
                    $periode = PeriodePemilihan::find($kandidatRecords->first()->id_periode);
                }
            }

            /** @var Pemilih|null $pemilih */
            $pemilih = auth('pemilih')->user();

            if ($pemilih) {
                $pemilih->refresh();
                $hasVoted = $pemilih->sudahMemilih();

                if ($hasVoted && Schema::hasTable('pencatatan_suara')) {
                    $votedCandidateId = $pemilih->pencatatanSuara?->id_kandidat;
                }
            }
        } catch (\Throwable) {
            $periode = null;
            $kandidatRecords = collect();
        }

        $paslonList = $this->formatKandidatFromDatabase($kandidatRecords, $periode);
        $totalVotes = array_sum(array_column($paslonList, 'votes_count'));

        return view('welcome', [
            'periode' => $periode,
            'paslonList' => $paslonList,
            'hasVoted' => $hasVoted,
            'votedCandidateId' => $votedCandidateId,
            'totalVotes' => $totalVotes,
        ]);
    }

    /**
     * @return Collection<int, Kandidat>
     */
    public static function fetchKandidatRecords(?PeriodePemilihan $periode = null): Collection
    {
        $query = Kandidat::query()->orderBy('no_urut');

        if (Schema::hasTable('pencatatan_suara')) {
            return $query->withCount('pencatatanSuara')->get();
        }

        return $query->get();
    }

    /**
     * @return array{
     *     total_votes: int,
     *     items: array<int, array{id: int, label: string, votes_count: int, percentage: float, color: string}>
     * }
     */
    public static function buildVoteStats(?PeriodePemilihan $periode): array
    {
        $records = self::fetchKandidatRecords($periode);
        $totalVotes = (int) $records->sum(fn (Kandidat $item): int => (int) ($item->pencatatan_suara_count ?? 0));

        $items = $records->values()->map(function (Kandidat $item, int $index) use ($totalVotes): array {
            $votesCount = (int) ($item->pencatatan_suara_count ?? 0);
            $nomorLabel = str_pad((string) ($item->no_urut ?: ($index + 1)), 2, '0', STR_PAD_LEFT);

            return [
                'id' => (int) $item->id,
                'label' => 'Calon '.$nomorLabel.' — '.$item->nama_kandidat,
                'votes_count' => $votesCount,
                'percentage' => $totalVotes > 0 ? round(($votesCount / $totalVotes) * 100, 1) : 0.0,
                'color' => self::CHART_COLORS[$index % count(self::CHART_COLORS)],
            ];
        })->all();

        return [
            'total_votes' => $totalVotes,
            'items' => $items,
        ];
    }

    /**
     * @param  Collection<int, Kandidat>  $records
     * @return array<int, array{
     *     id: int,
     *     choice_key: string,
     *     nomor_label: string,
     *     nama_lengkap: string,
     *     nama_singkat: string,
     *     tagline: string,
     *     foto_url: string,
     *     visi: string,
     *     misi_list: array<int, string>,
     *     votes_count: int,
     *     percentage: float,
     *     color: string
     * }>
     */
    private function formatKandidatFromDatabase(Collection $records, ?PeriodePemilihan $periode): array
    {
        $totalVotes = (int) $records->sum(fn (Kandidat $item): int => (int) ($item->pencatatan_suara_count ?? 0));

        return $records->values()->map(function (Kandidat $item, int $index) use ($totalVotes): array {
            $nomorUrut = (int) ($item->no_urut ?: ($index + 1));
            $nomorLabel = str_pad((string) $nomorUrut, 2, '0', STR_PAD_LEFT);
            $fallbackPhoto = $index % 2 === 0
                ? asset('images/paslon-1.jpg')
                : asset('images/paslon-2.jpg');

            $fotoUrl = $item->foto
                ? asset('storage/'.ltrim((string) $item->foto, '/'))
                : $fallbackPhoto;

            $misiLines = preg_split('/\r\n|\r|\n/', trim((string) $item->misi)) ?: [];
            $misiList = array_values(array_filter(array_map('trim', $misiLines), static fn (string $line): bool => $line !== ''));

            if ($misiList === []) {
                $misiList = ['Mewujudkan tata kelola yang amanah, transparan, dan berpihak pada masyarakat.'];
            }

            $votesCount = (int) ($item->pencatatan_suara_count ?? 0);

            return [
                'id' => (int) $item->id,
                'choice_key' => 'kandidat-'.$item->id,
                'nomor_label' => $nomorLabel,
                'nama_lengkap' => (string) $item->nama_kandidat,
                'nama_singkat' => (string) $item->nama_kandidat,
                'tagline' => 'Calon Lurah Nomor Urut '.$nomorLabel,
                'foto_url' => $fotoUrl,
                'visi' => trim((string) $item->visi) !== '' ? (string) $item->visi : 'Mewujudkan perubahan positif yang berkelanjutan bagi seluruh warga.',
                'misi_list' => $misiList,
                'votes_count' => $votesCount,
                'percentage' => $totalVotes > 0 ? round(($votesCount / $totalVotes) * 100, 1) : 0.0,
                'color' => self::CHART_COLORS[$index % count(self::CHART_COLORS)],
            ];
        })->all();
    }
}
