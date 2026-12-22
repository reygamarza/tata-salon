<x-app-layout>
    <x-slot name="title">Kunjungan Baru</x-slot>

    <div class="max-w-2xl" x-data="{ pelangganLama: '{{ old('id_pelanggan_lama') }}' }">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Catat Kunjungan Baru</h2>
            <p class="text-sm text-gray-500 mt-1">Input reservasi (WA/telepon) atau kedatangan walk-in. Sistem otomatis mengecek benturan jadwal kapster (BR-01).</p>
        </div>

        <form method="POST" action="{{ route('kasir.kunjungan.store') }}" class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Pilih Pelanggan Lama (Opsional)</label>
                <select name="id_pelanggan_lama" x-model="pelangganLama" class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="">-- Pelanggan Baru --</option>
                    @foreach($pelangganLama as $p)
                        <option value="{{ $p->id_pelanggan }}">
                            {{ $p->nama_pelanggan }} {{ $p->no_hp ? '(' . $p->no_hp . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div x-show="!pelangganLama" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama Pelanggan Baru</label>
                    <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" :required="!pelangganLama" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">No. HP (Opsional)</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Kunjungan</label>
                <select name="jenis_kunjungan" class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="Walk-in" {{ old('jenis_kunjungan') === 'Walk-in' ? 'selected' : '' }}>Walk-in</option>
                    <option value="Reservasi" {{ old('jenis_kunjungan') === 'Reservasi' ? 'selected' : '' }}>Reservasi (WA/Telepon)</option>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Layanan</label>
                    <select name="id_layanan" required class="w-full rounded-lg border-gray-300 text-sm">
                        @foreach($layanan as $l)
                            <option value="{{ $l->id_layanan }}" {{ old('id_layanan') == $l->id_layanan ? 'selected' : '' }}>
                                {{ $l->nama_layanan }} — Rp {{ number_format($l->harga, 0, ',', '.') }} ({{ $l->durasi_menit }} mnt)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Kapster</label>
                    <select name="id_kapster" required class="w-full rounded-lg border-gray-300 text-sm">
                        @foreach($kapster as $k)
                            <option value="{{ $k->id_kapster }}" {{ old('id_kapster') == $k->id_kapster ? 'selected' : '' }}>
                                {{ $k->nama_kapster }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Waktu Mulai</label>
                <input type="datetime-local" name="waktu_mulai" value="{{ old('waktu_mulai', now()->format('Y-m-d\TH:i')) }}" required class="w-full rounded-lg border-gray-300 text-sm">
            </div>

            <div class="pt-2 flex gap-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#7A233E] text-white text-sm font-medium hover:bg-[#611c31]">
                    Simpan Kunjungan
                </button>
                <a href="{{ route('kasir.jadwal') }}" class="px-5 py-2.5 rounded-lg border border-gray-300 text-sm hover:bg-gray-50">
                    Batal
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
