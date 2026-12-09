<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Penjualan hari ini, hanya transaksi yang selesai
        $penjualanHariIni = Transaksi::whereDate('tanggal', today())
            ->where('status', 'selesai')
            ->sum('total_bayar');

        // Jumlah transaksi selesai hari ini
        $jumlahTransaksi = Transaksi::whereDate('tanggal', today())
            ->where('status', 'selesai')
            ->count();

        // Mencari menu yang paling banyak terjual
        $menuTerlaris = DB::table('detail_transaksis')
            ->join('menus', 'detail_transaksis.menu_id', '=', 'menus.id')
            ->join('transaksis', 'detail_transaksis.transaksi_id', '=', 'transaksis.id')
            ->where('transaksis.status', 'selesai')
            ->whereDate('transaksis.tanggal', today())
            ->select('menus.nama', DB::raw('SUM(detail_transaksis.qty) as total_terjual'))
            ->groupBy('menus.id', 'menus.nama')
            ->orderByDesc('total_terjual')
            ->first();

        // Menghitung bahan baku yang stoknya mencapai batas minimum
        $bahanHampirHabis = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        // Mengambil penjualan 7 hari terakhir
        $awalPeriode = Carbon::today()->subDays(6);

        $dataPenjualan = Transaksi::selectRaw(
                'DATE(tanggal) as tanggal, SUM(total_bayar) as total'
            )
            ->where('status', 'selesai')
            ->whereDate('tanggal', '>=', $awalPeriode)
            ->whereDate('tanggal', '<=', today())
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        // Menyiapkan data grafik
        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

        $grafikPenjualan = [];

        for ($i = 0; $i < 7; $i++) {
            $tanggal = Carbon::today()->subDays(6 - $i);
            $tanggalKey = $tanggal->format('Y-m-d');

            $grafikPenjualan[] = [
                'hari' => $namaHari[$tanggal->dayOfWeek],
                'total' => (float) ($dataPenjualan[$tanggalKey] ?? 0),
            ];
        }

        // Menghitung tinggi batang grafik
        $nilaiMaksimum = max(array_column($grafikPenjualan, 'total'));

        foreach ($grafikPenjualan as &$data) {
            $data['tinggi'] = $nilaiMaksimum > 0
                ? max(2, ($data['total'] / $nilaiMaksimum) * 100)
                : 2;
        }

        unset($data);

        return view('dashboard', compact(
            'penjualanHariIni',
            'jumlahTransaksi',
            'menuTerlaris',
            'bahanHampirHabis',
            'grafikPenjualan'
        ));
    }
}
