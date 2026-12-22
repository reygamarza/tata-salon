<x-app-layout>
    <x-slot name="title">Kelola Akun — TataSalon</x-slot>

    <div x-data="{ openReset: false, resetAction: '', resetUser: '' }">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Kelola Akun & Hak Akses</h2>
            <p class="text-sm text-gray-500 mt-1">Tambah akun Kasir/Pemilik dan reset password pengguna. (Akun Kapster dibuat lewat menu Data Kapster).</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm mb-6">
            <h3 class="text-sm font-semibold text-[#63182E] mb-4">Tambah Akun Baru (Kasir / Pemilik)</h3>
            <form method="POST" action="{{ route('pemilik.akun.store') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required placeholder="Nama lengkap" class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Username</label>
                    <input type="text" name="username" required placeholder="kasir2" class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Password</label>
                    <input type="password" name="password" required placeholder="••••••" class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Role</label>
                    <select name="role" class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                        <option value="Kasir">Kasir</option>
                        <option value="Pemilik">Pemilik</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#7A233E] text-white text-sm font-semibold hover:bg-[#611c31] shadow-sm transition">
                    + Simpan Akun
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#FFF5F6] text-[#63182E] border-b border-[#FDE8EA]">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama Lengkap</th>
                        <th class="px-5 py-3.5 font-semibold">Username</th>
                        <th class="px-5 py-3.5 font-semibold">Role</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($akun as $user)
                        <tr class="hover:bg-[#FCF7F8] transition">
                            <td class="px-5 py-3.5 font-medium text-gray-900">{{ $user->nama_lengkap }}</td>
                            <td class="px-5 py-3.5 text-gray-600">{{ $user->username }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 text-xs rounded-full bg-[#FFF5F6] border border-[#FDE8EA] text-[#7A233E] font-semibold">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <button type="button"
                                    @click="
                                        openReset = true;
                                        resetAction = '{{ route('pemilik.akun.reset', $user) }}';
                                        resetUser = '{{ addslashes($user->username) }}';
                                    "
                                    class="text-xs px-3.5 py-1.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-100 transition">
                                    Reset Password
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Modal Reset Password -->
        <div x-show="openReset" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div @click.away="openReset = false" class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-xl">
                <h3 class="text-lg font-bold text-gray-900 mb-1">Reset Password</h3>
                <p class="text-xs text-gray-500 mb-4">Username: <strong class="text-[#7A233E]" x-text="resetUser"></strong></p>
                <form :action="resetAction" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Password Baru (min. 6 karakter)</label>
                        <input type="password" name="password" minlength="6" required class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openReset = false" class="px-4 py-2 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#7A233E] text-white text-sm font-semibold hover:bg-[#611c31]">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
