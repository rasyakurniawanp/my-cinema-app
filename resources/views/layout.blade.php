<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Cinema App')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    {{-- Header & Navigasi --}}
    <header class="bg-blue-600 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="text-2xl font-bold hover:text-blue-100">
                    <i class="fas fa-film mr-2"></i>@yield('header-title', 'My Cinema App')
                </a>
                @auth
                    <p class="text-sm text-blue-100">Login sebagai: {{ auth()->user()->name }}</p>
                @endauth
            </div>

            @auth
            <nav class="flex flex-wrap items-center gap-2 text-sm">
                <a href="{{ route('dashboard') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('dashboard') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-700' }}">Dashboard</a>
                <a href="{{ route('film.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('film.*') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-700' }}">Film</a>
                <a href="{{ route('studio.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('studio.*') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-700' }}">Studio</a>
                <a href="{{ route('jadwal.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('jadwal.*') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-700' }}">Jadwal</a>
                <a href="{{ route('pelanggan.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('pelanggan.*') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-700' }}">Pelanggan</a>
                <a href="{{ route('pemesanan.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('pemesanan.*') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-700' }}">Pemesanan</a>
                <a href="{{ route('pembayaran.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('pembayaran.*') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-700' }}">Pembayaran</a>
                <a href="{{ route('detail-tiket.index') }}" class="px-3 py-1.5 rounded {{ request()->routeIs('detail-tiket.*') ? 'bg-blue-800 font-semibold' : 'hover:bg-blue-700' }}">Detail Tiket</a>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded bg-red-500 hover:bg-red-600 text-white font-medium ml-1">
                        <i class="fas fa-sign-out-alt mr-1"></i>Logout
                    </button>
                </form>
            </nav>
            @endauth
        </div>
    </header>

    {{-- Konten utama --}}
    <main class="flex-grow p-6">
        <div class="max-w-5xl mx-auto">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded bg-green-100 border border-green-400 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 px-4 py-3 rounded bg-red-100 border border-red-400 text-red-800">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 px-4 py-3 rounded bg-red-100 border border-red-400 text-red-800">
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="flex justify-center">
                @yield('content')
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="text-center text-gray-500 text-sm p-4 border-t bg-white">
        &copy; {{ date('Y') }} My Cinema App &middot; Server: {{ gethostname() }}
    </footer>

</body>
</html>
