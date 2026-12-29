
@extends('bahan-baku._layout')

@section('title', 'Edit Menu Martabak')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Menu Martabak 78</h1>
        <p class="page-subtitle">
            Perbarui nama menu, harga, dan resep bahan baku.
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

    <form method="POST" action="{{ route('menus.update', $menu) }}">
        @csrf
        @method('PUT')

        <div class="field">
            <label>Nama Menu</label>
            <input
                class="input"
                type="text"
                name="nama"
                value="{{ old('nama', $menu->nama) }}"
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
                    value="{{ old('harga_besar', $menu->harga_besar) }}"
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
                    value="{{ old('harga_sedang', $menu->harga_sedang) }}"
                    required
                >
            </div>

        </div>

        <div class="field">
            <label>
                <input
                    type="checkbox"
                    name="is_available"
                    value="1"
                    {{ old('is_available', $menu->is_available) ? 'checked' : '' }}
                >
                Menu tersedia
            </label>
        </div>

        <h3 style="margin-top:25px;">Komposisi Bahan Baku</h3>

        <p class="page-subtitle">
            Atur takaran bahan untuk satu loyang besar dan sedang.
        </p>

        @php
            $existing = $menu->bahanBakus->values();

            // Jika validasi gagal, gunakan input sebelumnya.
            if (old('komposisi') !== null) {
                $rows = old('komposisi');
            } else {
                $rows = $existing->map(function ($bahan) {
                    return [
                        'bahan_baku_id' => $bahan->id,
                        'jumlah_pakai_besar' => $bahan->pivot->jumlah_pakai_besar,
                        'jumlah_pakai_sedang' => $bahan->pivot->jumlah_pakai_sedang,
                    ];
                })->toArray();
            }

            // Minimal tampilkan satu baris jika resep masih kosong.
            if (count($rows) === 0) {
                $rows = [[
                    'bahan_baku_id' => '',
                    'jumlah_pakai_besar' => '',
                    'jumlah_pakai_sedang' => '',
                ]];
            }

            $nextIndex = count($rows);
        @endphp

        <div id="daftar-bahan">

            @foreach($rows as $i => $row)

                <div class="baris-bahan" style="display:grid;grid-template-columns:1.2fr 1fr 1fr auto;gap:12px;margin-bottom:15px;align-items:end;">

                    <div>
                        <label>Bahan Baku {{ $loop->iteration }}</label>

                        <select
                            class="select"
                            name="komposisi[{{ $i }}][bahan_baku_id]"
                        >
                            <option value="">Pilih Bahan</option>

                            @foreach($bahanBakus as $b)
                                <option
                                    value="{{ $b->id }}"
                                    {{ ($row['bahan_baku_id'] ?? '') == $b->id ? 'selected' : '' }}
                                >
                                    {{ $b->nama }} ({{ $b->satuan }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label>Takaran Besar</label>
                        <input
                            class="input"
                            type="number"
                            step="0.01"
                            min="0"
                            name="komposisi[{{ $i }}][jumlah_pakai_besar]"
                            value="{{ $row['jumlah_pakai_besar'] ?? '' }}"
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
                            value="{{ $row['jumlah_pakai_sedang'] ?? '' }}"
                        >
                    </div>

                    <button
                        type="button"
                        class="btn btn-outline"
                        onclick="hapusBahan(this)"
                        title="Hapus bahan"
                    >
                        Hapus
                    </button>

                </div>

            @endforeach

        </div>

        <button
            type="button"
            class="btn btn-outline"
            onclick="tambahBahan()"
            style="margin-bottom:20px;"
        >
            + Tambah Bahan Baku
        </button>

        <div class="field">
            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('menus.index') }}" class="btn btn-outline">
                Batal
            </a>
        </div>

    </form>

</div>

<script>
    let nomorBahan = {{ $nextIndex }};

    function tambahBahan() {
        const daftar = document.getElementById('daftar-bahan');
        const index = nomorBahan++;

        const baris = document.createElement('div');

        baris.className = 'baris-bahan';

        baris.style.cssText =
            'display:grid;grid-template-columns:1.2fr 1fr 1fr auto;gap:12px;margin-bottom:15px;align-items:end;';

        baris.innerHTML = `
            <div>
                <label>Bahan Baku</label>

                <select
                    class="select"
                    name="komposisi[${index}][bahan_baku_id]"
                >
                    <option value="">Pilih Bahan</option>

                    @foreach($bahanBakus as $b)
                        <option value="{{ $b->id }}">
                            {{ $b->nama }} ({{ $b->satuan }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Takaran Besar</label>
                <input
                    class="input"
                    type="number"
                    step="0.01"
                    min="0"
                    name="komposisi[${index}][jumlah_pakai_besar]"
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
                >
            </div>

            <button
                type="button"
                class="btn btn-outline"
                onclick="hapusBahan(this)"
            >
                Hapus
            </button>
        `;

        daftar.appendChild(baris);
        perbaruiNomor();
    }

    function hapusBahan(button) {
        const daftar = document.getElementById('daftar-bahan');

        if (daftar.children.length <= 1) {
            alert('Minimal harus ada satu baris bahan baku.');
            return;
        }

        button.closest('.baris-bahan').remove();
        perbaruiNomor();
    }

    function perbaruiNomor() {
        const semuaBaris = document.querySelectorAll('.baris-bahan');

        semuaBaris.forEach((baris, index) => {
            const label = baris.querySelector('label');

            if (label) {
                label.textContent = 'Bahan Baku ' + (index + 1);
            }
        });
    }
</script>

@endsection
