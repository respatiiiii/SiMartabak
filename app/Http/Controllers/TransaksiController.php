<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['user', 'details.menu']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('kode_transaksi', 'like', '%' . $request->search . '%');
        }

        $transaksis = $query->latest('tanggal')->latest('id')->paginate(10)->withQueryString();

        return view('transaksi.riwayat', compact('transaksis'));
    }

    public function create()
    {
        $menus = Menu::with('bahanBakus')->orderBy('nama')->get();

        // Sinkronkan status ketersediaan menu dengan resep & stok bahan baku
        $menus->each(function (Menu $menu) {
            if ($menu->bahanBakus->isEmpty()) {
                $menu->is_available = false;
                $menu->status_reason = 'Resep belum diatur.';
                return;
            }

            $cukup = true;
            foreach ($menu->bahanBakus as $bahan) {
                $butuh = $this->roundQty((float) $bahan->pivot->jumlah_pakai);
                if ((float) $bahan->stok < $butuh) {
                    $cukup = false;
                    break;
                }
            }

            $menu->is_available = $cukup;
            $menu->status_reason = $cukup ? 'Sedang • Besar' : 'Stok bahan kurang.';
        });

        return view('transaksi.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $filteredItems = collect($request->input('items', []))
            ->filter(fn ($row) => !empty($row['menu_id']))
            ->values()
            ->all();
        $request->merge(['items' => $filteredItems]);

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ]);

        /** @var Transaksi $transaksi */
        $transaksi = DB::transaction(function () use ($validated) {
            $totalBayar = 0;
            $preparedItems = [];

            foreach ($validated['items'] as $row) {
                $menu = Menu::with('bahanBakus')->lockForUpdate()->findOrFail($row['menu_id']);
                $qty = (int) $row['qty'];
                $subtotal = (float) $menu->harga * $qty;
                $totalBayar += $subtotal;

                $this->potongStokDariMenu($menu, $qty);

                $preparedItems[] = [
                    'menu_id' => $menu->id,
                    'qty' => $qty,
                    'harga_satuan' => $menu->harga,
                    'subtotal' => $subtotal,
                ];
            }

            $trx = Transaksi::create([
                'kode_transaksi' => 'TRX-' . now()->format('YmdHis') . '-' . rand(10, 99),
                'user_id' => Auth::id(),
                'tanggal' => now(),
                'total_bayar' => $totalBayar,
                'status' => 'diproses',
                'status_pembayaran' => 'belum_bayar',
            ]);

            foreach ($preparedItems as $item) {
                $trx->details()->create($item);
            }

            return $trx;
        });

        $nomorUrutHariIni = Transaksi::whereDate('created_at', today())->count();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'transaksi' => [
                    'id' => $transaksi->id,
                    'kode_transaksi' => $transaksi->kode_transaksi,
                    'nomor_antrean' => 'Pesanan #' . $nomorUrutHariIni,
                    'tanggal' => (string) $transaksi->tanggal,
                    'kasir' => Auth::user()->name ?? '-',
                    'total_bayar' => (float) $transaksi->total_bayar,
                    'status_pembayaran' => $transaksi->status_pembayaran ?? 'belum_bayar',
                ],
            ], 201);
        }

        return $this->redirectWithSuccess('transaksi.index', 'Transaksi berhasil dibuat.');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['details.menu', 'user']);

        return view('transaksi.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'diproses') {
            return redirect()->route('transaksi.index')
                ->withErrors(['status' => 'Hanya transaksi berstatus diproses yang bisa diubah.']);
        }

        $transaksi->load('details.menu');
        $menus = Menu::where('is_available', true)->orderBy('nama')->get();

        return view('transaksi.edit', compact('transaksi', 'menus'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $filteredItems = collect($request->input('items', []))
            ->filter(fn ($row) => !empty($row['menu_id']))
            ->values()
            ->all();
        $request->merge(['items' => $filteredItems]);

        if ($transaksi->status !== 'diproses') {
            abort(403, 'Transaksi yang sudah selesai atau batal tidak dapat diubah.');
        }

        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated, $transaksi) {
            $transaksi->load('details.menu.bahanBakus');
            $this->kembalikanStokTransaksi($transaksi);
            $transaksi->details()->delete();

            $totalBayar = 0;
            foreach ($validated['items'] as $row) {
                $menu = Menu::with('bahanBakus')->lockForUpdate()->findOrFail($row['menu_id']);
                $qty = (int) $row['qty'];
                $subtotal = (float) $menu->harga * $qty;
                $totalBayar += $subtotal;

                $this->potongStokDariMenu($menu, $qty);

                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'menu_id' => $menu->id,
                    'qty' => $qty,
                    'harga_satuan' => $menu->harga,
                    'subtotal' => $subtotal,
                ]);
            }

            $transaksi->update(['total_bayar' => $totalBayar]);
        });

        return $this->redirectWithSuccess('transaksi.index', 'Item transaksi diperbarui.');
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:diproses,selesai'],
        ]);

        if ($transaksi->status === 'batal') {
            return back()->withErrors(['status' => 'Transaksi yang sudah dibatalkan tidak dapat diubah statusnya.']);
        }

        if ($validated['status'] === 'selesai' && $transaksi->status_pembayaran !== 'lunas') {
            return redirect()->route('transaksi.bayar', $transaksi);
        }

        $transaksi->update(['status' => $validated['status']]);

        return $this->backWithSuccess('Status transaksi diperbarui.');
    }

    public function cancel(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'alasan_batal' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        if ($transaksi->status === 'batal') {
            return back()->withErrors(['status' => 'Transaksi sudah dibatalkan.']);
        }

        if ($transaksi->status_pembayaran === 'lunas') {
            return back()->withErrors(['status' => 'Transaksi yang sudah lunas tidak dapat dibatalkan.']);
        }

        DB::transaction(function () use ($transaksi, $validated) {
            $transaksi->load('details.menu.bahanBakus');
            $this->kembalikanStokTransaksi($transaksi);

            $transaksi->update([
                'status' => 'batal',
                'alasan_batal' => $validated['alasan_batal'],
            ]);
        });

        return $this->backWithSuccess('Transaksi dibatalkan dan stok bahan baku dikembalikan.');
    }

    private function potongStokDariMenu(Menu $menu, int $qty): void
    {
        foreach ($menu->bahanBakus as $bahan) {
            $kebutuhan = $this->roundQty((float) $bahan->pivot->jumlah_pakai * $qty);
            if ((float) $bahan->stok < $kebutuhan) {
                throw ValidationException::withMessages([
                    'items' => "Stok {$bahan->nama} tidak mencukupi (butuh {$kebutuhan} {$bahan->satuan}, sisa {$bahan->stok}).",
                ]);
            }
            $bahan->decrement('stok', $kebutuhan);
        }
    }

    private function kembalikanStokTransaksi(Transaksi $transaksi): void
    {
        foreach ($transaksi->details as $detail) {
            $detail->loadMissing('menu.bahanBakus');
            foreach ($detail->menu->bahanBakus as $bahan) {
                $kembali = $this->roundQty((float) $bahan->pivot->jumlah_pakai * (int) $detail->qty);
                $bahan->increment('stok', $kembali);
            }
        }
    }

    private function roundQty(float $qty): float
    {
        return round($qty, 3);
    }

    protected function redirectWithSuccess(string $route, string $message)
    {
        return redirect()->route($route)->with('success', $message);
    }

    protected function backWithSuccess(string $message)
    {
        return back()->with('success', $message);
    }
}