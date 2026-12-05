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

        $transaksis = $query->latest()->paginate(10)->withQueryString();

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $menus = Menu::with('bahanBakus')->where('is_available', true)->get();
        return view('transaksi.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'exists:menus,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated) {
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

            $transaksi = Transaksi::create([
                'kode_transaksi' => 'TRX-' . now()->format('YmdHis') . '-' . rand(10, 99),
                'user_id' => Auth::id(),
                'tanggal' => now(),
                'total_bayar' => $totalBayar,
                'status' => 'diproses',
            ]);

            foreach ($preparedItems as $item) {
                $transaksi->details()->create($item);
            }
        });

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dibuat.');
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
        $menus = Menu::where('is_available', true)->get();

        return view('transaksi.edit', compact('transaksi', 'menus'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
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

        return redirect()->route('transaksi.index')->with('success', 'Item transaksi diperbarui.');
    }

    public function updateStatus(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:diproses,selesai'],
        ]);

        if ($transaksi->status === 'batal') {
            return back()->withErrors(['status' => 'Transaksi yang sudah dibatalkan tidak dapat diubah statusnya.']);
        }

        $transaksi->update(['status' => $validated['status']]);

        return back()->with('success', 'Status transaksi diperbarui.');
    }

    public function cancel(Request $request, Transaksi $transaksi)
    {
        $validated = $request->validate([
            'alasan_batal' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        if ($transaksi->status === 'batal') {
            return back()->withErrors(['status' => 'Transaksi sudah dibatalkan.']);
        }

        DB::transaction(function () use ($transaksi, $validated) {
            $transaksi->load('details.menu.bahanBakus');
            $this->kembalikanStokTransaksi($transaksi);

            $transaksi->update([
                'status' => 'batal',
                'alasan_batal' => $validated['alasan_batal'],
            ]);
        });

        return back()->with('success', 'Transaksi dibatalkan dan stok bahan baku dikembalikan.');
    }

    private function potongStokDariMenu(Menu $menu, int $qty): void
    {
        foreach ($menu->bahanBakus as $bahan) {
            $kebutuhan = (float) $bahan->pivot->jumlah_pakai * $qty;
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
                $kembali = (float) $bahan->pivot->jumlah_pakai * (int) $detail->qty;
                $bahan->increment('stok', $kembali);
            }
        }
    }
}