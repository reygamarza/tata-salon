<x-app-layout>
    <x-slot name="title">Antrean Saya</x-slot>

    <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Antrean & Penugasan — {{ $kapster->nama_kapster }}</h2>
            <p class="text-sm text-gray-500 mt-1">Perbarui status pengerjaan agar kasir dapat memproses pembayaran tepat waktu.</p>
        </div>

        <form method="GET" action="{{ route('kapster.antrean') }}" class="flex items-end gap-2">
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="rounded-lg border-gray-300 text-sm">
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#7A233E] text-white text-sm font-medium hover:bg-[#611c31]">
                Lihat
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 border-b">
                <tr>
                    <th class="px-4 py-3">Jam</th>
                    <th class="px-4 py-3">Antrean</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Layanan</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Status Pengerjaan</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($antrean as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium whitespace-nowrap">
                            {{ $item->waktu_mulai->format('H:i') }} - {{ $item->waktu_selesai->format('H:i') }}
                        </td>
                        <td class="px-4 py-3">#{{ $item->kunjungan->no_antrean }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $item->kunjungan->pelanggan->nama_pelanggan }}</td>
                        <td class="px-4 py-3">{{ $item->layanan->nama_layanan }}</td>
                        <td class="px-4 py-3">{{ $item->kunjungan->jenis_kunjungan }}</td>
                        <td class="px-4 py-3">
                            @if($item->kunjungan->pembayaran)
                                <span class="px-2 py-1 text-xs rounded-full bg-emerald-100 text-emerald-700">Selesai (Lunas)</span>
                            @else
                                <form method="POST" action="{{ route('kapster.item.status', $item) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status_layanan" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-xs py-1">
                                        <option value="Menunggu" {{ $item->status_layanan === 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="Diproses" {{ $item->status_layanan === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                        <option value="Selesai" {{ $item->status_layanan === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                    </select>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                            Belum ada penugasan untuk Anda pada tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
