<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\DetailKunjungan;
use App\Models\Kapster;
use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Services\JadwalService;
use App\Services\PembayaranService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KunjunganController extends Controller
{
    public function __construct(
        protected JadwalService $jadwalService,
        protected PembayaranService $pembayaranService
    ) {}

    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', now()->toDateString());

        $jadwal = DetailKunjungan::with(['kunjungan.pelanggan', 'layanan', 'kapster'])
            ->whereHas('kunjungan', fn ($q) => $q->whereDate('tanggal_kunjungan', $tanggal))
            ->orderBy('waktu_mulai')
            ->get();

        return view('kasir.jadwal', compact('tanggal', 'jadwal'));
    }

    public function create()
    {
        $layanan = Layanan::where('status_aktif', true)->orderBy('nama_layanan')->get();
        $kapster = Kapster::where('status_aktif', true)->orderBy('nama_kapster')->get();
        $pelangganLama = Pelanggan::orderBy('nama_pelanggan')->get();

        return view('kasir.kunjungan-baru', compact('layanan', 'kapster', 'pelangganLama'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_pelanggan_lama' => ['nullable', 'exists:pelanggan,id_pelanggan'],
            'nama_pelanggan'    => ['required_without:id_pelanggan_lama', 'nullable', 'string', 'max:100'],
            'no_hp'             => ['nullable', 'string', 'max:15'],
            'jenis_kunjungan'   => ['required', 'in:Reservasi,Walk-in'],
            'id_layanan'        => ['required', 'exists:layanan,id_layanan'],
            'id_kapster'        => ['required', 'exists:kapster,id_kapster'],
            'waktu_mulai'       => ['required', 'date'],
        ]);

        // Validasi BR-01 & hitung waktu_selesai + snapshot harga_satuan
        $itemData = $this->jadwalService->siapkanItemLayanan(
            $data['id_layanan'],
            $data['id_kapster'],
            $data['waktu_mulai']
        );

        $kunjungan = DB::transaction(function () use ($data, $itemData) {
            if (!empty($data['id_pelanggan_lama'])) {
                $idPelanggan = $data['id_pelanggan_lama'];
            } else {
                $pelanggan = Pelanggan::create([
                    'nama_pelanggan' => $data['nama_pelanggan'],
                    'no_hp'          => $data['no_hp'],
                ]);
                $idPelanggan = $pelanggan->id_pelanggan;
            }

            $tanggal = $itemData['waktu_mulai']->toDateString();
            $noAntrean = Kunjungan::whereDate('tanggal_kunjungan', $tanggal)->max('no_antrean') + 1;

            $pengguna = Auth::user();
            $kunjungan = Kunjungan::create([
                'id_pelanggan'      => $idPelanggan,
                'id_pengguna'       => $pengguna->id_pengguna,
                'jenis_kunjungan'   => $data['jenis_kunjungan'],
                'tanggal_kunjungan' => $tanggal,
                'no_antrean'        => $noAntrean,
                'status_kunjungan'  => 'Terjadwal',
            ]);

            $kunjungan->detail()->create($itemData);

            return $kunjungan;
        });

        return redirect()->route('kasir.kunjungan.detail', $kunjungan)
            ->with('success', 'Kunjungan berhasil dicatat (Antrean #' . $kunjungan->no_antrean . ').');
    }

    public function batal(Kunjungan $kunjungan)
    {
        if ($kunjungan->pembayaran) {
            return back()->withErrors(['batal' => 'Kunjungan yang sudah dibayar tidak dapat dibatalkan.']);
        }

        $kunjungan->update(['status_kunjungan' => 'Batal']);

        return redirect()->route('kasir.jadwal')
            ->with('success', 'Kunjungan #' . $kunjungan->no_antrean . ' berhasil dibatalkan.');
    }

    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['pelanggan', 'detail.layanan', 'detail.kapster', 'pembayaran']);
        $layanan = Layanan::where('status_aktif', true)->orderBy('nama_layanan')->get();
        $kapster = Kapster::where('status_aktif', true)->orderBy('nama_kapster')->get();

        return view('kasir.detail', compact('kunjungan', 'layanan', 'kapster'));
    }

    public function tambahItem(Request $request, Kunjungan $kunjungan)
    {
        if ($kunjungan->pembayaran) {
            return back()->withErrors(['item' => 'Tidak dapat menambah layanan pada kunjungan yang sudah dibayar.']);
        }

        $data = $request->validate([
            'id_layanan'  => ['required', 'exists:layanan,id_layanan'],
            'id_kapster'  => ['required', 'exists:kapster,id_kapster'],
            'waktu_mulai' => ['required', 'date'],
        ]);

        // BR-01 tetap dicek saat add-on layanan!
        $itemData = $this->jadwalService->siapkanItemLayanan(
            $data['id_layanan'],
            $data['id_kapster'],
            $data['waktu_mulai']
        );

        $kunjungan->detail()->create($itemData);

        if ($kunjungan->status_kunjungan === 'Siap Dibayar') {
            $kunjungan->update(['status_kunjungan' => 'Diproses']);
        }

        return back()->with('success', 'Item layanan tambahan berhasil dimasukkan.');
    }

    public function updateStatusItem(Request $request, DetailKunjungan $detail)
    {
        $data = $request->validate([
            'status_layanan' => ['required', 'in:Menunggu,Diproses,Selesai'],
        ]);

        $detail->update(['status_layanan' => $data['status_layanan']]);

        $kunjungan = $detail->kunjungan->fresh('detail');
        if ($kunjungan->status_kunjungan !== 'Selesai') {
            if ($kunjungan->siap_dibayar) {
                $kunjungan->update(['status_kunjungan' => 'Siap Dibayar']);
            } elseif ($kunjungan->detail->contains('status_layanan', 'Diproses')) {
                $kunjungan->update(['status_kunjungan' => 'Diproses']);
            }
        }

        return back()->with('success', 'Status layanan diperbarui menjadi ' . $data['status_layanan'] . '.');
    }

    public function bayar(Request $request, Kunjungan $kunjungan)
    {
        $pengguna = Auth::user();
        $data = $request->validate([
            'metode_bayar' => ['required', 'in:Tunai,Non-tunai'],
        ]);

        $this->pembayaranService->prosesPembayaran($kunjungan, $data['metode_bayar'], $pengguna->id_pengguna);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi. Nota siap dicetak.');
    }

    public function nota(Kunjungan $kunjungan)
    {
        $kunjungan->load(['pelanggan', 'detail.layanan', 'detail.kapster', 'pembayaran.kasir']);

        if (!$kunjungan->pembayaran) {
            return redirect()->route('kasir.kunjungan.detail', $kunjungan)
                ->withErrors(['pembayaran' => 'BR-02: Nota hanya dapat dicetak setelah transaksi Selesai dibayar.']);
        }

        return view('kasir.nota', compact('kunjungan'));
    }
}
