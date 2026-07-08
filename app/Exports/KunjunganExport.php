<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KunjunganExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Kunjungan::latest()->get([
            'no_antrian', 'nama', 'asal_instansi', 'no_hp', 'keperluan', 'created_at'
        ]);
    }

    public function headings(): array
    {
        return ['No. Antrian', 'Nama', 'Asal Instansi', 'No HP', 'Keperluan', 'Waktu Kunjungan'];
    }
}