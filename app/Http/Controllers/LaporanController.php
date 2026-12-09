<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_akhir' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $tanggalMulai = $validated['tanggal_mulai'] ?? now()->startOfMonth()->toDateString();
        $tanggalAkhir = $validated['tanggal_akhir'] ?? now()->toDateString();

        $transaksis = $this->queryLaporan($tanggalMulai, $tanggalAkhir)
            ->with('user')
            ->latest('tanggal')
            ->paginate(10)
            ->withQueryString();

        $ringkasan = $this->queryLaporan($tanggalMulai, $tanggalAkhir)
            ->selectRaw('COUNT(*) as jumlah_transaksi, COALESCE(SUM(total_bayar), 0) as total_pendapatan')
            ->first();

        $jumlahMenuTerjual = DB::table('detail_transaksis')
            ->join('transaksis', 'detail_transaksis.transaksi_id', '=', 'transaksis.id')
            ->where('transaksis.status', 'selesai')
            ->whereDate('transaksis.tanggal', '>=', $tanggalMulai)
            ->whereDate('transaksis.tanggal', '<=', $tanggalAkhir)
            ->sum('detail_transaksis.qty');

        return view('laporan.index', compact(
            'transaksis',
            'ringkasan',
            'jumlahMenuTerjual',
            'tanggalMulai',
            'tanggalAkhir'
        ));
    }

    public function exportCsv(Request $request)
    {
        [$tanggalMulai, $tanggalAkhir] = $this->ambilTanggal($request);

        $transaksis = $this->queryLaporan($tanggalMulai, $tanggalAkhir)
            ->with('user', 'details.menu')
            ->latest('tanggal')
            ->get();

        $filename = 'laporan-penjualan-' . $tanggalMulai . '-sampai-' . $tanggalAkhir . '.csv';

        return response()->streamDownload(function () use ($transaksis) {
            $file = fopen('php://output', 'w');

            // BOM agar karakter UTF-8 terbaca dengan baik di Excel.
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Kode Transaksi',
                'Tanggal',
                'Staf',
                'Menu',
                'Jumlah',
                'Subtotal',
                'Total Transaksi',
                'Status',
            ], ';');

            foreach ($transaksis as $transaksi) {
                foreach ($transaksi->details as $detail) {
                    fputcsv($file, [
                        $transaksi->kode_transaksi,
                        $transaksi->tanggal,
                        $transaksi->user->name ?? '-',
                        $detail->menu->nama ?? '-',
                        $detail->qty,
                        $detail->subtotal,
                        $transaksi->total_bayar,
                        $transaksi->status,
                    ], ';');
                }
            }

            fclose($file);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportPdf(Request $request)
    {
        [$tanggalMulai, $tanggalAkhir] = $this->ambilTanggal($request);

        $transaksis = $this->queryLaporan($tanggalMulai, $tanggalAkhir)
            ->with('user', 'details.menu')
            ->latest('tanggal')
            ->get();

        $totalPendapatan = $transaksis->sum('total_bayar');
        $jumlahTransaksi = $transaksis->count();

        $pdf = Pdf::loadView('laporan.pdf', compact(
            'transaksis',
            'tanggalMulai',
            'tanggalAkhir',
            'totalPendapatan',
            'jumlahTransaksi'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('laporan-penjualan-' . $tanggalMulai . '.pdf');
    }

    private function queryLaporan(string $tanggalMulai, string $tanggalAkhir)
    {
        return Transaksi::where('status', 'selesai')
            ->whereDate('tanggal', '>=', $tanggalMulai)
            ->whereDate('tanggal', '<=', $tanggalAkhir);
    }

    private function ambilTanggal(Request $request): array
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        return [
            $validated['tanggal_mulai'],
            $validated['tanggal_akhir'],
        ];
    }
}
