<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'TataSalon' }} — Sistem Manajemen Salon</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F8F5F6] text-gray-800">
    <div class="min-h-screen flex">
        <!-- Sidebar Maroon -->
        <aside class="w-64 bg-[#7A233E] text-white flex flex-col justify-between shrink-0">
            <div>
                <div class="px-6 py-6 border-b border-white/15">
                    <h1 class="text-xl font-bold tracking-wide">TataSalon</h1>
                    <p class="text-xs text-white/75 mt-1">
                        Login sebagai: <span class="font-semibold text-white">{{ auth()->user()->role }}</span>
                    </p>
                </div>

                <nav class="px-3 py-4 space-y-1 text-sm">
                    @if(auth()->user()->role === 'Pemilik')
                        <a href="{{ route('pemilik.rekap') }}"
                           class="block px-4 py-2.5 rounded-lg transition {{ request()->routeIs('pemilik.rekap') ? 'bg-white/20 font-semibold' : 'text-white/85 hover:bg-white/10' }}">
                            Rekap Harian
                        </a>
                        <a href="{{ route('pemilik.layanan') }}"
                           class="block px-4 py-2.5 rounded-lg transition {{ request()->routeIs('pemilik.layanan') ? 'bg-white/20 font-semibold' : 'text-white/85 hover:bg-white/10' }}">
                            Data Layanan
                        </a>
                        <a href="{{ route('pemilik.kapster') }}"
                           class="block px-4 py-2.5 rounded-lg transition {{ request()->routeIs('pemilik.kapster') ? 'bg-white/20 font-semibold' : 'text-white/85 hover:bg-white/10' }}">
                            Data Kapster
                        </a>
                        <a href="{{ route('pemilik.akun') }}"
                            class="block px-4 py-2.5 rounded-lg transition {{ request()->routeIs('pemilik.akun') ? 'bg-white/20 font-semibold' : 'text-white/85 hover:bg-white/10' }}">
                            Kelola Akun
                        </a>
                    @elseif(auth()->user()->role === 'Kasir')
                        <a href="{{ route('kasir.jadwal') }}"
                           class="block px-4 py-2.5 rounded-lg transition {{ request()->routeIs('kasir.jadwal') ? 'bg-white/20 font-semibold' : 'text-white/85 hover:bg-white/10' }}">
                            Jadwal & Antrean
                        </a>
                        <a href="{{ route('kasir.kunjungan.baru') }}"
                           class="block px-4 py-2.5 rounded-lg transition {{ request()->routeIs('kasir.kunjungan.baru') ? 'bg-white/20 font-semibold' : 'text-white/85 hover:bg-white/10' }}">
                            + Kunjungan Baru
                        </a>
                    @elseif(auth()->user()->role === 'Kapster')
                        <a href="{{ route('kapster.antrean') }}"
                           class="block px-4 py-2.5 rounded-lg transition {{ request()->routeIs('kapster.antrean') ? 'bg-white/20 font-semibold' : 'text-white/85 hover:bg-white/10' }}">
                            Antrean Saya
                        </a>
                    @endif
                </nav>
            </div>

            <div class="p-4 border-t border-white/15">
                <p class="text-xs text-white/75 mb-2 truncate">{{ auth()->user()->nama_lengkap }}</p>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 text-xs rounded-lg bg-white/10 hover:bg-white/20 transition">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-y-auto">
            @if(session('success'))
                <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
