<x-app-layout>
    <x-slot name="title">Data Kapster</x-slot>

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
                        <td class="px-4 py-3 text-right">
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
</x-app-layout>
