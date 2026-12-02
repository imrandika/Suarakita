<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RekapSuaraExport implements FromCollection, WithHeadings
{
    public function __construct(private array $data) {}

    public function collection(): Collection
    {
        $totalSuara = max($this->data['suaraMasuk'], 1);

        return $this->data['hasilKandidat']->map(function ($kandidat) use ($totalSuara) {
            return [
                'No. Urut' => $kandidat->nomor_urut,
                'Calon Ketua' => $kandidat->nama_ketua,
                'Calon Wakil' => $kandidat->nama_wakil ?? '-',
                'Perolehan Suara' => $kandidat->suara_count,
                'Persentase (%)' => round(($kandidat->suara_count / $totalSuara) * 100, 2).'%',
            ];
        });
    }

    public function headings(): array
    {
        return ['No. Urut', 'Calon Ketua', 'Calon Wakil', 'Perolehan Suara', 'Persentase (%)'];
    }
}
