<x-app-layout>
    <x-slot name="title">Akun Saya — TataSalon</x-slot>

    <div class="max-w-md mx-auto space-y-5">
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center gap-4">
            <div class="w-14 h-14 rounded-full bg-[#7A233E] text-white flex items-center justify-center font-bold text-xl shadow-inner">
                {{ substr($kapster->nama_kapster, 0, 1) }}
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900">{{ $kapster->nama_kapster }}</h2>
                <p class="text-xs text-gray-500">Username: <strong class="text-gray-700">{{ $user->username }}</strong></p>
                <p class="text-xs text-gray-500">No. HP: {{ $kapster->no_hp ?? '-' }}</p>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-gray-900">Ganti Password</h3>
            <form method="POST" action="{{ route('kapster.akun.password') }}" class="space-y-3">
                @csrf
                @method('PATCH')
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Password Lama</label>
                    <input type="password" name="password_lama" required class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Password Baru</label>
                    <input type="password" name="password_baru" minlength="6" required class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_baru_confirmation" minlength="6" required class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-[#7A233E] hover:bg-[#611c31] text-white text-sm font-semibold shadow-sm transition">
                    Simpan Password
                </button>
            </form>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-3 rounded-2xl border border-rose-200 bg-rose-50 text-rose-700 text-sm font-semibold hover:bg-rose-100 transition">
                Keluar Akun
            </button>
        </form>
    </div>
</x-app-layout>
