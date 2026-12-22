<x-app-layout>
    <x-slot name="title">Antrean Saya</x-slot>

    <div x-data="{ openAddon: false, addonAction: '', addonPelanggan: '', addonWaktu: '' }">
        <!-- Header -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Antrean & Penugasan — {{ $kapster->nama_kapster }}</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola progres layanan dan tambah add-on pelanggan langsung dari sini.</p>
            </div>

            <form method="GET" action="{{ route('kapster.antrean') }}" class="flex items-end gap-2">
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="rounded-lg border-gray-300 text-sm">
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#7A233E] text-white text-sm font-medium hover:bg-[#611c31]">
                    Lihat
                </button>
            </form>
        </div>

        <!-- Kartu Ringkasan -->
        <div class="grid grid-cols-3 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
                <p class="text-xs text-gray-500 uppercase tracking-wide">Menunggu</p>
                <p class="text-2xl font-bold text-gray-800 mt-1">{{ $ringkasan['menunggu'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-amber-200 bg-amber-50/40 shadow-sm">
                <p class="text-xs text-amber-700 uppercase tracking-wide">Diproses</p>
                <p class="text-2xl font-bold text-amber-700 mt-1">{{ $ringkasan['diproses'] }}</p>
            </div>
            <div class="bg-white p-4 rounded-xl border border-emerald-200 bg-emerald-50/40 shadow-sm">
                <p class="text-xs text-emerald-700 uppercase tracking-wide">Selesai</p>
                <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $ringkasan['selesai'] }}</p>
            </div>
        </div>

        <!-- Tabel Antrean -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 text-gray-600 border-b">
                    <tr>
                        <th class="px-4 py-3">Jam Slot</th>
                        <th class="px-4 py-3">Antrean</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Layanan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($antrean as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium whitespace-nowrap">
                                {{ $item->waktu_mulai->format('H:i') }} - {{ $item->waktu_selesai->format('H:i') }}
                            </td>
                            <td class="px-4 py-3">#{{ $item->kunjungan->no_antrean }}</td>
                            <td class="px-4 py-3">
                                <p class="font-medium text-gray-900">{{ $item->kunjungan->pelanggan->nama_pelanggan }}</p>
                                <p class="text-xs text-gray-400">{{ $item->kunjungan->jenis_kunjungan }}</p>
                            </td>
                            <td class="px-4 py-3">{{ $item->layanan->nama_layanan }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                    {{ $item->status_layanan === 'Selesai' ? 'bg-emerald-100 text-emerald-700' :
                                       ($item->status_layanan === 'Diproses' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-600') }}">
                                    {{ $item->status_layanan }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if($item->kunjungan->pembayaran)
                                    <span class="text-xs text-emerald-600 font-medium">Lunas</span>
                                @else
                                    <div class="inline-flex items-center gap-1.5">
                                        @if($item->status_layanan === 'Menunggu')
                                            <form method="POST" action="{{ route('kapster.item.status', $item) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status_layanan" value="Diproses">
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-amber-500 text-white text-xs font-medium hover:bg-amber-600">
                                                    Mulai
                                                </button>
                                            </form>
                                        @elseif($item->status_layanan === 'Diproses')
                                            <form method="POST" action="{{ route('kapster.item.status', $item) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="status_layanan" value="Selesai">
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-medium hover:bg-emerald-700">
                                                    Selesaikan
                                                </button>
                                            </form>
                                        @endif

                                        <button type="button"
                                            @click="
                                                openAddon = true;
                                                addonAction = '{{ route('kapster.kunjungan.item.store', $item->kunjungan) }}';
                                                addonPelanggan = '{{ addslashes($item->kunjungan->pelanggan->nama_pelanggan) }}';
                                                addonWaktu = '{{ $item->waktu_selesai->format('Y-m-d\TH:i') }}';
                                            "
                                            class="px-3 py-1.5 rounded-lg border border-[#7A233E]/30 text-[#7A233E] text-xs font-medium hover:bg-[#7A233E]/5">
                                            + Add-on
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-gray-400">
                                Belum ada penugasan untuk Anda pada tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Modal Add-on Layanan (UC-05) -->
        <div x-show="openAddon" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div @click.away="openAddon = false" class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
                <h3 class="text-lg font-bold text-gray-900">Tambah Layanan (Add-on)</h3>
                <p class="text-xs text-gray-500 mt-1 mb-4">
                    Pelanggan: <span class="font-semibold text-gray-800" x-text="addonPelanggan"></span>
                </p>

                <form :action="addonAction" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Pilih Layanan Tambahan</label>
                        <select name="id_layanan" required class="w-full rounded-lg border-gray-300 text-sm">
                            @foreach($layananAktif as $l)
                                <option value="{{ $l->id_layanan }}">
                                    {{ $l->nama_layanan }} — Rp {{ number_format($l->harga, 0, ',', '.') }} ({{ $l->durasi_menit }} mnt)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Waktu Mulai</label>
                        <input type="datetime-local" name="waktu_mulai" x-model="addonWaktu" required class="w-full rounded-lg border-gray-300 text-sm">
                        <p class="text-[11px] text-gray-400 mt-1">Sistem otomatis mengecek benturan jadwal Anda (BR-01).</p>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openAddon = false" class="px-4 py-2 rounded-lg border border-gray-300 text-sm hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#7A233E] text-white text-sm font-medium hover:bg-[#611c31]">
                            Simpan Add-on
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
