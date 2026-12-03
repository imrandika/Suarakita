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
                'No. Urut' => $kandidat->no_urut,
                'Nama Kandidat' => $kandidat->nama_kandidat,
                'Perolehan Suara' => $kandidat->pencatatan_suara_count,
                'Persentase (%)' => round(($kandidat->pencatatan_suara_count / $totalSuara) * 100, 2).'%',
            ];
        });
    }

    public function headings(): array
    {
        return ['No. Urut', 'Nama Kandidat', 'Perolehan Suara', 'Persentase (%)'];
    }
}
