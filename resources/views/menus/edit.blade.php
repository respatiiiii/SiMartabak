
@extends('bahan-baku._layout')

@section('title', 'Edit Menu Martabak')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Menu Martabak</h1>
        <p class="page-subtitle">
            Perbarui informasi menu, harga, dan komposisi bahan baku.
        </p>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali data yang kamu masukkan:</strong>
        <ul style="margin: 8px 0 0 20px;">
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
            <label for="nama">Nama Menu</label>
            <input
                type="text"
                id="nama"
                name="nama"
                class="input"
                value="{{ old('nama', $menu->nama) }}"
                required
            >
            @error('nama')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="harga">Harga (Rp)</label>
            <input
                type="number"
                id="harga"
                name="harga"
                class="input"
                min="1"
                value="{{ old('harga', $menu->harga) }}"
                required
            >
            @error('harga')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label style="display:flex; align-items:center; gap:9px;">
                <input
                    type="checkbox"
                    name="is_available"
                    value="1"
                    {{ old('is_available', $menu->is_available) ? 'checked' : '' }}
                >
                Menu Tersedia
            </label>
        </div>

        <div style="margin-top:24px; margin-bottom:14px;">
            <h3 style="font-size:16px; color:#24160d;">
                Komposisi Bahan Baku
            </h3>
            <p class="page-subtitle">
                Ubah bahan baku dan jumlah pemakaian sesuai kebutuhan.
            </p>
        </div>

        @php
            $existing = $menu->bahanBakus->values();
        @endphp

        @for($i = 0; $i < 4; $i++)
            @php
                $cur = $existing->get($i);
            @endphp

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-bottom:14px;">
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">
                        Bahan Baku {{ $i + 1 }}
                    </label>

                    <select
                        name="komposisi[{{ $i }}][bahan_baku_id]"
                        class="select"
                    >
                        <option value="">-- Pilih Bahan Baku --</option>

                        @foreach($bahanBakus as $b)
                            <option
                                value="{{ $b->id }}"
                                {{ old("komposisi.$i.bahan_baku_id", $cur?->id) == $b->id ? 'selected' : '' }}
                            >
                                {{ $b->nama }} ({{ $b->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">
                        Jumlah Pemakaian
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        min="0.01"
                        name="komposisi[{{ $i }}][jumlah_pakai]"
                        class="input"
                        value="{{ old("komposisi.$i.jumlah_pakai", $cur?->pivot->jumlah_pakai) }}"
                        placeholder="Masukkan jumlah"
                    >
                </div>
            </div>
        @endfor

        <div style="display:flex; gap:10px; margin-top:24px; flex-wrap:wrap;">
            <button type="submit" class="btn btn-primary">
                Perbarui Menu
            </button>

            <a href="{{ route('menus.index') }}" class="btn btn-outline">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection
