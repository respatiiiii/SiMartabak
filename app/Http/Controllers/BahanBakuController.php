<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Services\MenuAvailabilityService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BahanBakuController extends Controller
{
    public function index(Request $request)
    {
        $query = BahanBaku::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        match ($request->input('status')) {
            'menipis' => $query->whereColumn('stok', '<', 'stok_minimum'),
            'aman' => $query->whereColumn('stok', '>=', 'stok_minimum'),
            default => null,
        };

        $sort = in_array($request->input('sort'), ['nama', 'stok', 'stok_minimum'], true)
            ? $request->input('sort')
            : 'nama';

        $query->orderBy($sort, 'asc')->orderBy('id');

        $bahanBakus = $query->paginate(10)->withQueryString();
        $lowStockCount = BahanBaku::whereColumn('stok', '<', 'stok_minimum')->count();

        return view('bahan-baku.index', compact('bahanBakus', 'lowStockCount'));
    }

    public function create()
    {
        return view('bahan-baku.create');
    }

    public function store(Request $request)
    {
        BahanBaku::create($this->validated($request));

        app(MenuAvailabilityService::class)->refresh();

        return redirect()
            ->route('bahan-baku.index')
            ->with('success', 'Bahan baku ditambahkan.');
    }

    public function edit(BahanBaku $bahanBaku)
    {
        return view('bahan-baku.edit', compact('bahanBaku'));
    }

    public function update(Request $request, BahanBaku $bahanBaku)
    {
        $bahanBaku->update($this->validated($request, $bahanBaku));

        app(MenuAvailabilityService::class)->refresh();

        return redirect()
            ->route('bahan-baku.index')
            ->with('success', 'Bahan baku diperbarui.');
    }

    public function destroy(BahanBaku $bahanBaku)
    {
        try {
            $bahanBaku->delete();

            app(MenuAvailabilityService::class)->refresh();

        } catch (QueryException $e) {
            return redirect()
                ->route('bahan-baku.index')
                ->with('error', 'Bahan baku tidak bisa dihapus karena masih dipakai data lain.');
        }

        return redirect()
            ->route('bahan-baku.index')
            ->with('success', 'Bahan baku dihapus.');
    }

    private function validated(Request $request, ?BahanBaku $bahanBaku = null): array
    {
        return $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('bahan_bakus', 'nama')->ignore($bahanBaku?->id),
            ],

            'satuan' => ['required', 'string', 'max:30'],
            'stok' => ['required', 'numeric', 'min:0'],
            'stok_minimum' => ['required', 'numeric', 'min:0'],

        ], [
            'nama.required' => 'Nama bahan wajib diisi.',
            'nama.unique' => 'Nama bahan sudah terdaftar.',
            'satuan.required' => 'Satuan wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.numeric' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'stok_minimum.numeric' => 'Stok minimum harus berupa angka.',
            'stok_minimum.min' => 'Stok minimum tidak boleh negatif.',
        ]);
    }
}
