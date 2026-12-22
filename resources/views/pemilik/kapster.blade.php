<x-app-layout>
    <x-slot name="title">Data Kapster</x-slot>

    <div x-data="{ openEdit: false, editAction: '', editNama: '', editHp: '' }">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Data Kapster</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data kapster beserta akun login untuk memperbarui status layanan.</p>
        </div>

        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm mb-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-3">Tambah Kapster Baru</h3>
            <form method="POST" action="{{ route('pemilik.kapster.store') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Nama Kapster</label>
                    <input type="text" name="nama_kapster" required class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">No. HP</label>
                    <input type="text" name="no_hp" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Username Login</label>
                    <input type="text" name="username" required class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Password</label>
                    <input type="password" name="password" required class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#7A233E] text-white text-sm font-medium hover:bg-[#611c31]">
                    + Simpan Kapster
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 border-b">
                    <tr>
                        <th class="px-4 py-3">Nama Kapster</th>
                        <th class="px-4 py-3">No. HP</th>
                        <th class="px-4 py-3">Username</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($kapster as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $item->nama_kapster }}</td>
                            <td class="px-4 py-3">{{ $item->no_hp ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-500">{{ $item->pengguna->username ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded-full {{ $item->status_aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                                <button type="button"
                                    @click="
                                        openEdit = true;
                                        editAction = '{{ route('pemilik.kapster.update', $item) }}';
                                        editNama = '{{ addslashes($item->nama_kapster) }}';
                                        editHp = '{{ addslashes($item->no_hp ?? '') }}';
                                    "
                                    class="text-xs px-3 py-1.5 rounded-lg border border-[#7A233E]/30 text-[#7A233E] hover:bg-[#7A233E]/5">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('pemilik.kapster.toggle', $item) }}" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs px-3 py-1.5 rounded-lg border border-gray-300 hover:bg-gray-100">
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
            <div @click.away="openEdit = false" class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Edit Data Kapster</h3>
                <form :action="editAction" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Nama Kapster</label>
                        <input type="text" name="nama_kapster" x-model="editNama" required class="w-full rounded-lg border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">No. HP</label>
                        <input type="text" name="no_hp" x-model="editHp" class="w-full rounded-lg border-gray-300 text-sm">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openEdit = false" class="px-4 py-2 rounded-lg border border-gray-300 text-sm hover:bg-gray-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#7A233E] text-white text-sm font-medium hover:bg-[#611c31]">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
