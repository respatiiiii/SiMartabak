<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\CatatanStok;
use App\Models\Menu;
use App\Services\MenuAvailabilityService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MenuController extends Controller
{
    // Menampilkan daftar menu.
    public function index(Request $request)
    {
        $query = Menu::with('bahanBakus');

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $menus = $query->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('menus.index', compact('menus'));
    }

    // Form tambah menu.
    public function create()
    {
        $bahanBakus = BahanBaku::orderBy('nama')->get();

        return view('menus.create', compact('bahanBakus'));
    }

    // Menyimpan menu baru.
    public function store(Request $request)
    {
        $validated = $this->validateMenu($request);

        DB::transaction(function () use ($validated) {

            $menu = Menu::create([
                'nama' => $validated['nama'],
                'harga' => $validated['harga_besar'],
                'harga_besar' => $validated['harga_besar'],
                'harga_sedang' => $validated['harga_sedang'],
                'is_available' => true,
            ]);

            $this->syncKomposisi(
                $menu,
                $validated['komposisi'] ?? []
            );

            app(MenuAvailabilityService::class)->refresh();
        });

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // Form edit menu.
    public function edit(Menu $menu)
    {
        $menu->load('bahanBakus');

        $bahanBakus = BahanBaku::orderBy('nama')->get();

        return view('menus.edit', compact('menu', 'bahanBakus'));
    }

    // Memperbarui menu.
    public function update(Request $request, Menu $menu)
    {
        $validated = $this->validateMenu($request);

        DB::transaction(function () use ($validated, $menu) {

            $menu->update([
                'nama' => $validated['nama'],
                'harga' => $validated['harga_besar'],
                'harga_besar' => $validated['harga_besar'],
                'harga_sedang' => $validated['harga_sedang'],
            ]);

            $this->syncKomposisi(
                $menu,
                $validated['komposisi'] ?? []
            );

            app(MenuAvailabilityService::class)->refresh();
        });

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    // Menghapus menu.
    public function destroy(Menu $menu)
    {
        $menu->bahanBakus()->detach();
        $menu->delete();

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }

    // Menyimpan pemakaian bahan berdasarkan jumlah loyang.
    public function storePemakaian(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => ['required', 'exists:menus,id'],
            'ukuran' => ['required', 'in:besar,sedang'],
            'jumlah_loyang' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        DB::transaction(function () use ($validated) {

            $menu = Menu::with('bahanBakus')
                ->whereKey($validated['menu_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (!$menu->is_available) {
                throw ValidationException::withMessages([
                    'menu_id' => 'Menu sedang tidak tersedia.'
                ]);
            }

            if ($menu->bahanBakus->isEmpty()) {
                throw ValidationException::withMessages([
                    'menu_id' => 'Resep bahan baku belum diatur.'
                ]);
            }

            $kolom = $validated['ukuran'] === 'besar'
                ? 'jumlah_pakai_besar'
                : 'jumlah_pakai_sedang';

            $jumlahLoyang = (int) $validated['jumlah_loyang'];

            // Periksa semua kebutuhan stok terlebih dahulu.
            $kebutuhan = [];

            foreach ($menu->bahanBakus as $bahan) {

                $takaran = (float) $bahan->pivot->{$kolom};

                if ($takaran <= 0) {
                    throw ValidationException::withMessages([
                        'menu_id' => 'Takaran resep belum lengkap untuk ukuran loyang yang dipilih.'
                    ]);
                }

                $kebutuhan[$bahan->id] = $takaran * $jumlahLoyang;
            }

            // Kurangi stok dan buat catatan stok.
            foreach ($kebutuhan as $bahanId => $jumlah) {

                $bahan = BahanBaku::whereKey($bahanId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $stokSebelum = (float) $bahan->stok;

                if ($stokSebelum < $jumlah) {
                    throw ValidationException::withMessages([
                        'menu_id' => "Stok {$bahan->nama} tidak mencukupi. Dibutuhkan {$jumlah} {$bahan->satuan}, tersedia {$stokSebelum} {$bahan->satuan}."
                    ]);
                }

                $stokSesudah = $stokSebelum - $jumlah;

                $bahan->update([
                    'stok' => $stokSesudah
                ]);

                CatatanStok::create([
                    'bahan_baku_id' => $bahan->id,
                    'user_id' => auth()->id(),
                    'jenis' => 'keluar',
                    'jumlah' => $jumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'keterangan' => "Produksi {$menu->nama} - {$jumlahLoyang} loyang {$validated['ukuran']}",
                ]);
            }

            // Perbarui status seluruh menu setelah stok berkurang.
            app(MenuAvailabilityService::class)->refresh();
        });

        return redirect()
            ->route('menus.index')
            ->with('success', 'Pemakaian bahan berhasil disimpan dan stok telah diperbarui.');
    }

    // Validasi data menu.
    private function validateMenu(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:120'],

            'harga_besar' => ['required', 'numeric', 'min:0'],
            'harga_sedang' => ['required', 'numeric', 'min:0'],

            'komposisi' => ['nullable', 'array'],

            'komposisi.*.bahan_baku_id' => [
                'nullable',
                'exists:bahan_bakus,id'
            ],

            'komposisi.*.jumlah_pakai_besar' => [
                'nullable',
                'numeric',
                'min:0'
            ],

            'komposisi.*.jumlah_pakai_sedang' => [
                'nullable',
                'numeric',
                'min:0'
            ],
        ]);
    }

    // Menyimpan komposisi bahan untuk kedua ukuran loyang.
    private function syncKomposisi(Menu $menu, array $komposisi): void
    {
        $syncData = [];

        foreach ($komposisi as $row) {

            if (empty($row['bahan_baku_id'])) {
                continue;
            }

            $besar = (float) ($row['jumlah_pakai_besar'] ?? 0);
            $sedang = (float) ($row['jumlah_pakai_sedang'] ?? 0);

            if ($besar > 0 || $sedang > 0) {
                $syncData[$row['bahan_baku_id']] = [
                    'jumlah_pakai' => $besar,
                    'jumlah_pakai_besar' => $besar,
                    'jumlah_pakai_sedang' => $sedang,
                ];
            }
        }

        $menu->bahanBakus()->sync($syncData);
    }
}
