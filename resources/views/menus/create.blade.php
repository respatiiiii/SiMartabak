
@extends('bahan-baku._layout')

@section('title', 'Tambah Menu Martabak')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Menu Martabak 78</h1>
        <p class="page-subtitle">
            Atur harga dan resep bahan baku untuk setiap ukuran loyang.
        </p>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <form method="POST" action="{{ route('menus.store') }}">
        @csrf

        <div class="field">
            <label>Nama Menu</label>
            <input
                class="input"
                type="text"
                name="nama"
                value="{{ old('nama') }}"
                placeholder="Contoh: Martabak Cokelat Keju"
                required
            >
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
            <div class="field">
                <label>Harga Loyang Besar (Rp)</label>
                <input
                    class="input"
                    type="number"
                    name="harga_besar"
                    min="0"
                    value="{{ old('harga_besar') }}"
                    required
                >
            </div>

            <div class="field">
                <label>Harga Loyang Sedang (Rp)</label>
                <input
                    class="input"
                    type="number"
                    name="harga_sedang"
                    min="0"
                    value="{{ old('harga_sedang') }}"
                    required
                >
            </div>
        </div>

        <h3 style="margin-top:25px;">Komposisi Bahan Baku</h3>

        <p class="page-subtitle">
            Masukkan takaran bahan untuk satu loyang besar dan satu loyang sedang.
        </p>

        <div id="daftar-bahan-baku">
            @php
                $komposisiLama = old('komposisi', [
                    [
                        'bahan_baku_id' => '',
                        'jumlah_pakai_besar' => '',
                        'jumlah_pakai_sedang' => ''
                    ]
                ]);
            @endphp

            @foreach($komposisiLama as $i => $komposisi)
                <div class="bahan-item" style="border:1px solid #e5e7eb;padding:15px;border-radius:10px;margin-bottom:15px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                        <strong class="nomor-bahan">Bahan Baku {{ $i + 1 }}</strong>

                        <button
                            type="button"
                            class="btn btn-outline tombol-hapus"
                            onclick="hapusBahan(this)"
                            style="{{ count($komposisiLama) === 1 ? 'display:none;' : '' }}"
                        >
                            Hapus
                        </button>
                    </div>

                    <div style="margin-bottom:12px;">
                        <label>Pilih Bahan Baku</label>

                        <select
                            class="select"
                            name="komposisi[{{ $i }}][bahan_baku_id]"
                            required
                        >
                            <option value="">Pilih Bahan</option>

                            @foreach($bahanBakus as $b)
                                <option
                                    value="{{ $b->id }}"
                                    {{ ($komposisi['bahan_baku_id'] ?? '') == $b->id ? 'selected' : '' }}
                                >
                                    {{ $b->nama }} ({{ $b->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div>
                            <label>Takaran Besar</label>
                            <input
                                class="input"
                                type="number"
                                step="0.01"
                                min="0"
                                name="komposisi[{{ $i }}][jumlah_pakai_besar]"
                                value="{{ $komposisi['jumlah_pakai_besar'] ?? '' }}"
                                placeholder="Jumlah"
                                required
                            >
                        </div>

                        <div>
                            <label>Takaran Sedang</label>
                            <input
                                class="input"
                                type="number"
                                step="0.01"
                                min="0"
                                name="komposisi[{{ $i }}][jumlah_pakai_sedang]"
                                value="{{ $komposisi['jumlah_pakai_sedang'] ?? '' }}"
                                placeholder="Jumlah"
                                required
                            >
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <button
            type="button"
            class="btn btn-outline"
            onclick="tambahBahan()"
            style="margin-top:5px;"
        >
            + Tambah Bahan Baku
        </button>

        <div style="display:flex;gap:10px;margin-top:25px;flex-wrap:wrap;">
            <button type="submit" class="btn btn-primary">
                Simpan Menu
            </button>

            <a href="{{ route('menus.index') }}" class="btn btn-outline">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    let nomorBahan = {{ count($komposisiLama) }};

    function tambahBahan() {
        const daftar = document.getElementById('daftar-bahan-baku');
        const index = nomorBahan++;

        const bahan = document.createElement('div');
        bahan.className = 'bahan-item';
        bahan.style.cssText = 'border:1px solid #e5e7eb;padding:15px;border-radius:10px;margin-bottom:15px;';

        bahan.innerHTML = `
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                <strong class="nomor-bahan">Bahan Baku</strong>

                <button
                    type="button"
                    class="btn btn-outline tombol-hapus"
                    onclick="hapusBahan(this)"
                >
                    Hapus
                </button>
            </div>

            <div style="margin-bottom:12px;">
                <label>Pilih Bahan Baku</label>

                <select
                    class="select"
                    name="komposisi[${index}][bahan_baku_id]"
                    required
                >
                    <option value="">Pilih Bahan</option>

                    @foreach($bahanBakus as $b)
                        <option value="{{ $b->id }}">
                            {{ $b->nama }} ({{ $b->satuan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div>
                    <label>Takaran Besar</label>
                    <input
                        class="input"
                        type="number"
                        step="0.01"
                        min="0"
                        name="komposisi[${index}][jumlah_pakai_besar]"
                        placeholder="Jumlah"
                        required
                    >
                </div>

                <div>
                    <label>Takaran Sedang</label>
                    <input
                        class="input"
                        type="number"
                        step="0.01"
                        min="0"
                        name="komposisi[${index}][jumlah_pakai_sedang]"
                        placeholder="Jumlah"
                        required
                    >
                </div>
            </div>
        `;

        daftar.appendChild(bahan);
        perbaruiNomor();
    }

    function hapusBahan(tombol) {
        const daftar = document.getElementById('daftar-bahan-baku');

        if (daftar.children.length <= 1) {
            return;
        }

        tombol.closest('.bahan-item').remove();
        perbaruiNomor();
    }

    function perbaruiNomor() {
        const daftar = document.querySelectorAll('.bahan-item');

        daftar.forEach((item, index) => {
            item.querySelector('.nomor-bahan').textContent = 'Bahan Baku ' + (index + 1);
            item.querySelector('.tombol-hapus').style.display =
                daftar.length === 1 ? 'none' : 'inline-block';
        });
    }
</script>

@endsection
