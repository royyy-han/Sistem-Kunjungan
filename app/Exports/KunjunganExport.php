<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class KunjunganExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Kunjungan::with('layanan')->latest()->get()->map(function ($item) {
            return [
                'no_antrian'    => $item->no_antrian,
                'nama'          => $item->nama,
                'layanan'       => $item->layanan->nama ?? '-',
                'asal_instansi' => $item->asal_instansi,
                'no_hp'         => $item->no_hp,
                'keperluan'     => $item->keperluan,
                'waktu'         => $item->created_at->format('d-m-Y H:i'),
            ];
        });
    }

    public function headings(): array
    {
        return ['No. Antrian', 'Nama', 'Layanan', 'Asal Instansi', 'No HP', 'Keperluan', 'Waktu Kunjungan'];
    }
}