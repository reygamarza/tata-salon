<x-app-layout>
    <x-slot name="title">Antrean Saya — TataSalon</x-slot>

    <div x-data="{ openAddon: false, addonAction: '', addonPelanggan: '', addonWaktu: '' }" class="max-w-md mx-auto space-y-5">

        <!-- Header Profil Kapster -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-[#7A233E] text-white flex items-center justify-center font-bold text-lg shadow-inner">
                    {{ substr($kapster->nama_kapster, 0, 1) }}
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">{{ $kapster->nama_kapster }}</h2>
                    <p class="text-xs text-gray-500">Stylist · TataSalon</p>
                </div>
            </div>
            <form method="GET" action="{{ route('kapster.antrean') }}" class="flex items-center">
                <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()" class="rounded-xl border-gray-200 text-xs py-1 px-2.5 bg-white shadow-sm font-medium">
            </form>
        </div>

        <!-- Ringkasan Status Tab -->
        <div class="grid grid-cols-3 gap-2.5">
            <div class="bg-[#FFF5F6] border border-[#FDE8EA] p-3 rounded-2xl text-center shadow-sm">
                <p class="text-[10px] text-gray-500 uppercase font-semibold tracking-wider">Menunggu</p>
                <p class="text-xl font-bold text-[#7A233E] mt-0.5">{{ $ringkasan['menunggu'] }}</p>
            </div>
            <div class="bg-amber-50 border border-amber-100 p-3 rounded-2xl text-center shadow-sm">
                <p class="text-[10px] text-amber-600 uppercase font-semibold tracking-wider">Diproses</p>
                <p class="text-xl font-bold text-amber-600 mt-0.5">{{ $ringkasan['diproses'] }}</p>
            </div>
            <div class="bg-emerald-50 border border-emerald-100 p-3 rounded-2xl text-center shadow-sm">
                <p class="text-[10px] text-emerald-600 uppercase font-semibold tracking-wider">Selesai</p>
                <p class="text-xl font-bold text-emerald-600 mt-0.5">{{ $ringkasan['selesai'] }}</p>
            </div>
        </div>

        @php
            $aktif = $antrean->firstWhere('status_layanan', 'Diproses');
            $antreanBerikutnya = $antrean->where('status_layanan', 'Menunggu');
            $antreanSelesai = $antrean->where('status_layanan', 'Selesai');
        @endphp

        <!-- PELANGGAN AKTIF (HIGHLIGHTED) -->
        @if($aktif)
            <div class="bg-[#7A233E] text-white p-5 rounded-3xl shadow-xl space-y-4 relative overflow-hidden">
                <div class="absolute -top-6 -right-6 w-24 h-24 bg-white/5 rounded-full"></div>

                <div class="flex justify-between items-start">
                    <div>
                        <span class="px-2.5 py-0.5 bg-white/20 text-[10px] font-bold rounded-full uppercase tracking-wider">Sedang Dikerjakan</span>
                        <h3 class="text-xl font-bold mt-1.5">{{ $aktif->kunjungan->pelanggan->nama_pelanggan }}</h3>
                        <p class="text-xs text-white/80">Antrean #{{ $aktif->kunjungan->no_antrean }} · {{ $aktif->kunjungan->jenis_kunjungan }}</p>
                    </div>
                    <span class="text-xs bg-amber-400 text-amber-950 font-bold px-3 py-1 rounded-full shadow-sm animate-pulse">Diproses</span>
                </div>

                <div class="bg-white/10 p-3.5 rounded-2xl">
                    <div class="flex justify-between items-center text-sm">
                        <span class="font-medium">{{ $aktif->layanan->nama_layanan }}</span>
                        <span class="text-xs text-white/80">{{ $aktif->waktu_mulai->format('H:i') }} - {{ $aktif->waktu_selesai->format('H:i') }}</span>
                    </div>
                    <p class="text-[10px] text-white/60 mt-1">Durasi: {{ $aktif->layanan->durasi_menit }} menit</p>
                </div>

                <div class="space-y-2 pt-1">
                    @if($aktif->kunjungan->pembayaran)
                        <div class="bg-emerald-500 text-white text-center py-2.5 rounded-xl font-bold text-sm">✓ Sudah Dibayar (Lunas)</div>
                    @else
                        <form method="POST" action="{{ route('kapster.item.status', $aktif) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status_layanan" value="Selesai">
                            <button type="submit" class="w-full py-3 bg-emerald-500 hover:bg-emerald-600 text-white rounded-2xl font-bold text-sm shadow-md transition transform active:scale-95">
                                SELESAIKAN LAYANAN
                            </button>
                        </form>

                        <button type="button"
                            @click="
                                openAddon = true;
                                addonAction = '{{ route('kapster.kunjungan.item.store', $aktif->kunjungan) }}';
                                addonPelanggan = '{{ addslashes($aktif->kunjungan->pelanggan->nama_pelanggan) }}';
                                addonWaktu = '{{ $aktif->waktu_selesai->format('Y-m-d\TH:i') }}';
                            "
                            class="w-full py-2.5 bg-white/15 hover:bg-white/25 text-white rounded-2xl font-semibold text-xs border border-white/20 transition">
                            + Tambah Layanan (Add-on)
                        </button>
                    @endif
                </div>
            </div>
        @else
            <!-- Jika tidak ada yang diproses, cek apakah ada yang menunggu -->
            @if($antreanBerikutnya->isNotEmpty())
                <div class="bg-amber-50 border border-amber-200 p-5 rounded-3xl text-center space-y-2 shadow-sm">
                    <p class="text-sm text-amber-800 font-medium">Tidak ada pelanggan aktif saat ini.</p>
                    <p class="text-xs text-gray-500">Silakan mulai antrean menunggu di bawah.</p>
                </div>
            @endif
        @endif

        <!-- DAFTAR ANTREAN BERIKUTNYA -->
        <div class="space-y-3">
            <h4 class="text-xs uppercase tracking-wider font-bold text-gray-400">Antrean Berikutnya</h4>

            @forelse($antreanBerikutnya as $item)
                <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm flex items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-gray-400">#{{ $item->kunjungan->no_antrean }}</span>
                            <span class="text-sm font-bold text-gray-900">{{ $item->kunjungan->pelanggan->nama_pelanggan }}</span>
                        </div>
                        <p class="text-xs text-gray-600 font-medium">{{ $item->layanan->nama_layanan }}</p>
                        <p class="text-[10px] text-gray-400">{{ $item->waktu_mulai->format('H:i') }} - {{ $item->waktu_selesai->format('H:i') }} ({{ $item->kunjungan->jenis_kunjungan }})</p>
                    </div>

                    @if(!$item->kunjungan->pembayaran)
                        <form method="POST" action="{{ route('kapster.item.status', $item) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status_layanan" value="Diproses">
                            <button type="submit" class="px-4 py-2 bg-[#7A233E] hover:bg-[#611c31] text-white text-xs font-bold rounded-xl shadow-sm transition">
                                Mulai
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                @if(!$aktif)
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm text-center text-gray-400 text-xs">
                        Tidak ada antrean yang menunggu hari ini.
                    </div>
                @endif
            @endforelse
        </div>

        <!-- LAYANAN SELESAI HARI INI -->
        @if($antreanSelesai->isNotEmpty())
            <div class="space-y-2.5 pt-2">
                <h4 class="text-xs uppercase tracking-wider font-bold text-gray-400">Selesai Hari Ini</h4>
                @foreach($antreanSelesai as $item)
                    <div class="bg-white/60 p-3.5 rounded-2xl border border-gray-100 flex items-center justify-between text-xs">
                        <div>
                            <p class="font-bold text-gray-700">{{ $item->kunjungan->pelanggan->nama_pelanggan }}</p>
                            <p class="text-gray-500">{{ $item->layanan->nama_layanan }}</p>
                        </div>
                        <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 font-medium rounded-full text-[10px]">Selesai</span>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- MODAL ADD-ON LAYANAN -->
        <div x-show="openAddon" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4">
            <div @click.away="openAddon = false" class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-xl space-y-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Tambah Layanan (Add-on)</h3>
                    <p class="text-xs text-gray-500 mt-1">Pelanggan: <span class="font-bold text-[#7A233E]" x-text="addonPelanggan"></span></p>
                </div>

                <form :action="addonAction" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Pilih Layanan</label>
                        <select name="id_layanan" required class="w-full rounded-xl border-gray-200 text-sm py-2.5">
                            @foreach($layananAktif as $l)
                                <option value="{{ $l->id_layanan }}">
                                    {{ $l->nama_layanan }} — Rp {{ number_format($l->harga, 0, ',', '.') }} ({{ $l->durasi_menit }}m)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Waktu Mulai</label>
                        <input type="datetime-local" name="waktu_mulai" x-model="addonWaktu" required class="w-full rounded-xl border-gray-200 text-sm py-2">
                        <p class="text-[10px] text-gray-400 mt-1">Jadwal bentrok akan otomatis ditolak oleh sistem.</p>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="openAddon = false" class="px-4 py-2 border border-gray-200 rounded-xl text-xs font-semibold text-gray-500">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-[#7A233E] hover:bg-[#611c31] text-white text-xs font-bold rounded-xl shadow-sm">Simpan Add-on</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
