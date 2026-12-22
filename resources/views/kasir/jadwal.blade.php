<x-app-layout>
    <x-slot name="title">Jadwal & Antrean — TataSalon</x-slot>

    <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Jadwal & Antrean Hari Ini</h2>
            <p class="text-sm text-gray-500 mt-1">Pantau jadwal reservasi dan tamu walk-in per kapster.</p>
        </div>

        <div class="flex items-end gap-2">
            <form method="GET" action="{{ route('kasir.jadwal') }}" class="flex items-end gap-2">
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="rounded-xl border-gray-200 bg-white text-sm shadow-sm">
                <button type="submit" class="px-4 py-2 rounded-xl border border-gray-200 bg-white text-sm font-medium hover:bg-gray-50 shadow-sm">
                    Lihat
                </button>
            </form>
            <a href="{{ route('kasir.kunjungan.baru') }}" class="px-4 py-2 rounded-xl bg-[#7A233E] text-white text-sm font-semibold hover:bg-[#611c31] shadow-sm transition">
                + Kunjungan Baru
            </a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-[#FFF5F6] text-[#63182E] border-b border-[#FDE8EA]">
                <tr>
                    <th class="px-5 py-3.5 font-semibold">Jam</th>
                    <th class="px-5 py-3.5 font-semibold">Antrean</th>
                    <th class="px-5 py-3.5 font-semibold">Pelanggan</th>
                    <th class="px-5 py-3.5 font-semibold">Layanan</th>
                    <th class="px-5 py-3.5 font-semibold">Kapster</th>
                    <th class="px-5 py-3.5 font-semibold">Jenis</th>
                    <th class="px-5 py-3.5 font-semibold">Status</th>
                    <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($jadwal as $item)
                    <tr class="hover:bg-[#FCF7F8] transition">
                        <td class="px-5 py-3.5 font-medium whitespace-nowrap text-gray-800">
                            {{ $item->waktu_mulai->format('H:i') }} - {{ $item->waktu_selesai->format('H:i') }}
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-[#7A233E]">#{{ $item->kunjungan->no_antrean }}</td>
                        <td class="px-5 py-3.5 font-medium text-gray-900">{{ $item->kunjungan->pelanggan->nama_pelanggan }}</td>
                        <td class="px-5 py-3.5 text-gray-700">{{ $item->layanan->nama_layanan }}</td>
                        <td class="px-5 py-3.5 text-gray-700">{{ $item->kapster->nama_kapster }}</td>
                        <td class="px-5 py-3.5 text-gray-500">{{ $item->kunjungan->jenis_kunjungan }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 text-xs font-medium rounded-full
                                {{ $item->status_layanan === 'Selesai' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' :
                                   ($item->status_layanan === 'Diproses' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-gray-100 text-gray-600') }}">
                                {{ $item->status_layanan }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('kasir.kunjungan.detail', $item->kunjungan) }}" class="text-xs px-3.5 py-1.5 rounded-xl border border-[#7A233E]/25 text-[#7A233E] font-medium hover:bg-[#7A233E] hover:text-white transition">
                                Detail & Bayar
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-10 text-center text-gray-400">
                            Belum ada jadwal kunjungan pada tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
