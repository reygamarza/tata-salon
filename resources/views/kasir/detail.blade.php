<x-app-layout>
    <x-slot name="title">Detail Kunjungan & Pembayaran</x-slot>

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Detail Kunjungan & Pembayaran</h2>
            <p class="text-sm text-gray-600 mt-1">
                Pelanggan: <strong>{{ $kunjungan->pelanggan->nama_pelanggan }}</strong>
                ({{ $kunjungan->pelanggan->no_hp ?? 'tanpa no. HP' }}) ·
                {{ $kunjungan->jenis_kunjungan }} · Antrean #{{ $kunjungan->no_antrean }}
            </p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#7A233E]/10 text-[#7A233E] self-start">
            {{ $kunjungan->status_kunjungan }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Daftar Item Layanan -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600 border-b">
                        <tr>
                            <th class="px-4 py-3">Layanan</th>
                            <th class="px-4 py-3">Kapster</th>
                            <th class="px-4 py-3">Jam</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($kunjungan->detail as $item)
                            <tr>
                                <td class="px-4 py-3 font-medium">{{ $item->layanan->nama_layanan }}</td>
                                <td class="px-4 py-3">{{ $item->kapster->nama_kapster }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $item->waktu_mulai->format('H:i') }}-{{ $item->waktu_selesai->format('H:i') }}</td>
                                <td class="px-4 py-3">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">
                                    @if($kunjungan->pembayaran)
                                        <span class="px-2 py-1 text-xs rounded-full bg-emerald-100 text-emerald-700">Selesai</span>
                                    @else
                                        <form method="POST" action="{{ route('kasir.item.status', $item) }}">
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
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if(!$kunjungan->pembayaran)
                <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-800 mb-3">+ Tambah Item Layanan (Add-on)</h3>
                    <form method="POST" action="{{ route('kasir.kunjungan.item.store', $kunjungan) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                        @csrf
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Layanan</label>
                            <select name="id_layanan" required class="w-full rounded-lg border-gray-300 text-sm">
                                @foreach($layanan as $l)
                                    <option value="{{ $l->id_layanan }}">{{ $l->nama_layanan }} ({{ $l->durasi_menit }}m)</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Kapster</label>
                            <select name="id_kapster" required class="w-full rounded-lg border-gray-300 text-sm">
                                @foreach($kapster as $k)
                                    <option value="{{ $k->id_kapster }}">{{ $k->nama_kapster }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Waktu Mulai</label>
                            <input type="datetime-local" name="waktu_mulai" value="{{ $kunjungan->detail->max('waktu_selesai')?->format('Y-m-d\TH:i') ?? now()->format('Y-m-d\TH:i') }}" required class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-[#7A233E] text-white text-sm font-medium hover:bg-[#611c31]">
                            + Tambah
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- Panel Pembayaran -->
        <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm h-fit"
            x-data="{
                metode: 'Tunai',
                total: {{ (int) $kunjungan->total_tagihan }},
                diterima: {{ (int) $kunjungan->total_tagihan }},
                get kembalian() { return Math.max(0, this.diterima - this.total); },
                formatRp(val) { return 'Rp ' + Number(val || 0).toLocaleString('id-ID'); }
            }">
            <h3 class="text-sm font-semibold text-gray-800 mb-2">Pembayaran</h3>
            <p class="text-xs text-gray-500">Total Tagihan</p>
            <p class="text-3xl font-bold text-[#7A233E] mb-5">Rp {{ number_format($kunjungan->total_tagihan, 0, ',', '.') }}</p>

            @if($kunjungan->status_kunjungan === 'Batal')
                <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-700">
                    Kunjungan ini telah dibatalkan.
                </div>
            @elseif($kunjungan->pembayaran)
                <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 mb-4 space-y-1">
                    <p><strong>No. Nota:</strong> {{ $kunjungan->pembayaran->no_nota }}</p>
                    <p><strong>Metode:</strong> {{ $kunjungan->pembayaran->metode_bayar }}</p>
                    <p><strong>Waktu:</strong> {{ $kunjungan->pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</p>
                </div>
                <a href="{{ route('kasir.kunjungan.nota', $kunjungan) }}" target="_blank" class="block w-full text-center px-4 py-2.5 rounded-lg bg-[#7A233E] text-white text-sm font-medium hover:bg-[#611c31]">
                    Cetak Nota
                </a>
            @else
                <form method="POST" action="{{ route('kasir.kunjungan.bayar', $kunjungan) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs text-gray-600 mb-2">Metode Pembayaran</label>
                        <div class="flex gap-4 text-sm">
                            <label class="flex items-center gap-1.5">
                                <input type="radio" name="metode_bayar" value="Tunai" x-model="metode"> Tunai
                            </label>
                            <label class="flex items-center gap-1.5">
                                <input type="radio" name="metode_bayar" value="Non-tunai" x-model="metode"> Non-tunai
                            </label>
                        </div>
                    </div>

                    <div x-show="metode === 'Tunai'" class="space-y-2 p-3 rounded-lg bg-gray-50 border border-gray-200">
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Uang Diterima (Rp)</label>
                            <input type="number" x-model.number="diterima" min="0" class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                        <div class="flex justify-between text-xs pt-1">
                            <span class="text-gray-500">Kembalian</span>
                            <span class="font-bold text-emerald-700" x-text="formatRp(kembalian)"></span>
                        </div>
                    </div>

                    <button type="submit"
                        {{ $kunjungan->siap_dibayar ? '' : 'disabled' }}
                        class="w-full px-4 py-2.5 rounded-lg text-sm font-medium transition
                        {{ $kunjungan->siap_dibayar ? 'bg-[#7A233E] text-white hover:bg-[#611c31]' : 'bg-gray-200 text-gray-400 cursor-not-allowed' }}">
                        Konfirmasi & Cetak Nota
                    </button>

                    @if(!$kunjungan->siap_dibayar)
                        <p class="text-[11px] text-gray-400">Tombol aktif setelah seluruh layanan selesai dikerjakan.</p>
                    @endif
                </form>

                <form method="POST" action="{{ route('kasir.kunjungan.batal', $kunjungan) }}" onsubmit="return confirm('Yakin batalkan kunjungan ini?')" class="mt-4 pt-4 border-t border-gray-100">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="w-full px-4 py-2 rounded-lg border border-red-200 text-red-600 text-xs font-medium hover:bg-red-50">
                        Batalkan Kunjungan (No-show / Cancel)
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
