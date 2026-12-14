<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\DetailTiketController;
use App\Models\Film;
use App\Models\Studio;
use App\Models\Jadwal;
use App\Models\Pelanggan;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\DetailTiket;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        $stats = [
            'film' => Film::count(),
            'studio' => Studio::count(),
            'jadwal' => Jadwal::count(),
            'pelanggan' => Pelanggan::count(),
            'pemesanan' => Pemesanan::count(),
            'pembayaran' => Pembayaran::count(),
            'detail_tiket' => DetailTiket::count(),
        ];

        return view('dashboard', compact('stats'));
    })->name('dashboard');

    Route::resource('film', FilmController::class);
    Route::resource('studio', StudioController::class);
    Route::resource('jadwal', JadwalController::class);
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('pemesanan', PemesananController::class);
    Route::resource('pembayaran', PembayaranController::class);
    Route::resource('detail-tiket', DetailTiketController::class);
});
