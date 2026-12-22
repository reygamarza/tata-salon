<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Selamat datang kembali</h2>
        <p class="text-sm text-gray-500 mt-1">Silakan masuk menggunakan akun Anda.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if ($errors->any())
        <div class="mb-4 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4" x-data="{ showPass: false }">
        @csrf

        <!-- Username -->
        <div>
            <label for="username" class="block text-xs font-semibold text-gray-700 mb-1.5">Username</label>
            <input
                id="username"
                type="text"
                name="username"
                value="{{ old('username') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="Masukkan username"
                class="w-full rounded-xl border-gray-200 text-sm py-2.5 px-3.5 focus:border-[#7A233E] focus:ring-[#7A233E]"
            />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-xs font-semibold text-gray-700 mb-1.5">Password</label>
            <div class="relative">
                <input
                    id="password"
                    :type="showPass ? 'text' : 'password'"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="w-full rounded-xl border-gray-200 text-sm py-2.5 pl-3.5 pr-11 focus:border-[#7A233E] focus:ring-[#7A233E]"
                />
                <button
                    type="button"
                    @click="showPass = !showPass"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-[#7A233E] transition"
                    aria-label="Lihat atau sembunyikan password"
                >
                    <svg x-show="!showPass" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <svg x-show="showPass" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Remember Me & Info Reset -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#7A233E] shadow-sm focus:ring-[#7A233E]" name="remember">
                <span class="text-xs text-gray-600">Ingat saya</span>
            </label>
            <span class="text-[11px] text-gray-400">Lupa password? Hubungi Pemilik</span>
        </div>

        <button
            type="submit"
            class="w-full py-3 rounded-xl bg-[#7A233E] hover:bg-[#611c31] text-white text-sm font-bold shadow-md transition active:scale-[0.99]"
        >
            Masuk ke TataSalon
        </button>
    </form>
</x-guest-layout>
