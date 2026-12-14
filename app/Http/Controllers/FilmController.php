<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index()
    {
        $film = Film::orderByDesc('id_film')->get();
        return view('film.index', compact('film'));
    }

    public function create()
    {
        return view('film.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'durasi' => 'required|integer|min:1|max:1000',
            'genre' => 'required|string|max:100',
            'rating' => 'required|numeric|min:0|max:10',
        ]);

        Film::create($validated);
        return redirect()->route('film.index')->with('success', 'Film berhasil ditambahkan.');
    }

    public function show($id)
    {
        $film = Film::with('jadwal.studio')->findOrFail($id);
        return view('film.show', compact('film'));
    }

    public function edit($id)
    {
        $film = Film::findOrFail($id);
        return view('film.form', compact('film'));
    }

    public function update(Request $request, $id)
    {
        $film = Film::findOrFail($id);

        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'durasi' => 'required|integer|min:1|max:1000',
            'genre' => 'required|string|max:100',
            'rating' => 'required|numeric|min:0|max:10',
        ]);

        $film->update($validated);
        return redirect()->route('film.index')->with('success', 'Film berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Film::destroy($id);
        return redirect()->route('film.index')->with('success', 'Film berhasil dihapus.');
    }
}
