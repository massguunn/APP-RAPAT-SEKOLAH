<?php

namespace App\Http\Controllers;

use App\Models\Notulen;
use App\Models\Rapat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class NotulenController extends Controller
{
    public function index(Request $request)
    {
        $query = Notulen::with(['rapat', 'pembuat']);

        // Pencarian berdasarkan judul notulen
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $notulen = $query->latest()->paginate(10);

        return view('notulen.index', compact('notulen'));
    }

    public function create()
    {
        $rapat = Rapat::whereDoesntHave('notulen')
                    ->where('status', 'selesai')
                    ->orderBy('tanggal', 'desc')
                    ->get();

        return view('notulen.create', compact('rapat'));
    }

    public function store(Request $request)
{
    $request->validate([
        'rapat_id'   => 'required|exists:rapat,id|unique:notulen,rapat_id',
        'judul'      => 'required|max:255',
        'isi'        => 'required',
        'keputusan'  => 'nullable',
        'lampiran'   => 'nullable|file|mimes:pdf,doc,docx|max:2048',
    ]);

    $lampiran = null;

    if ($request->hasFile('lampiran')) {

        $lampiran = $request->file('lampiran')
                            ->store('lampiran-notulen', 'public');

    }

    Notulen::create([

        'rapat_id'     => $request->rapat_id,
        'judul'        => $request->judul,
        'isi'          => $request->isi,
        'keputusan'    => $request->keputusan,
        'lampiran'     => $lampiran,
        'dibuat_oleh'  => auth()->id(),

    ]);

    return redirect()
            ->route('notulen.index')
            ->with('success','Notulen berhasil ditambahkan.');
}

public function show(Notulen $notulen)
{
    $notulen->load(['rapat','pembuat']);

    return view('notulen.show', compact('notulen'));
}

public function edit(Notulen $notulen)
{
    $rapat = Rapat::where('status', 'selesai')->get();

    return view('notulen.edit', compact('notulen', 'rapat'));
}

public function update(Request $request, Notulen $notulen)
{
    $request->validate([
        'rapat_id' => 'required|exists:rapat,id',
        'judul' => 'required|max:255',
        'isi' => 'required',
        'keputusan' => 'nullable',
    ]);

    $notulen->update([
        'rapat_id'   => $request->rapat_id,
        'judul'      => $request->judul,
        'isi'        => $request->isi,
        'keputusan'  => $request->keputusan,
    ]);

    return redirect()
        ->route('notulen.index')
        ->with('success', 'Notulen berhasil diperbarui.');
}

public function cetak(Notulen $notulen)
{
    $notulen->load([
        'rapat',
        'pembuat',
    ]);

    $pdf = Pdf::loadView(
        'notulen.pdf',
        compact('notulen')
    );

    $pdf->setPaper('A4', 'portrait');

    return $pdf->stream(
        'Notulen-'.$notulen->rapat->judul.'.pdf'
    );
}

    public function destroy(Notulen $notulen)
    {
        //
    }
}