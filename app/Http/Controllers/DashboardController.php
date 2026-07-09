<?php

namespace App\Http\Controllers;

use App\Models\Komite;
use App\Models\Rapat;
use App\Models\Notulen;
use App\Models\WaliMurid;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRapat = Rapat::count();
        $totalKomite = Komite::count();
        $totalWali = WaliMurid::count();
        $totalNotulen = Notulen::count();

        $username = auth()->user()->nama;

        $jadwalTerdekat = Rapat::whereDate('tanggal', '>=', now())
            ->orderBy('tanggal')
            ->orderBy('jam_mulai') // sesuaikan dengan nama kolom
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalRapat',
            'totalKomite',
            'totalWali',
            'totalNotulen',
            'username',
            'jadwalTerdekat'
        ));
    }

    // Tambahkan function ini
    public function events()
    {
        $events = Rapat::select(
            'id',
            'judul as title',
            'tanggal as start'
        )->get();

        return response()->json($events);
    }
}