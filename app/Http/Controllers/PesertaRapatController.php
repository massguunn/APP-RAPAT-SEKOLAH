<?php

namespace App\Http\Controllers;

use App\Models\Rapat;
use App\Models\User;
use App\Models\PesertaRapat;
use Illuminate\Http\Request;

class PesertaRapatController extends Controller
{
  
    public function index(Request $request, Rapat $rapat)
{
    $query = PesertaRapat::with('user')
                ->where('rapat_id', $rapat->id);

    // Cari nama peserta
    if ($request->filled('search')) {

        $query->whereHas('user', function ($q) use ($request) {

            $q->where('nama', 'like', '%' . $request->search . '%');

        });

    }

    // Filter status
    if ($request->filled('status')) {

        $query->where('status_undangan', $request->status);

    }

    $peserta = $query->paginate(10);

    // Statistik
    $totalPeserta = PesertaRapat::where('rapat_id', $rapat->id)->count();

    $hadir = PesertaRapat::where('rapat_id', $rapat->id)
                ->where('status_undangan', 'hadir')
                ->count();

    $izin = PesertaRapat::where('rapat_id', $rapat->id)
                ->where('status_undangan', 'izin')
                ->count();

    $tidakHadir = PesertaRapat::where('rapat_id', $rapat->id)
                ->where('status_undangan', 'tidak_hadir')
                ->count();

    $diundang = PesertaRapat::where('rapat_id', $rapat->id)
                ->where('status_undangan', 'diundang')
                ->count();

    return view('peserta.index', compact(
        'rapat',
        'peserta',
        'totalPeserta',
        'hadir',
        'izin',
        'tidakHadir',
        'diundang'
    ));
}

    /**
     * Form tambah peserta
     */
    public function create(Rapat $rapat)
{
    $users = User::whereIn('role', [
        'komite',
        'wali_murid',
        'kepala_sekolah'
    ])
    ->orderBy('nama')
    ->get();

    return view('peserta.create', compact(
        'rapat',
        'users'
    ));
}

public function store(Request $request, Rapat $rapat)
{
    $request->validate([
        'user_id' => 'required|array|min:1'
    ],[
        'user_id.required' => 'Silakan pilih minimal satu peserta.'
    ]);

    foreach ($request->user_id as $userId) {

        PesertaRapat::firstOrCreate(

            [
                'rapat_id' => $rapat->id,
                'user_id'  => $userId,
            ],

            [
                'status_undangan' => 'diundang'
            ]

        );
    }

    return redirect()
        ->route('peserta.index', $rapat->id)
        ->with('success', 'Peserta berhasil ditambahkan.');
}

public function update(Request $request, PesertaRapat $peserta)
{
    $request->validate([
        'status_undangan' => 'required|in:diundang,hadir,izin,tidak_hadir',
    ]);

    $peserta->update([
        'status_undangan' => $request->status_undangan,
    ]);

    return back()->with('success', 'Status peserta berhasil diperbarui.');
}

public function destroy(PesertaRapat $peserta)
{
    $peserta->delete();

    return redirect()->back()
        ->with('success', 'Peserta berhasil dihapus.');
}
}