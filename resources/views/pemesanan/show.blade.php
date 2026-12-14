@extends('layout')

@section('title', 'Detail Pemesanan')
@section('header-title', 'Detail Pemesanan')

@section('content')
<div class="w-full max-w-lg mx-auto bg-white p-6 rounded-xl shadow-lg">
    <h2 class="text-2xl font-bold mb-6 text-center">Detail Pemesanan #{{ $pemesanan->id_pemesanan }}</h2>

    @php
        $totalHarga = $pemesanan->pembayaran->total_harga ?? $pemesanan->detailTiket->sum('harga');
    @endphp

    <div class="grid grid-cols-2 gap-4 mb-4">
        <div class="font-semibold text-gray-700">Nama Pemesan:</div>
        <div>{{ $pemesanan->pelanggan->nama ?? '-' }}</div>

        <div class="font-semibold text-gray-700">Email:</div>
        <div>{{ $pemesanan->pelanggan->email ?? '-' }}</div>

        <div class="font-semibold text-gray-700">Tanggal Pemesanan:</div>
        <div>{{ $pemesanan->created_at ? $pemesanan->created_at->format('d M Y H:i') : '-' }}</div>

        <div class="font-semibold text-gray-700">Film:</div>
        <div>{{ $pemesanan->jadwal->film->judul ?? '-' }}</div>

        <div class="font-semibold text-gray-700">Studio:</div>
        <div>{{ $pemesanan->jadwal->studio->nama_studio ?? '-' }}</div>

        <div class="font-semibold text-gray-700">Waktu Pemutaran:</div>
        <div>{{ $pemesanan->jadwal && $pemesanan->jadwal->waktu_pemutaran ? \Carbon\Carbon::parse($pemesanan->jadwal->waktu_pemutaran)->format('d M Y H:i') : '-' }}</div>

        <div class="font-semibold text-gray-700">Jumlah Tiket:</div>
        <div>{{ $pemesanan->jumlah_tiket }}</div>

        <div class="font-semibold text-gray-700">Total Harga:</div>
        <div>
            @if($totalHarga > 0)
                Rp {{ number_format($totalHarga, 0, ',', '.') }}
            @else
                <span class="text-gray-500">Belum ada pembayaran</span>
            @endif
        </div>
    </div>

    <div class="mt-6 flex justify-center gap-4">
        <a href="{{ route('pemesanan.index') }}"
           class="flex-1 text-center px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
            Kembali
        </a>
        <a href="{{ route('pemesanan.edit', $pemesanan->id_pemesanan) }}"
           class="flex-1 text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Edit
        </a>
    </div>
</div>
@endsection
