<x-app-layout>
    <x-slot name="title">Data Kapster — TataSalon</x-slot>

    <div x-data="{ openEdit: false, editAction: '', editNama: '', editHp: '' }">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Data Kapster</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data kapster beserta akun login untuk memantau dan memperbarui layanan.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm mb-6">
            <h3 class="text-sm font-semibold text-[#63182E] mb-4">Tambah Kapster Baru</h3>
            <form method="POST" action="{{ route('pemilik.kapster.store') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Kapster</label>
                    <input type="text" name="nama_kapster" required placeholder="Contoh: Bella" class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">No. HP</label>
                    <input type="text" name="no_hp" placeholder="08xxxxxxxxxx" class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Username Login</label>
                    <input type="text" name="username" required placeholder="bella" class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Password</label>
                    <input type="password" name="password" required placeholder="••••••" class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#7A233E] text-white text-sm font-semibold hover:bg-[#611c31] shadow-sm transition">
                    + Simpan Kapster
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#FFF5F6] text-[#63182E] border-b border-[#FDE8EA]">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama Kapster</th>
                        <th class="px-5 py-3.5 font-semibold">No. HP</th>
                        <th class="px-5 py-3.5 font-semibold">Username</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($kapster as $item)
                        <tr class="hover:bg-[#FCF7F8] transition">
                            <td class="px-5 py-3.5 font-medium text-gray-900">{{ $item->nama_kapster }}</td>
                            <td class="px-5 py-3.5 text-gray-600">{{ $item->no_hp ?? '-' }}</td>
                            <td class="px-5 py-3.5 text-gray-500">{{ $item->pengguna->username ?? '-' }}</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $item->status_aktif ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                <button type="button"
                                    @click="
                                        openEdit = true;
                                        editAction = '{{ route('pemilik.kapster.update', $item) }}';
                                        editNama = '{{ addslashes($item->nama_kapster) }}';
                                        editHp = '{{ addslashes($item->no_hp ?? '') }}';
                                    "
                                    class="text-xs px-3.5 py-1.5 rounded-xl border border-[#7A233E]/25 text-[#7A233E] font-medium hover:bg-[#7A233E] hover:text-white transition">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('pemilik.kapster.toggle', $item) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs px-3.5 py-1.5 rounded-xl border border-gray-200 text-gray-600 hover:bg-gray-100 transition">
                                        {{ $item->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Modal Edit Kapster -->
        <div x-show="openEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div @click.away="openEdit = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Edit Data Kapster</h3>
                <form :action="editAction" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Kapster</label>
                        <input type="text" name="nama_kapster" x-model="editNama" required class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">No. HP</label>
                        <input type="text" name="no_hp" x-model="editHp" class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openEdit = false" class="px-4 py-2 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#7A233E] text-white text-sm font-semibold hover:bg-[#611c31]">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
