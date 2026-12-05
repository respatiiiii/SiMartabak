<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $query = Menu::with('bahanBakus');

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $menus = $query->orderBy('nama')->paginate(10)->withQueryString();

        return view('menus.index', compact('menus'));
    }

    public function create()
    {
        $bahanBakus = BahanBaku::orderBy('nama')->get();
        return view('menus.create', compact('bahanBakus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'harga' => ['required', 'numeric', 'min:0'],
            'komposisi' => ['nullable', 'array'],
            'komposisi.*.bahan_baku_id' => ['nullable', 'exists:bahan_bakus,id'],
            'komposisi.*.jumlah_pakai' => ['nullable', 'numeric', 'min:0.01'],
        ]);

        $menu = Menu::create([
            'nama' => $validated['nama'],
            'harga' => $validated['harga'],
            'is_available' => true,
        ]);

        $this->syncKomposisi($menu, $validated['komposisi'] ?? []);

        return redirect()->route('menus.index')->with('success', 'Menu berhasil disimpan.');
    }

    public function edit(Menu $menu)
    {
        $menu->load('bahanBakus');
        $bahanBakus = BahanBaku::orderBy('nama')->get();

        return view('menus.edit', compact('menu', 'bahanBakus'));
    }

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'harga' => ['required', 'numeric', 'min:0'],
            'is_available' => ['nullable', 'boolean'],
            'komposisi' => ['nullable', 'array'],
            'komposisi.*.bahan_baku_id' => ['nullable', 'exists:bahan_bakus,id'],
            'komposisi.*.jumlah_pakai' => ['nullable', 'numeric', 'min:0.01'],
        ]);

        $menu->update([
            'nama' => $validated['nama'],
            'harga' => $validated['harga'],
            'is_available' => $request->has('is_available'),
        ]);

        $this->syncKomposisi($menu, $validated['komposisi'] ?? []);

        return redirect()->route('menus.index')->with('success', 'Menu diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $menu->bahanBakus()->detach();
        $menu->delete();

        return redirect()->route('menus.index')->with('success', 'Menu dihapus.');
    }

    private function syncKomposisi(Menu $menu, array $komposisi): void
    {
        $syncData = [];
        foreach ($komposisi as $row) {
            if (! empty($row['bahan_baku_id']) && ! empty($row['jumlah_pakai'])) {
                $syncData[$row['bahan_baku_id']] = ['jumlah_pakai' => $row['jumlah_pakai']];
            }
        }
        $menu->bahanBakus()->sync($syncData);
    }
}