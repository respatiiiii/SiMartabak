<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\CatatanStok;
use App\Services\MenuAvailabilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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
                    throw ValidationException::withMessages([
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

    public function edit(CatatanStok $catatanStok)
    {
        $catatanStok->load('bahanBaku');

        return view('catatan-stok.edit', compact('catatanStok'));
    }

    public function update(Request $request, CatatanStok $catatanStok)
    {
        $validated = $request->validate([
            'jenis' => ['required', Rule::in(['masuk', 'keluar'])],
            'jumlah' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999.99'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ], [
            'jenis.required' => 'Jenis catatan wajib dipilih.',
            'jenis.in' => 'Jenis catatan harus masuk atau keluar.',
            'jumlah.required' => 'Jumlah stok wajib diisi.',
            'jumlah.numeric' => 'Jumlah stok harus berupa angka.',
            'jumlah.decimal' => 'Jumlah stok maksimal 2 angka di belakang koma.',
            'jumlah.gt' => 'Jumlah stok harus lebih dari nol.',
            'jumlah.max' => 'Jumlah stok terlalu besar.',
            'keterangan.max' => 'Keterangan maksimal 1000 karakter.',
        ]);

        DB::transaction(function () use ($validated, $catatanStok) {
            // Kunci dan baca ulang supaya tidak bentrok dengan perubahan lain
            $catatan = CatatanStok::whereKey($catatanStok->id)->lockForUpdate()->firstOrFail();

            $selisih = $this->efek($validated['jenis'], $validated['jumlah'])
                - $this->efek($catatan->jenis, $catatan->jumlah);

            $this->sesuaikanStok($catatan, $selisih);

            $catatan->update([
                'jenis' => $validated['jenis'],
                'jumlah' => $validated['jumlah'],
                'stok_sesudah' => round((float) $catatan->stok_sebelum
                    + $this->efek($validated['jenis'], $validated['jumlah']), 2),
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        app(MenuAvailabilityService::class)->refresh();

        return redirect()
            ->route('catatan-stok.index')
            ->with('success', 'Catatan stok berhasil diperbarui.');
    }

    public function destroy(CatatanStok $catatanStok)
    {
        DB::transaction(function () use ($catatanStok) {
            $catatan = CatatanStok::whereKey($catatanStok->id)->lockForUpdate()->firstOrFail();

            $this->sesuaikanStok($catatan, -$this->efek($catatan->jenis, $catatan->jumlah));

            $catatan->delete();
        });

        app(MenuAvailabilityService::class)->refresh();

        return redirect()
            ->route('catatan-stok.index')
            ->with('success', 'Catatan stok berhasil dihapus.');
    }

    // Stok masuk bernilai positif, stok keluar bernilai negatif
    private function efek(string $jenis, $jumlah): float
    {
        return $jenis === 'masuk' ? (float) $jumlah : -(float) $jumlah;
    }

    // Koreksi stok bahan dan riwayat sesudah catatan ini. Wajib di dalam transaksi DB.
    private function sesuaikanStok(CatatanStok $catatan, float $selisih): void
    {
        if (round($selisih, 2) == 0) {
            return;
        }

        $bahan = BahanBaku::whereKey($catatan->bahan_baku_id)->lockForUpdate()->firstOrFail();

        $berikutnya = CatatanStok::where('bahan_baku_id', $bahan->id)
            ->where('id', '>', $catatan->id)
            ->lockForUpdate()
            ->get();

        $nilai = [
            (float) $bahan->stok,
            (float) $catatan->stok_sesudah,
        ];

        foreach ($berikutnya as $item) {
            $nilai[] = (float) $item->stok_sebelum;
            $nilai[] = (float) $item->stok_sesudah;
        }

        if (round(min($nilai) + $selisih, 2) < 0) {
            throw ValidationException::withMessages([
                'jumlah' => 'Perubahan ditolak karena stok akan menjadi minus (sebagian sudah terpakai).',
            ]);
        }

        $bahan->update(['stok' => round((float) $bahan->stok + $selisih, 2)]);

        foreach ($berikutnya as $item) {
            $item->update([
                'stok_sebelum' => round((float) $item->stok_sebelum + $selisih, 2),
                'stok_sesudah' => round((float) $item->stok_sesudah + $selisih, 2),
            ]);
        }
    }
}