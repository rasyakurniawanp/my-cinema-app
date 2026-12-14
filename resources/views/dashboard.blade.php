@extends('layout')

@section('title', 'Dashboard Bioskop')
@section('header-title', 'Dashboard Aplikasi Bioskop')

@section('content')
<div class="w-full">
    <div class="bg-white p-6 rounded-lg shadow mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="text-gray-600 text-sm">Pilih modul di bawah ini untuk mengelola data bioskop.</p>
        </div>
        <span class="inline-block px-3 py-1 text-xs font-semibold bg-blue-100 text-blue-800 rounded-full">
            Host: {{ gethostname() }}
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-5">
        <a class="bg-white p-6 rounded-lg shadow hover:shadow-md transition text-center block" href="{{ route('film.index') }}">
            <i class="fas fa-film text-4xl text-blue-600 mb-3"></i>
            <div class="font-semibold text-gray-800 text-lg">Film</div>
            <div class="text-sm text-gray-500 mt-1">{{ $stats['film'] ?? 0 }} data</div>
        </a>

        <a class="bg-white p-6 rounded-lg shadow hover:shadow-md transition text-center block" href="{{ route('studio.index') }}">
            <i class="fas fa-building text-4xl text-blue-600 mb-3"></i>
            <div class="font-semibold text-gray-800 text-lg">Studio</div>
            <div class="text-sm text-gray-500 mt-1">{{ $stats['studio'] ?? 0 }} data</div>
        </a>

        <a class="bg-white p-6 rounded-lg shadow hover:shadow-md transition text-center block" href="{{ route('jadwal.index') }}">
            <i class="fas fa-clock text-4xl text-blue-600 mb-3"></i>
            <div class="font-semibold text-gray-800 text-lg">Jadwal</div>
            <div class="text-sm text-gray-500 mt-1">{{ $stats['jadwal'] ?? 0 }} data</div>
        </a>

        <a class="bg-white p-6 rounded-lg shadow hover:shadow-md transition text-center block" href="{{ route('pelanggan.index') }}">
            <i class="fas fa-users text-4xl text-blue-600 mb-3"></i>
            <div class="font-semibold text-gray-800 text-lg">Pelanggan</div>
            <div class="text-sm text-gray-500 mt-1">{{ $stats['pelanggan'] ?? 0 }} data</div>
        </a>

        <a class="bg-white p-6 rounded-lg shadow hover:shadow-md transition text-center block" href="{{ route('pemesanan.index') }}">
            <i class="fas fa-ticket-alt text-4xl text-blue-600 mb-3"></i>
            <div class="font-semibold text-gray-800 text-lg">Pemesanan</div>
            <div class="text-sm text-gray-500 mt-1">{{ $stats['pemesanan'] ?? 0 }} data</div>
        </a>

        <a class="bg-white p-6 rounded-lg shadow hover:shadow-md transition text-center block" href="{{ route('pembayaran.index') }}">
            <i class="fas fa-credit-card text-4xl text-blue-600 mb-3"></i>
            <div class="font-semibold text-gray-800 text-lg">Pembayaran</div>
            <div class="text-sm text-gray-500 mt-1">{{ $stats['pembayaran'] ?? 0 }} data</div>
        </a>

        <a class="bg-white p-6 rounded-lg shadow hover:shadow-md transition text-center block" href="{{ route('detail-tiket.index') }}">
            <i class="fas fa-receipt text-4xl text-blue-600 mb-3"></i>
            <div class="font-semibold text-gray-800 text-lg">Detail Tiket</div>
            <div class="text-sm text-gray-500 mt-1">{{ $stats['detail_tiket'] ?? 0 }} data</div>
        </a>
    </div>
</div>
@endsection
