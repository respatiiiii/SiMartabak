<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\CatatanStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CatatanStokController extends Controller
{
    public function index(Request $request)
    {
        $query = CatatanStok::with(['bahanBaku', 'user']);

        if ($request->filled('search')) {
            $query->whereHas('bahanBaku', function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        $catatanStoks = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('catatan-stok.index', compact('catatanStoks'));
    }

    public function create()
    {
        $bahanBakus = BahanBaku::orderBy('nama')->get();

        return view('catatan-stok.create', compact('bahanBakus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bahan_baku_id' => [
                'required',
                'exists:bahan_bakus,id',
            ],
            'jenis' => [
                'required',
                Rule::in(['masuk', 'keluar']),
            ],
            'jumlah' => [
                'required',
                'numeric',
                'gt:0',
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'bahan_baku_id.required' => 'Bahan baku wajib dipilih.',
            'bahan_baku_id.exists' => 'Bahan baku tidak ditemukan.',
            'jenis.required' => 'Jenis catatan wajib dipilih.',
            'jenis.in' => 'Jenis catatan harus masuk atau keluar.',
            'jumlah.required' => 'Jumlah stok wajib diisi.',
            'jumlah.numeric' => 'Jumlah stok harus berupa angka.',
            'jumlah.gt' => 'Jumlah stok harus lebih dari nol.',
            'keterangan.max' => 'Keterangan maksimal 1000 karakter.',
        ]);

        DB::transaction(function () use ($validated) {
            $bahanBaku = BahanBaku::whereKey($validated['bahan_baku_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $stokSebelum = (float) $bahanBaku->stok;
            $jumlah = (float) $validated['jumlah'];

            if ($validated['jenis'] === 'masuk') {
                $stokSesudah = $stokSebelum + $jumlah;
            } else {
                if ($jumlah > $stokSebelum) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'jumlah' => 'Stok tidak mencukupi untuk pengeluaran ini.',
                    ]);
                }

                $stokSesudah = $stokSebelum - $jumlah;
            }

            $bahanBaku->update([
                'stok' => $stokSesudah,
            ]);

            CatatanStok::create([
                'bahan_baku_id' => $bahanBaku->id,
                'user_id' => auth()->id(),
                'jenis' => $validated['jenis'],
                'jumlah' => $jumlah,
                'stok_sebelum' => $stokSebelum,
                'stok_sesudah' => $stokSesudah,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return redirect()
            ->route('catatan-stok.index')
            ->with('success', 'Catatan stok berhasil disimpan.');
    }
}
