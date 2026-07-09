<?php

namespace App\Http\Controllers;

use App\Models\Rapat;
use Illuminate\Http\Request;

class RapatController extends Controller
{
    public function index(Request $request)
    {
        $query = Rapat::query();

        // Search Judul
        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $rapat = $query->latest()->paginate(10);

        return view('rapat.index', compact('rapat'));
    }

    public function create()
    {
        return view('rapat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'       => 'required|max:255',
            'agenda'      => 'required',
            'tanggal'     => 'required|date',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'nullable',
            'tempat'      => 'required|max:255',
            'status'      => 'required',
        ]);

        Rapat::create([
            'judul'       => $request->judul,
            'agenda'      => $request->agenda,
            'tanggal'     => $request->tanggal,
            'jam_mulai'   => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'tempat'      => $request->tempat,
            'status'      => $request->status,
            'created_by'  => auth()->id(),
        ]);

        return redirect()
            ->route('rapat.index')
            ->with('success', 'Jadwal rapat berhasil ditambahkan.');
    }

    public function show(Rapat $rapat)
    {
        // Data sementara
        $totalPeserta = 32;
        $hadir = 27;
        $tidakHadir = 1;
        $belumKonfirmasi = 4;

        return view('rapat.show', compact(
            'rapat',
            'totalPeserta',
            'hadir',
            'tidakHadir',
            'belumKonfirmasi'
        ));
    }

    public function edit(Rapat $rapat)
{
    return view('rapat.edit', compact('rapat'));
}

public function update(Request $request, Rapat $rapat)
{
    $request->validate([
        'judul'       => 'required|max:255',
        'agenda'      => 'required',
        'tanggal'     => 'required|date',
        'jam_mulai'   => 'required',
        'jam_selesai' => 'nullable',
        'tempat'      => 'required|max:255',
        'status'      => 'required',
    ]);

    $rapat->update([
        'judul'       => $request->judul,
        'agenda'      => $request->agenda,
        'tanggal'     => $request->tanggal,
        'jam_mulai'   => $request->jam_mulai,
        'jam_selesai' => $request->jam_selesai,
        'tempat'      => $request->tempat,
        'status'      => $request->status,
    ]);

    return redirect()
        ->route('rapat.show', $rapat->id)
        ->with('success', 'Jadwal rapat berhasil diperbarui.');
}

    public function destroy(Rapat $rapat)
    {
        $rapat->delete();

        return redirect()
            ->route('rapat.index')
            ->with('success', 'Jadwal rapat berhasil dihapus.');
    }
}