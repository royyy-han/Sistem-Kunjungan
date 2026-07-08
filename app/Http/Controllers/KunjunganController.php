<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Exports\KunjunganExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class KunjunganController extends Controller
{
    // Menampilkan form untuk tamu (publik)
    public function index()
    {
        return view('kunjungan.form');
    }

    // Menyimpan data yang diinput tamu (publik)
    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'asal_instansi' => 'nullable|string|max:255',
            'no_hp'         => 'nullable|string|max:20',
            'keperluan'     => 'required|string|max:255',
        ]);

        $kunjungan = Kunjungan::create($request->only('nama', 'asal_instansi', 'no_hp', 'keperluan'));

        return redirect()
            ->route('kunjungan.form')
            ->with('success', 'Terima kasih, data kunjungan Anda berhasil disimpan.')
            ->with('no_antrian', $kunjungan->no_antrian);
    }

    // Menampilkan daftar tamu untuk petugas/admin
    public function daftar(Request $request)
    {
        $query = Kunjungan::query();

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->filled('keyword')) {
            $query->where('nama', 'like', '%' . $request->keyword . '%');
        }

        $data = $query->latest()->paginate(15)->withQueryString();

        return view('kunjungan.daftar', compact('data'));
    }

    // Export data ke Excel
    public function exportExcel()
    {
        return Excel::download(new KunjunganExport, 'laporan-kunjungan.xlsx');
    }

    // Export data ke PDF
    public function exportPdf()
    {
        $data = Kunjungan::latest()->get();
        $pdf = Pdf::loadView('kunjungan.pdf', compact('data'));
        return $pdf->download('laporan-kunjungan.pdf');
    }

    // ==================== CRUD Admin ====================

    // Form tambah data (admin)
    public function create()
    {
        return view('kunjungan.create');
    }

    // Simpan data baru dari admin
    public function storeAdmin(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'asal_instansi' => 'nullable|string|max:255',
            'no_hp'         => 'nullable|string|max:20',
            'keperluan'     => 'required|string|max:255',
        ]);

        Kunjungan::create($request->only('nama', 'asal_instansi', 'no_hp', 'keperluan'));

        return redirect()
            ->route('kunjungan.daftar')
            ->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    // Form edit data
    public function edit(Kunjungan $kunjungan)
    {
        return view('kunjungan.edit', compact('kunjungan'));
    }

    // Update data
    public function update(Request $request, Kunjungan $kunjungan)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'asal_instansi' => 'nullable|string|max:255',
            'no_hp'         => 'nullable|string|max:20',
            'keperluan'     => 'required|string|max:255',
        ]);

        $kunjungan->update($request->only('nama', 'asal_instansi', 'no_hp', 'keperluan'));

        return redirect()
            ->route('kunjungan.daftar')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    // Hapus data
    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();

        return redirect()
            ->route('kunjungan.daftar')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }
}