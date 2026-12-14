@extends('layout')

@section('title', isset($detail) ? 'Edit Detail Tiket' : 'Tambah Detail Tiket')
@section('header-title', isset($detail) ? 'Edit Detail Tiket' : 'Tambah Detail Tiket')

@section('content')
<div class="w-full max-w-2xl bg-white p-6 rounded-lg shadow-lg mx-auto">
    <h1 class="text-2xl font-bold mb-6 text-center">{{ isset($detail) ? 'Edit Detail Tiket' : 'Tambah Detail Tiket' }}</h1>

    <form action="{{ isset($detail) ? route('detail-tiket.update', $detail->id) : route('detail-tiket.store') }}" method="POST" class="space-y-4">
        @csrf
        @if(isset($detail))
            @method('PUT')
        @endif

        <div>
            <label for="id_pemesanan" class="block font-medium mb-1">Pemesanan</label>
            <select name="id_pemesanan" id="id_pemesanan" class="border rounded px-3 py-2 w-full" required>
                <option value="">-- Pilih Pemesanan --</option>
                @foreach($pemesanan as $p)
                    <option value="{{ $p->id_pemesanan }}" {{ old('id_pemesanan', $detail->id_pemesanan ?? '') == $p->id_pemesanan ? 'selected' : '' }}>
                        #{{ $p->id_pemesanan }} - {{ $p->pelanggan->nama ?? '-' }} ({{ $p->jadwal->film->judul ?? '-' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="kategori_tiket" class="block font-medium mb-1">Kategori Tiket</label>
            <input type="text" name="kategori_tiket" id="kategori_tiket" placeholder="Contoh: Reguler, VIP, Premiere" value="{{ old('kategori_tiket', $detail->kategori_tiket ?? '') }}" class="border rounded px-3 py-2 w-full" required>
        </div>

        <div>
            <label for="harga" class="block font-medium mb-1">Harga (Rp)</label>
            <input type="number" min="0" name="harga" id="harga" value="{{ old('harga', $detail->harga ?? '') }}" class="border rounded px-3 py-2 w-full" required>
        </div>

        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('detail-tiket.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">Batal</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                {{ isset($detail) ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
@endsection
