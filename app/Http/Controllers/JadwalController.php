<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Film;
use App\Models\Studio;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::with(['film', 'studio'])->orderByDesc('id_jadwal')->get();
        return view('jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        $film = Film::all();
        $studio = Studio::all();
        $jadwal = null;

        return view('jadwal.form', compact('jadwal', 'film', 'studio'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_film' => 'required|exists:film,id_film',
            'id_studio' => 'required|exists:studio,id_studio',
            'waktu_pemutaran' => 'required|date',
        ]);

        Jadwal::create($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function show($id)
    {
        $jadwal = Jadwal::with(['film', 'studio'])->findOrFail($id);
        return view('jadwal.show', compact('jadwal'));
    }

    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $film = Film::all();
        $studio = Studio::all();

        return view('jadwal.form', compact('jadwal', 'film', 'studio'));
    }

    public function update(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);

        $validated = $request->validate([
            'id_film' => 'required|exists:film,id_film',
            'id_studio' => 'required|exists:studio,id_studio',
            'waktu_pemutaran' => 'required|date',
        ]);

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Jadwal::destroy($id);
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
