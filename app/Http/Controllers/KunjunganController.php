<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Exports\KunjunganExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class KunjunganController extends Controller
{
    // Menampilkan form untuk tamu (publik)
    public function index()
    {
        $layanans = Layanan::where('aktif', true)->get();
        return view('kunjungan.form', compact('layanans'));
    }

    // Menyimpan data yang diinput tamu (publik)
    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'asal_instansi' => 'nullable|string|max:255',
            'no_hp'         => ['nullable', 'regex:/^[0-9]{11,12}$/'],
            'email'         => ['nullable', 'email', function ($attribute, $value, $fail) {
                if ($value) {
                    $domainValid = ['gmail.com', 'yahoo.com', 'yahoo.co.id', 'outlook.com', 'hotmail.com', 'icloud.com'];
                    $domain = strtolower(substr(strrchr($value, '@'), 1));
                    if (!in_array($domain, $domainValid)) {
                        $fail('Alamat email tidak valid. Gunakan domain resmi seperti @gmail.com, @yahoo.com, atau @outlook.com.');
                    }
                }
            }],
            'keperluan'     => 'nullable|string|max:255',
            'layanan_id'    => 'required|exists:layanans,id',
        ], [
            'no_hp.regex' => 'Nomor HP tidak valid. Harus terdiri dari 11-12 digit angka.',
            'email.email' => 'Alamat email tidak valid.',
        ]);

        $kunjungan = Kunjungan::create($request->only('nama', 'asal_instansi', 'no_hp', 'email', 'keperluan', 'layanan_id'));

        return redirect()
            ->route('kunjungan.form')
            ->with('success', true)
            ->with('tiket', [
                'no_antrian'    => $kunjungan->no_antrian,
                'nama'          => $kunjungan->nama,
                'layanan'       => $kunjungan->layanan->nama ?? '-',
                'keperluan'     => $kunjungan->keperluan,
                'asal_instansi' => $kunjungan->asal_instansi,
                'no_hp'         => $kunjungan->no_hp,
                'email'         => $kunjungan->email,
                'waktu'         => $kunjungan->created_at->format('d-m-Y H:i'),
            ]);
    }

    // Dashboard admin: statistik + antrian hari ini + aksi panggil/proses/selesai
    public function dashboard(Request $request)
    {
        $hariIni = today();

        $totalHariIni = Kunjungan::whereDate('created_at', $hariIni)->count();
        $menunggu     = Kunjungan::whereDate('created_at', $hariIni)->where('status', 'menunggu')->count();
        $dipanggil    = Kunjungan::whereDate('created_at', $hariIni)->where('status', 'dipanggil')->count();
        $diproses     = Kunjungan::whereDate('created_at', $hariIni)->where('status', 'diproses')->count();
        $selesai      = Kunjungan::whereDate('created_at', $hariIni)->where('status', 'selesai')->count();

        $query = Kunjungan::with('layanan')->whereDate('created_at', $hariIni);

        if ($request->filled('layanan_id')) {
            $query->where('layanan_id', $request->layanan_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->keyword . '%')
                  ->orWhere('no_hp', 'like', '%' . $request->keyword . '%');
            });
        }

        $antrian = $query->orderBy('no_antrian')->get();
        $layananList = Layanan::where('aktif', true)->get();

        return view('dashboard', compact('totalHariIni', 'menunggu', 'dipanggil', 'diproses', 'selesai', 'antrian', 'layananList'));
    }

    // Ubah status antrian
    public function panggil(Kunjungan $kunjungan)
    {
        $kunjungan->status = 'dipanggil';
        $kunjungan->save();
        return back()->with('success', "Antrian No. {$kunjungan->no_antrian} sedang dipanggil.");
    }

    public function proses(Kunjungan $kunjungan)
    {
        $kunjungan->status = 'diproses';
        $kunjungan->save();
        return back()->with('success', "Antrian No. {$kunjungan->no_antrian} sedang diproses.");
    }

    public function selesai(Kunjungan $kunjungan)
    {
        $kunjungan->status = 'selesai';
        $kunjungan->save();
        return back()->with('success', "Antrian No. {$kunjungan->no_antrian} telah selesai.");
    }

    // Papan Antrian publik (buat layar TV ruang tunggu)
    public function papanAntrian()
    {
        $dipanggil = Kunjungan::with('layanan')
            ->whereDate('created_at', today())
            ->where('status', 'dipanggil')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        $menunggu = Kunjungan::whereDate('created_at', today())->where('status', 'menunggu')->count();

        return view('papan-antrian', compact('dipanggil', 'menunggu'));
    }

    // Riwayat Kunjungan untuk petugas/admin
    public function daftar(Request $request)
    {
        $query = Kunjungan::with('layanan');

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        if ($request->filled('keyword')) {
            $query->where('nama', 'like', '%' . $request->keyword . '%');
        }

        $data = $query->latest()->paginate(15)->withQueryString();

        return view('kunjungan.daftar', compact('data'));
    }

    public function exportExcel()
    {
        return Excel::download(new KunjunganExport, 'laporan-kunjungan.xlsx');
    }

    public function exportPdf()
    {
        $data = Kunjungan::with('layanan')->latest()->get();
        $pdf = Pdf::loadView('kunjungan.pdf', compact('data'));
        return $pdf->download('laporan-kunjungan.pdf');
    }

    // ==================== CRUD Admin ====================

    public function create()
    {
        $layanans = Layanan::where('aktif', true)->get();
        return view('kunjungan.create', compact('layanans'));
    }

    public function storeAdmin(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'asal_instansi' => 'nullable|string|max:255',
            'no_hp'         => ['nullable', 'regex:/^[0-9]{11,12}$/'],
            'email'         => ['nullable', 'email', function ($attribute, $value, $fail) {
                if ($value) {
                    $domainValid = ['gmail.com', 'yahoo.com', 'yahoo.co.id', 'outlook.com', 'hotmail.com', 'icloud.com'];
                    $domain = strtolower(substr(strrchr($value, '@'), 1));
                    if (!in_array($domain, $domainValid)) {
                        $fail('Alamat email tidak valid. Gunakan domain resmi seperti @gmail.com, @yahoo.com, atau @outlook.com.');
                    }
                }
            }],
            'keperluan'     => 'nullable|string|max:255',
            'layanan_id'    => 'required|exists:layanans,id',
        ], [
            'no_hp.regex' => 'Nomor HP tidak valid. Harus terdiri dari 11-12 digit angka.',
            'email.email' => 'Alamat email tidak valid.',
        ]);

        Kunjungan::create($request->only('nama', 'asal_instansi', 'no_hp', 'email', 'keperluan', 'layanan_id'));

        return redirect()->route('kunjungan.daftar')->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        $layanans = Layanan::where('aktif', true)->get();
        return view('kunjungan.edit', compact('kunjungan', 'layanans'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $request->validate([
            'nama'          => 'required|string|max:255',
            'asal_instansi' => 'nullable|string|max:255',
            'no_hp'         => ['nullable', 'regex:/^[0-9]{11,12}$/'],
            'email'         => ['nullable', 'email', function ($attribute, $value, $fail) {
                if ($value) {
                    $domainValid = ['gmail.com', 'yahoo.com', 'yahoo.co.id', 'outlook.com', 'hotmail.com', 'icloud.com'];
                    $domain = strtolower(substr(strrchr($value, '@'), 1));
                    if (!in_array($domain, $domainValid)) {
                        $fail('Alamat email tidak valid. Gunakan domain resmi seperti @gmail.com, @yahoo.com, atau @outlook.com.');
                    }
                }
            }],
            'keperluan'     => 'nullable|string|max:255',
            'layanan_id'    => 'required|exists:layanans,id',
        ], [
            'no_hp.regex' => 'Nomor HP tidak valid. Harus terdiri dari 11-12 digit angka.',
            'email.email' => 'Alamat email tidak valid.',
        ]);

        $kunjungan->update($request->only('nama', 'asal_instansi', 'no_hp', 'email', 'keperluan', 'layanan_id'));

        return redirect()->route('kunjungan.daftar')->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        $kunjungan->delete();
        return redirect()->route('kunjungan.daftar')->with('success', 'Data kunjungan berhasil dihapus.');
    }
}