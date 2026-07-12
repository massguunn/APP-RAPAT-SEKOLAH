<?php

namespace App\Http\Controllers;

use App\Models\Rapat;
use App\Models\PesertaRapat;
use App\Models\PresensiRapat;
use Illuminate\Http\Request;

class PresensiRapatController extends Controller
{
    public function index(Rapat $rapat)
    {
        $presensi = PresensiRapat::with('user')
                    ->where('rapat_id',$rapat->id)
                    ->paginate(10);

        return view('presensi.index', compact(
            'rapat',
            'presensi'
        ));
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
                'status' => 'hadir',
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

    public function update(Request $request, PresensiRapat $presensi)
    {

    }

}