<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'TataSalon' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        @media print { .print\:hidden { display: none !important; } }
    </style>
</head>
<body class="bg-[#FCF7F8] font-sans text-gray-800 antialiased min-h-screen flex flex-col md:flex-row">

    <!-- DESKTOP SIDEBAR (Tersembunyi di mobile untuk Kapster) -->
    <aside class="hidden md:flex md:w-64 bg-[#63182E] text-white flex-col flex-shrink-0 min-h-screen shadow-lg">
        <div class="p-6 border-b border-white/10 flex items-center gap-3">
            <div class="p-2 bg-white/15 rounded-xl">
                <!-- Gunting / Sisir Icon -->
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-4.879-4.879L15 13m4 4l1-1M6.343 17.657l-.707-.707m0 0a3 3 0 114.243-4.243 3 3 0 01-4.243 4.243zM17.657 6.343a3 3 0 11-4.243 4.243 3 3 0 014.243-4.243z"></path>
                </svg>
            </div>
            <div>
                <h1 class="font-bold text-lg tracking-wide">TataSalon</h1>
                <p class="text-[10px] text-white/60">Manajemen & POS</p>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-1.5">
            @if(auth()->user()->role === 'Pemilik')
                <div class="text-[10px] uppercase tracking-wider text-white/40 px-3 mb-2">Menu Pemilik</div>
                <a href="{{ route('pemilik.rekap') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('pemilik.rekap') ? 'bg-white/15 font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Rekap Harian</span>
                </a>
                <a href="{{ route('pemilik.layanan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('pemilik.layanan') ? 'bg-white/15 font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Data Layanan</span>
                </a>
                <a href="{{ route('pemilik.kapster') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('pemilik.kapster') ? 'bg-white/15 font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Data Kapster</span>
                </a>
                <a href="{{ route('pemilik.akun') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('pemilik.akun') ? 'bg-white/15 font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Kelola Akun</span>
                </a>
            @elseif(auth()->user()->role === 'Kasir')
                <div class="text-[10px] uppercase tracking-wider text-white/40 px-3 mb-2">Menu Kasir</div>
                <a href="{{ route('kasir.jadwal') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('kasir.jadwal') ? 'bg-white/15 font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Jadwal & Antrean</span>
                </a>
                <a href="{{ route('kasir.kunjungan.baru') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('kasir.kunjungan.baru') ? 'bg-white/15 font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <span>+ Kunjungan Baru</span>
                </a>
            @elseif(auth()->user()->role === 'Kapster')
                <div class="text-[10px] uppercase tracking-wider text-white/40 px-3 mb-2">Menu Kapster</div>
                <a href="{{ route('kapster.antrean') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('kapster.antrean') ? 'bg-white/15 font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Antrean Saya</span>
                </a>
                <a href="{{ route('kapster.riwayat') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('kapster.riwayat') ? 'bg-white/15 font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Riwayat Jasa</span>
                </a>
                <a href="{{ route('kapster.akun') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('kapster.akun') ? 'bg-white/15 font-semibold text-white' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                    <span>Akun Saya</span>
                </a>
            @endif
        </nav>

        <div class="p-4 border-t border-white/10">
            <div class="flex items-center justify-between mb-2 px-2">
                <div class="text-xs">
                    <p class="font-medium truncate text-white">{{ auth()->user()->nama_lengkap }}</p>
                    <p class="text-[10px] text-white/60">{{ auth()->user()->role }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-xs text-red-200 hover:bg-red-900/40 hover:text-white transition">
                    Keluar Akun
                </button>
            </form>
        </div>
    </aside>

    <!-- MOBILE HEADER (Muncul di HP) -->
    <header class="md:hidden bg-[#63182E] text-white px-5 py-4 flex items-center justify-between shadow-md print:hidden">
        <div class="flex items-center gap-2">
            <span class="text-lg font-bold tracking-wide">TataSalon</span>
            <span class="text-[10px] bg-white/20 px-2 py-0.5 rounded-full">{{ auth()->user()->role }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button type="submit" class="text-xs text-red-200 hover:text-white">Keluar</button>
        </form>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-4 md:p-8 overflow-y-auto pb-24 md:pb-8">
        @if(session('success'))
            <div class="mb-5 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm flex items-center gap-2">
                <span>✓</span> {{ session('success') }}
            </div>
        @endif
        @if($errors->any())
            <div class="mb-5 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>

    <!-- MOBILE BOTTOM NAVIGATION (Khusus Kapster di Layar Kecil) -->
    @if(auth()->user()->role === 'Kapster')
        <nav class="md:hidden fixed bottom-0 inset-x-0 bg-white border-t border-gray-200 flex justify-around py-2.5 shadow-lg z-40 print:hidden">
            <a href="{{ route('kapster.antrean') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('kapster.antrean') ? 'text-[#7A233E]' : 'text-gray-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <span class="text-[10px] font-medium">Antrean</span>
            </a>
            <a href="{{ route('kapster.riwayat') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('kapster.riwayat') ? 'text-[#7A233E]' : 'text-gray-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-[10px] font-medium">Riwayat</span>
            </a>
            <a href="{{ route('kapster.akun') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('kapster.akun') ? 'text-[#7A233E]' : 'text-gray-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="text-[10px] font-medium">Akun</span>
            </a>
        </nav>
    @endif

</body>
</html>
