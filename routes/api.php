<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Models\Film;
use App\Models\Pemesanan;

Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        $dbStatus = 'connected';
    } catch (\Throwable $e) {
        $dbStatus = 'error';
    }

    return response()->json([
        'status' => $dbStatus === 'connected' ? 'ok' : 'degraded',
        'database' => $dbStatus,
        'server' => gethostname(),
        'timestamp' => now()->toIso8601String(),
    ], $dbStatus === 'connected' ? 200 : 500);
});

Route::get('/films', function () {
    return response()->json(Film::all());
});

Route::get('/films/{id}', function ($id) {
    return response()->json(Film::with('jadwal.studio')->findOrFail($id));
});

Route::get('/pemesanan', function () {
    return response()->json(
        Pemesanan::with(['pelanggan', 'jadwal.film', 'jadwal.studio', 'pembayaran'])->get()
    );
});

Route::get('/pemesanan/{id}', function ($id) {
    return response()->json(
        Pemesanan::with(['pelanggan', 'jadwal.film', 'jadwal.studio', 'pembayaran', 'detailTiket'])->findOrFail($id)
    );
});
