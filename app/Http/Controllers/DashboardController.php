<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $range = (int) $request->input('range', 7);

        if (! in_array($range, [7, 30, 365], true)) {
            $range = 7;
        }

        $mulai = Carbon::today()->subDays($range - 1);
        $akhir = Carbon::today()->endOfDay();

        // Transaksi selesai dalam periode terpilih
        $selesai = Transaksi::where('status', 'selesai')
            ->whereBetween('tanggal', [$mulai, $akhir]);

        $penjualanHariIni = (clone $selesai)->sum('total_bayar');
        $jumlahTransaksi = (clone $selesai)->count();

        $transaksiPending = Transaksi::where('status', 'diproses')
            ->whereBetween('tanggal', [$mulai, $akhir])
            ->count();

        // Lima menu terlaris
        $menuTerlarisList = DB::table('detail_transaksis')
            ->join('menus', 'detail_transaksis.menu_id', '=', 'menus.id')
            ->join('transaksis', 'detail_transaksis.transaksi_id', '=', 'transaksis.id')
            ->where('transaksis.status', 'selesai')
            ->whereBetween('transaksis.tanggal', [$mulai, $akhir])
            ->select('menus.nama', DB::raw('SUM(detail_transaksis.qty) as total_qty'))
            ->groupBy('menus.id', 'menus.nama')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Peringatan stok dan kedaluwarsa
        $bahanHampirHabis = BahanBaku::whereColumn('stok', '<=', 'stok_minimum')
            ->orderBy('stok')
            ->get();

        $bahanDekatExpired = BahanBaku::select('*', 'tanggal_kadaluarsa as tanggal_expired')
            ->whereDate('tanggal_kadaluarsa', '<=', Carbon::today()->addDays(30))
            ->orderBy('tanggal_kadaluarsa')
            ->get();

        $totalSku = BahanBaku::count();

        // Data grafik: harian, atau bulanan untuk 1 tahun
        $perHari = (clone $selesai)
            ->selectRaw('DATE(tanggal) as hari, SUM(total_bayar) as total')
            ->groupByRaw('DATE(tanggal)')
            ->pluck('total', 'hari');

        $grafik = [];

        for ($tgl = $mulai->copy(); $tgl->lte($akhir); $tgl->addDay()) {
            $label = $range === 365
                ? $tgl->locale('id')->translatedFormat('M y')
                : ($range === 30 ? $tgl->format('d/m') : $tgl->locale('id')->translatedFormat('D'));

            $grafik[$label] = ($grafik[$label] ?? 0)
                + (float) ($perHari[$tgl->format('Y-m-d')] ?? 0);
        }

        $grafikLabels = array_keys($grafik);
        $grafikValues = array_values($grafik);

        return view('dashboard', compact(
            'range',
            'penjualanHariIni',
            'jumlahTransaksi',
            'transaksiPending',
            'menuTerlarisList',
            'bahanHampirHabis',
            'bahanDekatExpired',
            'totalSku',
            'grafikLabels',
            'grafikValues'
        ));
    }
}
