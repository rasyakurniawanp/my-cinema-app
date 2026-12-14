@extends('layout')

@section('title', isset($film) ? 'Edit Film' : 'Tambah Film')
@section('header-title', isset($film) ? 'Edit Film' : 'Tambah Film')

@section('content')
<div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-md mx-auto">
    <h1 class="text-2xl font-bold mb-6 text-center">{{ isset($film) ? 'Edit Film' : 'Tambah Film' }}</h1>

    <form action="{{ isset($film) ? route('film.update', $film->id_film) : route('film.store') }}" method="POST">
        @csrf
        @if(isset($film))
            @method('PUT')
        @endif

        <div class="mb-4">
            <label for="judul" class="block mb-2 font-semibold">Judul</label>
            <input type="text" name="judul" id="judul" value="{{ old('judul', $film->judul ?? '') }}"
                   class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label for="durasi" class="block mb-2 font-semibold">Durasi (menit)</label>
            <input type="number" name="durasi" id="durasi" min="1" max="1000" value="{{ old('durasi', $film->durasi ?? '') }}"
                   class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label for="genre" class="block mb-2 font-semibold">Genre</label>
            <input type="text" name="genre" id="genre" value="{{ old('genre', $film->genre ?? '') }}"
                   class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="mb-4">
            <label for="rating" class="block mb-2 font-semibold">Rating (0 - 10)</label>
            <input type="number" step="0.1" min="0" max="10" name="rating" id="rating" value="{{ old('rating', $film->rating ?? '') }}"
                   class="border rounded px-3 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500" required>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('film.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">
                Kembali
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                {{ isset($film) ? 'Update' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
@endsection
