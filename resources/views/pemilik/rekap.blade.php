<x-app-layout>
    <x-slot name="title">Rekap Harian — TataSalon</x-slot>

    <div class="mb-6 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Rekap Pendapatan Harian</h2>
            <p class="text-sm text-gray-500 mt-1">Ringkasan transaksi selesai dan performa kapster berdasarkan rentang tanggal.</p>
        </div>

        <div class="flex flex-wrap items-end gap-2 print:hidden">
            <form method="GET" action="{{ route('pemilik.rekap') }}" class="flex flex-wrap items-end gap-2">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Dari</label>
                    <input type="date" name="dari" value="{{ $dari }}" class="rounded-xl border-gray-200 bg-white text-sm shadow-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Sampai</label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="rounded-xl border-gray-200 bg-white text-sm shadow-sm">
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#7A233E] text-white text-sm font-semibold hover:bg-[#611c31] shadow-sm transition">
                    Terapkan
                </button>
            </form>

            <a href="{{ route('pemilik.rekap.export', ['dari' => $dari, 'sampai' =>$sampai]) }}"
               class="px-4 py-2 rounded-xl border border-gray-200 bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 shadow-sm transition">
                Export CSV
            </a>

            <button type="button" onclick="window.print()"
               class="px-4 py-2 rounded-xl border border-[#7A233E]/25 bg-white text-[#7A233E] text-sm font-medium hover:bg-[#FFF5F6] shadow-sm transition">
                Cetak
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Pendapatan</p>
            <p class="text-3xl font-bold text-[#7A233E] mt-1.5">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Jumlah Transaksi</p>
            <p class="text-3xl font-bold text-gray-900 mt-1.5">{{ $jumlahTransaksi }}</p>
        </div>
    </div>

    <!-- Ringkasan Performa Kapster -->
    @if($performaKapster->isNotEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm mb-6 overflow-x-auto">
            <div class="px-5 py-3.5 border-b border-[#FDE8EA] bg-[#FFF5F6]">
                <h3 class="text-sm font-semibold text-[#63182E]">Ringkasan Performa Kapster</h3>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="text-gray-600 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Kapster</th>
                        <th class="px-5 py-3 font-semibold">Layanan Selesai</th>
                        <th class="px-5 py-3 font-semibold">Total Nilai Jasa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($performaKapster as $pk)
                        <tr class="hover:bg-[#FCF7F8] transition">
                            <td class="px-5 py-3 font-medium text-gray-900">{{ $pk->kapster->nama_kapster ?? '-' }}</td>
                            <td class="px-5 py-3 text-gray-700">{{ $pk->jumlah_layanan }} layanan</td>
                            <td class="px-5 py-3 font-semibold text-[#7A233E]">Rp {{ number_format($pk->total_jasa, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Tabel Riwayat Transaksi -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
        <div class="px-5 py-3.5 border-b border-[#FDE8EA] bg-[#FFF5F6]">
            <h3 class="text-sm font-semibold text-[#63182E]">Riwayat Transaksi Selesai</h3>
        </div>
        <table class="w-full text-sm text-left">
            <thead class="text-gray-600 border-b border-gray-100">
                <tr>
                    <th class="px-5 py-3 font-semibold">No. Nota</th>
                    <th class="px-5 py-3 font-semibold">Pelanggan</th>
                    <th class="px-5 py-3 font-semibold">Metode</th>
                    <th class="px-5 py-3 font-semibold">Total</th>
                    <th class="px-5 py-3 font-semibold">Waktu</th>
                    <th class="px-5 py-3 font-semibold">Kasir</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($transaksi as $trx)
                    <tr class="hover:bg-[#FCF7F8] transition">
                        <td class="px-5 py-3.5 font-semibold text-gray-900">{{ $trx->no_nota }}</td>
                        <td class="px-5 py-3.5 text-gray-700">{{ $trx->kunjungan->pelanggan->nama_pelanggan ?? '-' }}</td>
                        <td class="px-5 py-3.5 text-gray-600">{{ $trx->metode_bayar }}</td>
                        <td class="px-5 py-3.5 font-semibold text-[#7A233E]">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-gray-500">{{ $trx->tanggal_bayar->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-3.5 text-gray-500">{{ $trx->kasir->nama_lengkap ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-gray-400">
                            Tidak ada transaksi selesai pada rentang tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
