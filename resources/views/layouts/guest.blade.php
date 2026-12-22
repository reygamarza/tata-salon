<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'TataSalon') }} — Masuk</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
        <style>
            [x-cloak] { display: none !important; }
        </style>
    </head>
    <body class="font-sans text-gray-800 antialiased bg-[#FCF7F8] min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl border border-[#FDE8EA] overflow-hidden grid grid-cols-1 md:grid-cols-2">
            <!-- Sisi Kiri: Branding Salon (Tampil di Desktop) -->
            <div class="hidden md:flex flex-col justify-between bg-[#63182E] text-white p-10 relative overflow-hidden">
                <div class="absolute -top-16 -right-16 w-56 h-56 bg-white/5 rounded-full"></div>
                <div class="absolute -bottom-20 -left-16 w-64 h-64 bg-white/5 rounded-full"></div>

                <div class="relative z-10 flex items-center gap-3">
                    <div class="p-2.5 bg-white/15 rounded-2xl">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-4.879-4.879L15 13m4 4l1-1M6.343 17.657l-.707-.707m0 0a3 3 0 114.243-4.243 3 3 0 01-4.243 4.243zM17.657 6.343a3 3 0 11-4.243 4.243 3 3 0 014.243-4.243z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold tracking-wide">TataSalon</h1>
                        <p class="text-[11px] text-white/70">Manajemen & POS Salon</p>
                    </div>
                </div>

                <div class="relative z-10 space-y-3">
                    <h2 class="text-3xl font-bold leading-snug">
                        Kelola antrean, kapster, dan transaksi dalam satu tempat.
                    </h2>
                    <p class="text-sm text-white/75 leading-relaxed">
                        Sistem operasional harian untuk Pemilik, Kasir, dan Kapster agar pelayanan lebih rapi dan cepat.
                    </p>
                </div>

                <div class="relative z-10 text-xs text-white/50">
                    &copy; {{ date('Y') }} TataSalon. All rights reserved.
                </div>
            </div>

            <!-- Sisi Kanan: Slot Konten (Form Login) -->
            <div class="p-8 sm:p-10 flex flex-col justify-center">
                <!-- Header Mobile -->
                <div class="flex md:hidden items-center gap-3 mb-6">
                    <div class="p-2.5 bg-[#63182E] rounded-2xl text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-4.879-4.879L15 13m4 4l1-1M6.343 17.657l-.707-.707m0 0a3 3 0 114.243-4.243 3 3 0 01-4.243 4.243zM17.657 6.343a3 3 0 11-4.243 4.243 3 3 0 014.243-4.243z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-[#63182E]">TataSalon</h1>
                        <p class="text-[11px] text-gray-500">Manajemen & POS Salon</p>
                    </div>
                </div>

                {{ $slot }}
            </div>
        </div>
    </body>
</html>
