<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Services\MenuAvailabilityService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BahanBakuController extends Controller
{
    private const STOK_MINIMUM_TETAP = 5;

    public function index(Request $request)
    {
        $today = now()->toDateString();
        $limitDate = now()->addDays(30)->toDateString();

        $query = BahanBaku::query();

        // Pencarian berdasarkan nama atau kode barang
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('kode_barang', 'like', '%' . $search . '%');
            });
        }

        if (in_array($request->input('jenis'), ['utama', 'pendukung'], true)) {
            $query->where('jenis', $request->input('jenis'));
        }

        // Filter berdasarkan status
        switch ($request->input('status')) {
            case 'expired':
                $query->whereDate('tanggal_kadaluarsa', '<', $today);
                break;

            case 'mendekati_exp':
                $query->whereDate('tanggal_kadaluarsa', '>=', $today)
                    ->whereDate('tanggal_kadaluarsa', '<=', $limitDate);
                break;

            case 'habis':
                $query->where('stok', '<=', 0)
                    ->where(function ($q) use ($today) {
                        $q->whereNull('tanggal_kadaluarsa')
                            ->orWhereDate('tanggal_kadaluarsa', '>=', $today);
                    });
                break;

            case 'menipis':
                $query->where('stok', '>', 0)
                    ->whereColumn('stok', '<', 'stok_minimum')
                    ->where(function ($q) use ($limitDate) {
                        $q->whereNull('tanggal_kadaluarsa')
                            ->orWhereDate('tanggal_kadaluarsa', '>', $limitDate);
                    });
                break;

            case 'aman':
                $query->where('stok', '>', 0)
                    ->whereColumn('stok', '>=', 'stok_minimum')
                    ->where(function ($q) use ($limitDate) {
                        $q->whereNull('tanggal_kadaluarsa')
                            ->orWhereDate('tanggal_kadaluarsa', '>', $limitDate);
                    });
                break;
        }

        // Pengurutan data (prioritas expired terdekat)
        $allowedSort = [
            'kode_barang',
            'nama',
            'stok',
            'stok_minimum',
            'tanggal_kadaluarsa',
        ];

        $sort = in_array($request->input('sort'), $allowedSort, true)
            ? $request->input('sort')
            : 'tanggal_kadaluarsa';

        if ($sort === 'tanggal_kadaluarsa') {
            $query->orderByRaw('tanggal_kadaluarsa IS NULL')
                ->orderBy('tanggal_kadaluarsa', 'asc')
                ->orderBy('id', 'desc');
        } else {
            $query->orderBy($sort, 'asc')->orderBy('id');
        }

        $bahanBakus = $query->paginate(10)->withQueryString();

        // Menghitung jumlah bahan dengan stok menipis
        $lowStockCount = BahanBaku::whereColumn('stok', '<', 'stok_minimum')->count();

        return view('bahan-baku.index', compact('bahanBakus', 'lowStockCount'));
    }

    public function create()
    {
        return view('bahan-baku.create');
    }

    // Menambahkan bahan baku dengan kode otomatis per batch/item
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['stok_minimum'] = self::STOK_MINIMUM_TETAP;

        DB::transaction(function () use ($data) {
            $data['kode_barang'] = 'TMP-' . Str::upper(Str::random(12));

            $bahanBaku = BahanBaku::create($data);

            $bahanBaku->update([
                'kode_barang' => 'BB-' . str_pad($bahanBaku->id, 4, '0', STR_PAD_LEFT),
            ]);
        });

        app(MenuAvailabilityService::class)->refresh();

        return redirect()->route('bahan-baku.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(BahanBaku $bahanBaku)
    {
        return view('bahan-baku.edit', compact('bahanBaku'));
    }

    public function update(Request $request, BahanBaku $bahanBaku)
    {
        $data = $this->validated($request);
        $data['stok_minimum'] = self::STOK_MINIMUM_TETAP;

        $bahanBaku->update($data);

        app(MenuAvailabilityService::class)->refresh();

        return redirect()->route('bahan-baku.index')
            ->with('success', 'Bahan baku berhasil diperbarui.');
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

        return redirect()->route('bahan-baku.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }

    // Validasi data bahan baku (boleh duplikat nama asal beda kode_barang)
    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(['utama', 'pendukung'])],
            'satuan' => ['required', 'string', 'max:30'],
            'stok' => ['required', 'numeric', 'min:0'],
            'tanggal_kadaluarsa' => ['nullable', 'date'],
        ], [
            'nama.required' => 'Nama bahan wajib diisi.',
            'satuan.required' => 'Satuan wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.numeric' => 'Stok harus berupa angka.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'tanggal_kadaluarsa.date' => 'Tanggal kedaluwarsa tidak valid.',
        ]);
    }
}