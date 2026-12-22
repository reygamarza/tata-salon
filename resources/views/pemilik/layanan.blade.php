<x-app-layout>
    <x-slot name="title">Data Layanan — TataSalon</x-slot>

    <div x-data="{ openEdit: false, editAction: '', editNama: '', editHarga: '', editDurasi: '', editAktif: true }">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Data Layanan</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola daftar layanan, harga, dan durasi standar pengerjaan.</p>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm mb-6">
            <h3 class="text-sm font-semibold text-[#63182E] mb-4">Tambah Layanan Baru</h3>
            <form method="POST" action="{{ route('pemilik.layanan.store') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Layanan</label>
                    <input type="text" name="nama_layanan" required placeholder="Contoh: Creambath" class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Harga (Rp)</label>
                    <input type="number" name="harga" min="0" required placeholder="80000" class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Durasi (menit)</label>
                    <input type="number" name="durasi_menit" min="5" required placeholder="60" class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                </div>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#7A233E] text-white text-sm font-semibold hover:bg-[#611c31] shadow-sm transition">
                    + Simpan Layanan
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#FFF5F6] text-[#63182E] border-b border-[#FDE8EA]">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Nama Layanan</th>
                        <th class="px-5 py-3.5 font-semibold">Harga</th>
                        <th class="px-5 py-3.5 font-semibold">Durasi</th>
                        <th class="px-5 py-3.5 font-semibold">Status</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($layanan as $item)
                        <tr class="hover:bg-[#FCF7F8] transition">
                            <td class="px-5 py-3.5 font-medium text-gray-900">{{ $item->nama_layanan }}</td>
                            <td class="px-5 py-3.5 font-medium text-[#7A233E]">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="px-5 py-3.5 text-gray-600">{{ $item->durasi_menit }} menit</td>
                            <td class="px-5 py-3.5">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full {{ $item->status_aktif ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-gray-100 text-gray-500' }}">
                                    {{ $item->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right space-x-1.5 whitespace-nowrap">
                                <button type="button"
                                    @click="
                                        openEdit = true;
                                        editAction = '{{ route('pemilik.layanan.update', $item) }}';
                                        editNama = '{{ addslashes($item->nama_layanan) }}';
                                        editHarga = '{{ (int) $item->harga }}';
                                        editDurasi = '{{ $item->durasi_menit }}';
                                        editAktif = {{ $item->status_aktif ? 'true' : 'false' }};
                                    "
                                    class="text-xs px-3.5 py-1.5 rounded-xl border border-[#7A233E]/25 text-[#7A233E] font-medium hover:bg-[#7A233E] hover:text-white transition">
                                    Edit
                                </button>
                                <form method="POST" action="{{ route('pemilik.layanan.toggle', $item) }}" class="inline">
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

        <!-- Modal Edit Layanan -->
        <div x-show="openEdit" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div @click.away="openEdit = false" class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Edit Data Layanan</h3>
                <form :action="editAction" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Layanan</label>
                        <input type="text" name="nama_layanan" x-model="editNama" required class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                            <input type="number" name="harga" x-model="editHarga" min="0" required class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Durasi (menit)</label>
                            <input type="number" name="durasi_menit" x-model="editDurasi" min="5" required class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                        </div>
                    </div>
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="status_aktif" value="1" x-model="editAktif" class="rounded border-gray-300 text-[#7A233E]">
                        Status Aktif
                    </label>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openEdit = false" class="px-4 py-2 rounded-xl border border-gray-200 text-sm text-gray-600 hover:bg-gray-50">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#7A233E] text-white text-sm font-semibold hover:bg-[#611c31]">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
