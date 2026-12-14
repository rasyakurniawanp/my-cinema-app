<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use Illuminate\Http\Request;

class StudioController extends Controller
{
    public function index()
    {
        $studio = Studio::orderByDesc('id_studio')->get();
        return view('studio.index', compact('studio'));
    }

    public function create()
    {
        return view('studio.form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_studio' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1|max:10000',
        ]);

        Studio::create($validated);
        return redirect()->route('studio.index')->with('success', 'Studio berhasil ditambahkan.');
    }

    public function show($id)
    {
        $studio = Studio::findOrFail($id);
        return view('studio.show', compact('studio'));
    }

    public function edit($id)
    {
        $studio = Studio::findOrFail($id);
        return view('studio.form', compact('studio'));
    }

    public function update(Request $request, $id)
    {
        $studio = Studio::findOrFail($id);

        $validated = $request->validate([
            'nama_studio' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1|max:10000',
        ]);

        $studio->update($validated);
        return redirect()->route('studio.index')->with('success', 'Studio berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Studio::destroy($id);
        return redirect()->route('studio.index')->with('success', 'Studio berhasil dihapus.');
    }
}
