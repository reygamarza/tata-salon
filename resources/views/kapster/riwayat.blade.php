<x-app-layout>
    <x-slot name="title">Riwayat Jasa — TataSalon</x-slot>

    <div class="max-w-md mx-auto space-y-5">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Riwayat Jasa</h2>
            <p class="text-xs text-gray-500 mt-0.5">Daftar layanan yang sudah kamu selesaikan.</p>
        </div>

        <form method="GET" action="{{ route('kapster.riwayat') }}" class="bg-white p-3.5 rounded-2xl border border-gray-100 shadow-sm flex items-end gap-2">
            <div class="flex-1">
                <label class="block text-[10px] font-semibold text-gray-500 mb-1">Dari</label>
                <input type="date" name="dari" value="{{ $dari }}" class="w-full rounded-xl border-gray-200 text-xs py-2">
            </div>
            <div class="flex-1">
                <label class="block text-[10px] font-semibold text-gray-500 mb-1">Sampai</label>
                <input type="date" name="sampai" value="{{ $sampai }}" class="w-full rounded-xl border-gray-200 text-xs py-2">
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#7A233E] text-white text-xs font-semibold hover:bg-[#611c31]">
                Filter
            </button>
        </form>

        <div class="grid grid-cols-2 gap-3">
            <div class="bg-[#FFF5F6] border border-[#FDE8EA] p-4 rounded-2xl shadow-sm">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-500">Total Layanan</p>
                <p class="text-2xl font-bold text-[#7A233E] mt-1">{{ $totalLayanan }}</p>
            </div>
            <div class="bg-white border border-gray-100 p-4 rounded-2xl shadow-sm">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-gray-500">Total Nilai Jasa</p>
                <p class="text-lg font-bold text-gray-900 mt-1.5">Rp {{ number_format($totalNilaiJasa, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="space-y-2.5">
            @forelse($riwayat as $item)
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold text-gray-900">{{ $item->kunjungan->pelanggan->nama_pelanggan }}</p>
                        <p class="text-xs text-gray-600">{{ $item->layanan->nama_layanan }}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">
                            {{ $item->waktu_mulai->format('d/m/Y') }} · {{ $item->waktu_mulai->format('H:i') }} - {{ $item->waktu_selesai->format('H:i') }}
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs font-bold text-[#7A233E]">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</p>
                        <span class="inline-block mt-1 px-2 py-0.5 bg-emerald-50 text-emerald-700 text-[10px] font-medium rounded-full">Selesai</span>
                    </div>
                </div>
            @empty
                <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm text-center text-gray-400 text-xs">
                    Belum ada riwayat layanan pada rentang tanggal ini.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
