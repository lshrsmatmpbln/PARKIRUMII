<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar semua transaksi
     */
    public function index()
    {
        $transaksis = Transaksi::with(['kendaraan', 'pembayaran', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('transaksi.index', compact('transaksis'));
    }

    /**
     * Menampilkan form parkir masuk
     */
    public function masuk()
    {
        $kendaraans = Kendaraan::all();
        $pembayarans = Pembayaran::all();
        
        return view('transaksi.masuk', compact('kendaraans', 'pembayarans'));
    }

    /**
     * Menyimpan data parkir masuk
     */
    public function storeMasuk(Request $request)
    {
        // Validasi input
        $request->validate([
            'id_kendaraan' => 'required|exists:kendaraans,id',
            'id_pembayaran' => 'required|exists:pembayarans,id',
        ]);

        // Cek apakah user login, jika tidak gunakan user_id = 1
        $userId = Auth::check() ? Auth::id() : 1;

        // Cek apakah kendaraan sudah parkir (belum keluar)
        $cekParkir = Transaksi::where('id_kendaraan', $request->id_kendaraan)
            ->where('status', 'masuk')
            ->first();

        if ($cekParkir) {
            return redirect()->back()
                ->with('error', 'Kendaraan dengan nomor polisi ini masih parkir!')
                ->withInput();
        }

        // Buat transaksi baru
        Transaksi::create([
            'id_kendaraan' => $request->id_kendaraan,
            'id_pembayaran' => $request->id_pembayaran,
            'user_id' => $userId,
            'waktu_masuk' => Carbon::now(),
            'waktu_keluar' => null,
            'durasi_jam' => 0,
            'total_bayar' => 0,
            'status' => 'masuk'
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', '✅ Kendaraan berhasil masuk parkir');
    }

    /**
     * Proses parkir keluar dan hitung biaya
     */
    public function keluar($id)
    {
        // Cari transaksi yang masih parkir
        $transaksi = Transaksi::with(['kendaraan', 'pembayaran'])
            ->where('id', $id)
            ->where('status', 'masuk')
            ->first();

        if (!$transaksi) {
            return redirect()->route('transaksi.index')
                ->with('error', '❌ Transaksi tidak ditemukan atau kendaraan sudah keluar!');
        }
        
        // Hitung durasi parkir
        $waktuMasuk = Carbon::parse($transaksi->waktu_masuk);
        $waktuKeluar = Carbon::now();
        $diffInHours = $waktuMasuk->diffInHours($waktuKeluar);
        $durasiJam = $diffInHours < 1 ? 1 : $diffInHours; // Minimal 1 jam
        
        // Hitung total bayar
        $tarif = $transaksi->pembayaran->tarif_per_jam;
        $totalBayar = $durasiJam * $tarif;
        
        // Update transaksi
        $transaksi->update([
            'waktu_keluar' => $waktuKeluar,
            'durasi_jam' => $durasiJam,
            'total_bayar' => $totalBayar,
            'status' => 'keluar'
        ]);

        // Format pesan sukses
        $pesan = sprintf(
            '🚗 Kendaraan keluar | Durasi: %d jam | Tarif: Rp %s | Total: Rp %s',
            $durasiJam,
            number_format($tarif, 0, ',', '.'),
            number_format($totalBayar, 0, ',', '.')
        );

        return redirect()->route('transaksi.index')
            ->with('success', $pesan);
    }

    /**
     * Menampilkan laporan transaksi
     */
    public function laporan()
    {
        // Ambil semua transaksi yang sudah keluar
        $transaksiKeluar = Transaksi::with(['kendaraan', 'pembayaran', 'user'])
            ->where('status', 'keluar')
            ->orderBy('waktu_keluar', 'desc')
            ->get();
        
        // Hitung total pendapatan
        $totalPendapatan = $transaksiKeluar->sum('total_bayar');
        
        // Hitung statistik tambahan
        $totalTransaksiHariIni = Transaksi::whereDate('created_at', Carbon::today())->count();
        $totalPendapatanHariIni = Transaksi::where('status', 'keluar')
            ->whereDate('waktu_keluar', Carbon::today())
            ->sum('total_bayar');
        
        return view('transaksi.laporan', compact(
            'transaksiKeluar', 
            'totalPendapatan',
            'totalTransaksiHariIni',
            'totalPendapatanHariIni'
        ));
    }

    /**
     * Hapus transaksi (opsional)
     */
    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();
        
        return redirect()->route('transaksi.index')
            ->with('success', '🗑️ Transaksi berhasil dihapus');
    }
}