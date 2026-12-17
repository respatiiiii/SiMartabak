<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\BahanBaku;
use App\Models\DetailTransaksi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Penjualan hari ini
        $totalPenjualanHariIni = Transaksi::whereDate('tanggal', today())
            ->where('status', 'selesai')
            ->sum('total_bayar');

        // Jumlah transaksi hari ini
        $jumlahTransaksiHariIni = Transaksi::whereDate('tanggal', today())
            ->where('status', 'selesai')
            ->count();

        // Bahan baku dengan stok menipis
        $stokMenipis = BahanBaku::whereColumn(
            'stok',
            '<=',
            'stok_minimum'
        )->get();

        // Lima menu martabak terlaris
        $menuTerlaris = DetailTransaksi::select('menu_id')
            ->selectRaw('SUM(qty) as total_terjual')
            ->whereHas('transaksi', function ($query) {
                $query->where('status', 'selesai');
            })
            ->with('menu')
            ->groupBy('menu_id')
            ->orderByDesc('total_terjual')
            ->take(5)
            ->get();

        // Mengambil data penjualan selama tujuh hari
        $tanggalMulai = Carbon::today()->subDays(6);

        $dataPenjualan = Transaksi::selectRaw(
            'DATE(tanggal) as tanggal, SUM(total_bayar) as total'
        )
            ->where('status', 'selesai')
            ->whereDate('tanggal', '>=', $tanggalMulai)
            ->whereDate('tanggal', '<=', today())
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        // Menyiapkan data untuk grafik
        $penjualanMingguan = collect();

        for ($i = 0; $i < 7; $i++) {
            $tanggal = $tanggalMulai->copy()->addDays($i);
            $tanggalDatabase = $tanggal->format('Y-m-d');

            $penjualanMingguan->push([
                'tanggal' => $tanggal->format('d/m'),
                'hari' => $tanggal->translatedFormat('D'),
                'total' => (float) ($dataPenjualan[$tanggalDatabase] ?? 0),
            ]);
        }

        return view('dashboard', compact(
            'totalPenjualanHariIni',
            'jumlahTransaksiHariIni',
            'stokMenipis',
            'menuTerlaris',
            'penjualanMingguan'
        ));
    }
}
