@extends('layout')

@section('title', isset($pemesanan) ? 'Edit Pemesanan' : 'Tambah Pemesanan')
@section('header-title', isset($pemesanan) ? 'Edit Pemesanan' : 'Tambah Pemesanan')

@section('content')
<div class="w-full max-w-2xl mx-auto p-6 bg-white shadow-lg rounded-xl">
    <h2 class="text-2xl font-bold mb-6 text-center">{{ isset($pemesanan) ? 'Edit' : 'Tambah' }} Pemesanan</h2>

    <form action="{{ isset($pemesanan) ? route('pemesanan.update', $pemesanan->id_pemesanan) : route('pemesanan.store') }}" method="POST">
        @csrf
        @if(isset($pemesanan))
            @method('PUT')
        @endif

        <div class="mb-4">
            <label for="id_pelanggan" class="block font-semibold mb-1">Nama Pemesan</label>
            <select id="id_pelanggan" name="id_pelanggan" class="w-full border rounded p-2" required>
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($pelanggan as $p)
                    <option value="{{ $p->id_pelanggan }}"
                        {{ old('id_pelanggan', $pemesanan->id_pelanggan ?? '') == $p->id_pelanggan ? 'selected' : '' }}>
                        {{ $p->nama }} ({{ $p->email }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="id_jadwal" class="block font-semibold mb-1">Jadwal (Film &amp; Studio)</label>
            <select id="id_jadwal" name="id_jadwal" class="w-full border rounded p-2" required>
                <option value="">-- Pilih Jadwal --</option>
                @foreach($jadwal as $j)
                    <option value="{{ $j->id_jadwal }}"
                        {{ old('id_jadwal', $pemesanan->id_jadwal ?? '') == $j->id_jadwal ? 'selected' : '' }}>
                        {{ $j->film->judul ?? '-' }} | {{ $j->studio->nama_studio ?? '-' }} | {{ \Carbon\Carbon::parse($j->waktu_pemutaran)->format('d M Y H:i') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="jumlah_tiket" class="block font-semibold mb-1">Jumlah Tiket</label>
            <input type="number" id="jumlah_tiket" name="jumlah_tiket" class="w-full border rounded p-2"
                value="{{ old('jumlah_tiket', $pemesanan->jumlah_tiket ?? '') }}" min="1" max="100" required>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('pemesanan.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">Kembali</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                {{ isset($pemesanan) ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
@endsection
