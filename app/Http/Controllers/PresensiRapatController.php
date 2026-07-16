<?php

namespace App\Http\Controllers;

use App\Models\Rapat;
use App\Models\PesertaRapat;
use App\Models\PresensiRapat;
use Illuminate\Http\Request;

class PresensiRapatController extends Controller
{
    public function index(Request $request, Rapat $rapat)
    {
        // 1. Ambil query dasar presensi beserta relasi user
        $query = PresensiRapat::with('user')->where('rapat_id', $rapat->id);

        // 2. Logika Filter Pencarian Nama Peserta
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%');
            });
        }

        // 3. Logika Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Ambil data dengan pagination
        $presensi = $query->paginate(10);

        // 4. Optimasi Statistik: Hitung semua dalam 1 query saja
        $statistik = PresensiRapat::where('rapat_id', $rapat->id)
            ->selectRaw("
                count(*) as total,
                count(case when status = 'hadir' then 1 end) as hadir,
                count(case when status = 'izin' then 1 end) as izin,
                count(case when status = 'tidak_hadir' then 1 end) as tidak_hadir
            ")
            ->first();

        return view('presensi.index', [
            'rapat'      => $rapat,
            'presensi'   => $presensi,
            'total'      => $statistik->total ?? 0,
            'hadir'      => $statistik->hadir ?? 0,
            'izin'       => $statistik->izin ?? 0,
            'tidakHadir' => $statistik->tidak_hadir ?? 0,
        ]);
    }

    public function generate(Rapat $rapat)
    {
        // Ambil seluruh peserta rapat
        $peserta = PesertaRapat::where('rapat_id', $rapat->id)->get();

        foreach ($peserta as $item) {
            PresensiRapat::firstOrCreate(
                [
                    'rapat_id' => $rapat->id,
                    'user_id'  => $item->user_id,
                ],
                [
                    'status'     => 'tidak_hadir', // REKOMENDASI: Default status sebaiknya 'tidak_hadir' sebelum mereka datang
                    'jam_datang' => null,
                    'jam_pulang' => null,
                    'keterangan' => null,
                ]
            );
        }

        return redirect()
            ->route('presensi.index', $rapat->id)
            ->with('success', 'Presensi berhasil digenerate.');
    }

    // Perbaikan: Tambahkan Rapat $rapat agar sinkron dengan parameter route di view
    public function update(Request $request, Rapat $rapat, PresensiRapat $presensi)
    {
        $request->validate([
            'jam_datang' => 'nullable',
            'jam_pulang' => 'nullable',
            'status'     => 'required|in:hadir,izin,tidak_hadir',
            'keterangan' => 'nullable'
        ]);

        $presensi->update([
            'jam_datang' => $request->jam_datang,
            'jam_pulang' => $request->jam_pulang,
            'status'     => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Presensi berhasil diperbarui.');
    }
}