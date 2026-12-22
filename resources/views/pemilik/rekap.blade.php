<x-app-layout>
    <x-slot name="title">Rekap Harian</x-slot>

    <div class="mb-6 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Rekap Pendapatan Harian</h2>
            <p class="text-sm text-gray-500 mt-1">Ringkasan transaksi selesai dan performa kapster berdasarkan rentang tanggal.</p>
        </div>

        <div class="flex flex-wrap items-end gap-2 print:hidden">
            <form method="GET" action="{{ route('pemilik.rekap') }}" class="flex flex-wrap items-end gap-2">
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Dari</label>
                    <input type="date" name="dari" value="{{ $dari }}" class="rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Sampai</label>
                    <input type="date" name="sampai" value="{{ $sampai }}" class="rounded-lg border-gray-300 text-sm">
                </div>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#7A233E] text-white text-sm font-medium hover:bg-[#611c31]">
                    Terapkan
                </button>
            </form>

            <a href="{{ route('pemilik.rekap.export', ['dari' => $dari, 'sampai' => $sampai]) }}"
               class="px-4 py-2 rounded-lg border border-gray-300 bg-white text-sm font-medium hover:bg-gray-50">
                Export CSV
            </a>

            <button type="button" onclick="window.print()"
               class="px-4 py-2 rounded-lg border border-[#7A233E]/30 bg-white text-[#7A233E] text-sm font-medium hover:bg-[#7A233E]/5">
                Cetak
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
            <p class="text-sm text-gray-500">Total Pendapatan</p>
            <p class="text-3xl font-bold text-[#7A233E] mt-1">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
            <p class="text-sm text-gray-500">Jumlah Transaksi</p>
            <p class="text-3xl font-bold text-gray-900 mt-1">{{ $jumlahTransaksi }}</p>
        </div>
    </div>

    <!-- Ringkasan Performa Kapster -->
    @if($performaKapster->isNotEmpty())
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-6 overflow-x-auto">
            <div class="px-4 py-3 border-b bg-gray-50">
                <h3 class="text-sm font-semibold text-gray-800">Ringkasan Performa Kapster</h3>
            </div>
            <table class="w-full text-sm text-left">
                <thead class="text-gray-600 border-b">
                    <tr>
                        <th class="px-4 py-2.5">Kapster</th>
                        <th class="px-4 py-2.5">Layanan Selesai</th>
                        <th class="px-4 py-2.5">Total Nilai Jasa</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($performaKapster as $pk)
                        <tr>
                            <td class="px-4 py-2.5 font-medium text-gray-900">{{ $pk->kapster->nama_kapster ?? '-' }}</td>
                            <td class="px-4 py-2.5">{{ $pk->jumlah_layanan }} layanan</td>
                            <td class="px-4 py-2.5 font-medium text-[#7A233E]">Rp {{ number_format($pk->total_jasa, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <!-- Tabel Riwayat Transaksi -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-x-auto">
        <div class="px-4 py-3 border-b bg-gray-50">
            <h3 class="text-sm font-semibold text-gray-800">Riwayat Transaksi Selesai</h3>
        </div>
        <table class="w-full text-sm text-left">
            <thead class="text-gray-600 border-b">
                <tr>
                    <th class="px-4 py-3">No. Nota</th>
                    <th class="px-4 py-3">Pelanggan</th>
                    <th class="px-4 py-3">Metode</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Kasir</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($transaksi as $trx)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $trx->no_nota }}</td>
                        <td class="px-4 py-3">{{ $trx->kunjungan->pelanggan->nama_pelanggan ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $trx->metode_bayar }}</td>
                        <td class="px-4 py-3 font-medium">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $trx->tanggal_bayar->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $trx->kasir->nama_lengkap ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                            Tidak ada transaksi selesai pada rentang tanggal ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
