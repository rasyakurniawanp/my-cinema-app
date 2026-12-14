<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pelanggan;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class PemesananController extends Controller
{
    public function index()
    {
        $pemesanan = Pemesanan::with(['pelanggan', 'jadwal.film', 'jadwal.studio'])
            ->orderByDesc('id_pemesanan')
            ->get();

        return view('pemesanan.index', compact('pemesanan'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        $jadwal = Jadwal::with(['film', 'studio'])->get();

        return view('pemesanan.form', compact('pelanggan', 'jadwal'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_jadwal' => 'required|exists:jadwal,id_jadwal',
            'jumlah_tiket' => 'required|integer|min:1|max:100',
        ]);

        Pemesanan::create($validated);
        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil dibuat.');
    }

    public function show($id)
    {
        $pemesanan = Pemesanan::with([
            'pelanggan',
            'jadwal.film',
            'jadwal.studio',
            'pembayaran',
            'detailTiket',
        ])->findOrFail($id);

        return view('pemesanan.show', compact('pemesanan'));
    }

    public function edit($id)
    {
        $pemesanan = Pemesanan::findOrFail($id);
        $pelanggan = Pelanggan::all();
        $jadwal = Jadwal::with(['film', 'studio'])->get();

        return view('pemesanan.form', compact('pemesanan', 'pelanggan', 'jadwal'));
    }

    public function update(Request $request, $id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        $validated = $request->validate([
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'id_jadwal' => 'required|exists:jadwal,id_jadwal',
            'jumlah_tiket' => 'required|integer|min:1|max:100',
        ]);

        $pemesanan->update($validated);
        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Pemesanan::destroy($id);
        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil dihapus.');
    }
}
