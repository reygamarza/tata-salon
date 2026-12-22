<x-app-layout>
    <x-slot name="title">Jadwal & Antrean</x-slot>

    <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Jadwal & Antrean Hari Ini</h2>
            <p class="text-sm text-gray-500 mt-1">Daftar terpadu reservasi dan walk-in per slot kapster.</p>
        </div>

        <div class="flex items-end gap-2">
            <form method="GET" action="{{ route('kasir.jadwal') }}" class="flex items-end gap-2">
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="rounded-lg border-gray-300 text-sm">
                <button type="submit" class="px-4 py-2 rounded-lg border border-gray-300 bg-white text-sm hover:bg-gray-50">
                    Lihat
                </button>
            </form>
            <a href="{{ route('kasir.kunjungan.baru') }}" class="px-4 py-2 rounded-lg bg-[#7A233E] text-white text-sm font-medium hover:bg-[#611c31]">
                + Kunjungan Baru
            </a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 border-b">
                <tr>
                    <th class="px-4 py-3">Jam</th>
                    <th class="px-4 py-3">Antrean</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Layanan</th>
                    <th class="px-4 py-3">Kapster</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($jadwal as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium whitespace-nowrap">
                            {{ $item->waktu_mulai->format('H:i') }} - {{ $item->waktu_selesai->format('H:i') }}
                        </td>
                        <td class="px-4 py-3">#{{ $item->kunjungan->no_antrean }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $item->kunjungan->pelanggan->nama_pelanggan }}</td>
                        <td class="px-4 py-3">{{ $item->layanan->nama_layanan }}</td>
                        <td class="px-4 py-3">{{ $item->kapster->nama_kapster }}</td>
                        <td class="px-4 py-3">{{ $item->kunjungan->jenis_kunjungan }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $item->status_layanan === 'Selesai' ? 'bg-emerald-100 text-emerald-700' :
                                   ($item->status_layanan === 'Diproses' ? 'bg-amber-100 text-amber-700' : 'bg-gray-100 text-gray-600') }}">
                                {{ $item->status_layanan }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('kasir.kunjungan.detail', $item->kunjungan) }}" class="text-xs px-3 py-1.5 rounded-lg border border-gray-300 hover:bg-gray-100">
                                Detail & Bayar
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-400">
                            Belum ada jadwal kunjungan pada tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
