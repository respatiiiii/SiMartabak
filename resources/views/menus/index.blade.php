
@extends('bahan-baku._layout')

@section('title', 'Menu Martabak')

@section('content')

<style>
    .menu-section {
        margin-bottom: 24px;
    }

    .section-heading {
        font-size: 17px;
        font-weight: 800;
        color: #24160d;
        margin-bottom: 6px;
    }

    .section-description {
        color: #776457;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .production-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 16px;
        margin-bottom: 18px;
    }

    .price-info {
        background: #fff7e9;
        border: 1px solid #f0d6aa;
        border-radius: 12px;
        padding: 14px 16px;
        color: #75400f;
        font-weight: 700;
        margin: 16px 0;
    }

    .recipe-table {
        overflow-x: auto;
        border: 1px solid #eadfd2;
        border-radius: 12px;
    }

    .recipe-table table {
        min-width: 500px;
    }

    .menu-name {
        font-weight: 800;
        color: #24160d;
    }

    .menu-price {
        font-weight: 700;
        color: #8e5418;
        white-space: nowrap;
    }

    .recipe-item {
        margin-bottom: 8px;
        line-height: 1.6;
    }

    .recipe-item:last-child {
        margin-bottom: 0;
    }

    .recipe-size {
        color: #776457;
        font-size: 12px;
    }

    .quantity-section {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: 20px 0;
    }

    .quantity-section label {
        font-weight: 700;
        margin-bottom: 10px;
    }

    .quantity-control {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
    }

    .quantity-control .input {
        width: 80px;
        text-align: center;
    }

    .quantity-control button {
        min-width: 40px;
    }

    .card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .stock-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        margin-top: 5px;
    }

    .stock-sufficient {
        background: #e5f5e9;
        color: #23753b;
    }

    .stock-insufficient {
        background: #fde8e7;
        color: #b42318;
    }

    .stock-warning {
        background: #fff2d9;
        color: #96600b;
    }

    .stock-value {
        font-weight: 700;
        color: #24160d;
    }

    .stock-list {
        margin-top: 16px;
        padding: 16px;
        background: #fff7e9;
        border: 1px solid #f0d6aa;
        border-radius: 12px;
    }

    .stock-list h4 {
        margin-bottom: 12px;
        color: #75400f;
        font-size: 15px;
        font-weight: 800;
    }

    .stock-list-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        border-bottom: 1px solid #eadfd2;
    }

    .stock-list-item:last-child {
        border-bottom: none;
    }

    .stock-list-item strong {
        color: #24160d;
    }

    .stock-list-item .stock-amount {
        text-align: right;
        white-space: nowrap;
    }

    .availability-reason {
        display: block;
        margin-top: 6px;
        color: #b42318;
        font-size: 12px;
        line-height: 1.5;
    }

    .availability-ok {
        display: block;
        margin-top: 6px;
        color: #23753b;
        font-size: 12px;
    }

    @media (max-width: 600px) {
        .main {
            padding: 20px 15px;
        }

        .page-title {
            font-size: 21px;
        }
    }
</style>

<div class="page-header">
    <div>
        <h1 class="page-title">Menu Martabak 78</h1>
        <p class="page-subtitle">
            Kelola daftar menu, harga, resep, dan pemakaian bahan baku.
        </p>
    </div>

    @if(auth()->user()->role === 'pemilik')
        <a href="{{ route('menus.create') }}" class="btn btn-primary">
            + Tambah Menu
        </a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

{{-- INFORMASI UNTUK PEMILIK --}}

@if(auth()->user()->role === 'pemilik')
    <div class="card menu-section">
        <div class="card-heading">
            <div>
                <h3 class="section-heading">Informasi Stok Bahan Baku</h3>
                <p class="section-description">
                    Pantau persediaan bahan baku melalui halaman Bahan Baku.
                </p>
            </div>

            <a href="{{ route('bahan-baku.index') }}" class="btn btn-primary">
                Lihat Stok Bahan Baku
            </a>
        </div>
    </div>
@endif

{{-- FORM PEMAKAIAN BAHAN UNTUK STAF --}}

@if(auth()->user()->role === 'staf')
    <div class="card menu-section">
        <div class="card-heading">
            <div>
                <h3 class="section-heading">Catat Pemakaian Bahan</h3>
                <p class="section-description">
                    Pilih menu dan jumlah produksi untuk menghitung kebutuhan bahan serta melihat stok yang tersedia.
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('menus.pemakaian') }}" id="pemakaianForm">
            @csrf

            <div class="production-grid">
                <div class="field">
                    <label for="menu_id">Pilih Menu</label>

                    <select class="select" name="menu_id" id="menu_id" required>
                        <option value="">Pilih Menu</option>

                        @foreach($menus as $menu)
                            @php
                                $bahanHabis = $menu->bahanBakus->filter(function ($bahan) {
                                    return (float) $bahan->stok <= 0;
                                });

                                $menuTersedia = $menu->bahanBakus->isNotEmpty()
                                    && $bahanHabis->isEmpty();
                            @endphp

                            <option
                                value="{{ $menu->id }}"
                                {{ old('menu_id') == $menu->id ? 'selected' : '' }}
                                {{ !$menuTersedia ? 'disabled' : '' }}
                            >
                                {{ $menu->nama }}
                                {{ !$menuTersedia ? '(Tidak Tersedia)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="ukuran">Ukuran Loyang</label>

                    <select class="select" name="ukuran" id="ukuran" required>
                        <option value="besar" {{ old('ukuran', 'besar') === 'besar' ? 'selected' : '' }}>Besar</option>
                        <option value="sedang" {{ old('ukuran') === 'sedang' ? 'selected' : '' }}>Sedang</option>
                    </select>
                </div>
            </div>

            {{-- JUMLAH LOYANG DI TENGAH --}}

            <div class="quantity-section">
                <label for="jumlah_loyang">Jumlah Loyang</label>

                <div class="quantity-control">
                    <button type="button" class="btn btn-outline" id="kurang">−</button>

                    <input
                        class="input"
                        type="number"
                        name="jumlah_loyang"
                        id="jumlah_loyang"
                        min="1"
                        max="100"
                        value="{{ old('jumlah_loyang', 1) }}"
                        required
                    >

                    <button type="button" class="btn btn-outline" id="tambah">+</button>
                </div>
            </div>

            <div class="price-info" id="hargaInfo">
                Pilih menu untuk melihat total harga.
            </div>

            {{-- RINCIAN KEBUTUHAN BAHAN --}}

            <h4 class="section-heading" style="margin-bottom:12px;">
                Rincian Kebutuhan Bahan
            </h4>

            <div class="recipe-table">
                <table>
                    <thead>
                        <tr>
                            <th>Bahan Baku</th>
                            <th>Takaran per Loyang</th>
                            <th>Total Kebutuhan</th>
                        </tr>
                    </thead>

                    <tbody id="rincianResep">
                        <tr>
                            <td colspan="3" class="empty">
                                Pilih menu untuk melihat rincian kebutuhan bahan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- STOK TERSEDIA TERPISAH DI BAWAH TABEL --}}

            <div class="stock-list">
                <h4>Stok Tersedia</h4>

                <div id="daftarStok">
                    <p class="empty">
                        Pilih menu untuk melihat stok bahan.
                    </p>
                </div>
            </div>

            <button
                type="submit"
                class="btn btn-primary"
                style="margin-top:20px;"
                onclick="return confirm('Simpan pemakaian dan kurangi stok bahan baku?')"
            >
                Simpan Pemakaian Bahan
            </button>
        </form>
    </div>
@endif

{{-- DAFTAR MENU --}}

<div class="card menu-section">
    <div class="card-heading">
        <div>
            <h3 class="section-heading">Daftar Menu</h3>
            <p class="section-description">
                Informasi harga, komposisi resep, dan ketersediaan menu.
            </p>
        </div>
    </div>

    <form method="GET" action="{{ route('menus.index') }}" class="filters">
        <input
            class="input"
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama menu..."
        >

        <button class="btn btn-primary" type="submit">
            Cari Menu
        </button>
    </form>

    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Menu</th>
                    <th>Harga Besar</th>
                    <th>Harga Sedang</th>
                    <th>Komposisi Bahan</th>
                    <th>Status</th>

                    @if(auth()->user()->role === 'pemilik')
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @forelse($menus as $menu)
                    <tr>
                        <td>
                            <span class="menu-name">{{ $menu->nama }}</span>
                        </td>

                        <td>
                            <span class="menu-price">
                                Rp {{ number_format($menu->harga_besar, 0, ',', '.') }}
                            </span>
                        </td>

                        <td>
                            <span class="menu-price">
                                Rp {{ number_format($menu->harga_sedang, 0, ',', '.') }}
                            </span>
                        </td>

                        <td>
                            @forelse($menu->bahanBakus as $b)
                                <div class="recipe-item">
                                    <strong>{{ $b->nama }}</strong><br>

                                    <span class="recipe-size">
                                        Besar: {{ $b->pivot->jumlah_pakai_besar }} {{ $b->satuan }}
                                        <br>
                                        Sedang: {{ $b->pivot->jumlah_pakai_sedang }} {{ $b->satuan }}
                                    </span>
                                </div>
                            @empty
                                <span style="color:#a3978e;">
                                    Belum ada resep.
                                </span>
                            @endforelse
                        </td>

                        {{-- STATUS DAN ALASAN KETERSEDIAAN MENU --}}

                        <td>
                            @php
                                $bahanHabis = $menu->bahanBakus->filter(function ($bahan) {
                                    return (float) $bahan->stok <= 0;
                                });

                                $belumAdaResep = $menu->bahanBakus->isEmpty();

                                $menuTersedia = !$belumAdaResep && $bahanHabis->isEmpty();
                            @endphp

                            @if($menuTersedia)
                                <span class="pill pill-ok">
                                    Tersedia
                                </span>

                                <span class="availability-ok">
                                    Semua bahan tersedia.
                                </span>
                            @else
                                <span class="pill pill-danger">
                                    Tidak Tersedia
                                </span>

                                <span class="availability-reason">
                                    @if($belumAdaResep)
                                        Resep belum diatur.
                                    @else
                                        Stok habis:
                                        @foreach($bahanHabis as $bahan)
                                            <strong>{{ $bahan->nama }}</strong>@if(!$loop->last), @endif
                                        @endforeach
                                    @endif
                                </span>
                            @endif
                        </td>

                        @if(auth()->user()->role === 'pemilik')
                            <td>
                                <div class="actions">
                                    <a
                                        href="{{ route('menus.edit', $menu) }}"
                                        class="link-action"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('menus.destroy', $menu) }}"
                                        onsubmit="return confirm('Hapus menu ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button class="link-action danger" type="submit">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>

                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'pemilik' ? 6 : 5 }}" class="empty">
                            Belum ada data menu.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager">
        {{ $menus->links() }}
    </div>
</div>

{{-- DATA UNTUK PERHITUNGAN JAVASCRIPT --}}

@php
$menuData = $menus->getCollection()->mapWithKeys(function ($menu) {
    return [
        $menu->id => [
            'harga_besar' => (float) $menu->harga_besar,
            'harga_sedang' => (float) $menu->harga_sedang,
            'bahan' => $menu->bahanBakus->map(function ($bahan) {
                return [
                    'nama' => $bahan->nama,
                    'satuan' => $bahan->satuan,
                    'besar' => (float) $bahan->pivot->jumlah_pakai_besar,
                    'sedang' => (float) $bahan->pivot->jumlah_pakai_sedang,
                    'stok' => (float) $bahan->stok,
                ];
            })->values()->toArray(),
        ],
    ];
})->toArray();
@endphp

{{-- JAVASCRIPT KHUSUS STAF --}}

@if(auth()->user()->role === 'staf')
<script>
const menuData = {{ Illuminate\Support\Js::from($menuData) }};

const menuSelect = document.getElementById('menu_id');
const ukuranSelect = document.getElementById('ukuran');
const jumlahInput = document.getElementById('jumlah_loyang');
const rincian = document.getElementById('rincianResep');
const daftarStok = document.getElementById('daftarStok');
const hargaInfo = document.getElementById('hargaInfo');

function formatAngka(nilai) {
    return Number(nilai).toLocaleString('id-ID', {
        maximumFractionDigits: 2
    });
}

function hitungPemakaian() {
    const menu = menuData[menuSelect.value];
    const ukuran = ukuranSelect.value;

    const jumlah = Math.min(
        100,
        Math.max(1, Number(jumlahInput.value) || 1)
    );

    if (!menu) {
        rincian.innerHTML = `
            <tr>
                <td colspan="3" class="empty">
                    Pilih menu terlebih dahulu.
                </td>
            </tr>
        `;

        daftarStok.innerHTML = `
            <p class="empty">
                Pilih menu untuk melihat stok bahan.
            </p>
        `;

        hargaInfo.textContent = 'Pilih menu untuk melihat total harga.';
        return;
    }

    const harga = ukuran === 'besar'
        ? menu.harga_besar
        : menu.harga_sedang;

    hargaInfo.textContent =
        'Total Harga: Rp ' + formatAngka(harga * jumlah);

    const daftarBahan = menu.bahan;

    if (daftarBahan.length === 0) {
        rincian.innerHTML = `
            <tr>
                <td colspan="3" class="empty">
                    Resep belum diatur oleh admin.
                </td>
            </tr>
        `;

        daftarStok.innerHTML = `
            <p class="empty">
                Belum ada data stok bahan.
            </p>
        `;

        return;
    }

    // Menampilkan rincian kebutuhan bahan

    rincian.innerHTML = daftarBahan.map(function (bahan) {
        const takaran = ukuran === 'besar'
            ? bahan.besar
            : bahan.sedang;

        const totalKebutuhan = takaran * jumlah;

        return `
            <tr>
                <td>${bahan.nama}</td>

                <td>
                    ${formatAngka(takaran)} ${bahan.satuan}
                </td>

                <td>
                    <strong>
                        ${formatAngka(totalKebutuhan)} ${bahan.satuan}
                    </strong>
                </td>
            </tr>
        `;
    }).join('');

    // Menampilkan stok bahan di bagian terpisah

    daftarStok.innerHTML = daftarBahan.map(function (bahan) {
        const takaran = ukuran === 'besar'
            ? bahan.besar
            : bahan.sedang;

        const totalKebutuhan = takaran * jumlah;
        const stok = bahan.stok;

        let status;

        if (stok <= 0) {
            status = `
                <span class="stock-status stock-insufficient">
                    Stok Habis
                </span>
            `;
        } else if (stok >= totalKebutuhan) {
            status = `
                <span class="stock-status stock-sufficient">
                    Stok Cukup
                </span>
            `;
        } else {
            status = `
                <span class="stock-status stock-warning">
                    Stok Tidak Cukup
                </span>
            `;
        }

        return `
            <div class="stock-list-item">
                <div>
                    <strong>${bahan.nama}</strong>
                    <br>
                    ${status}
                </div>

                <div class="stock-amount">
                    <strong>
                        ${formatAngka(stok)} ${bahan.satuan}
                    </strong>
                </div>
            </div>
        `;
    }).join('');
}

// Tombol mengurangi jumlah loyang

document.getElementById('kurang').addEventListener('click', function () {
    jumlahInput.value = Math.max(
        1,
        (Number(jumlahInput.value) || 1) - 1
    );

    hitungPemakaian();
});

// Tombol menambah jumlah loyang

document.getElementById('tambah').addEventListener('click', function () {
    jumlahInput.value = Math.min(
        100,
        (Number(jumlahInput.value) || 1) + 1
    );

    hitungPemakaian();
});

// Perhitungan otomatis ketika pilihan berubah

menuSelect.addEventListener('change', hitungPemakaian);
ukuranSelect.addEventListener('change', hitungPemakaian);
jumlahInput.addEventListener('input', hitungPemakaian);

// Menjalankan perhitungan pertama kali

hitungPemakaian();
</script>
@endif

@endsection
