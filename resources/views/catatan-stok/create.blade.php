
@extends('bahan-baku._layout')

@section('title', 'Tambah Catatan Stok')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Catatan Stok</h1>
        <p class="page-subtitle">
            Catat penambahan atau pengurangan stok bahan baku.
        </p>
    </div>
</div>

<div class="card" style="max-width: 700px; padding: 24px;">

    <form action="{{ route('catatan-stok.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="bahan_baku_id">Nama Bahan Baku</label>

            <select
                name="bahan_baku_id"
                id="bahan_baku_id"
                class="select"
                required
            >
                <option value="">-- Pilih Bahan Baku --</option>

                @foreach ($bahanBakus as $bahan)
                    <option
                        value="{{ $bahan->id }}"
                        @selected(old('bahan_baku_id') == $bahan->id)
                    >
                        {{ $bahan->nama }}
                        (Stok saat ini: {{ $bahan->stok }} {{ $bahan->satuan }})
                    </option>
                @endforeach
            </select>

            @error('bahan_baku_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="jenis">Jenis Perubahan Stok</label>

            <select name="jenis" id="jenis" class="select" required>
                <option value="">-- Pilih Jenis --</option>

                <option value="masuk" @selected(old('jenis') === 'masuk')>
                    Stok Masuk
                </option>

                <option value="keluar" @selected(old('jenis') === 'keluar')>
                    Stok Keluar
                </option>
            </select>

            @error('jenis')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="jumlah">Jumlah Stok</label>

            <input
                type="number"
                name="jumlah"
                id="jumlah"
                class="input"
                value="{{ old('jumlah') }}"
                min="0.01"
                step="0.01"
                placeholder="Masukkan jumlah stok"
                required
            >

            @error('jumlah')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label for="keterangan">Keterangan</label>

            <textarea
                name="keterangan"
                id="keterangan"
                class="input"
                rows="4"
                maxlength="1000"
                placeholder="Contoh: Pembelian bahan baku dari supplier"
            >{{ old('keterangan') }}</textarea>

            @error('keterangan')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" class="btn btn-primary">
                Simpan Catatan
            </button>

            <a href="{{ route('catatan-stok.index') }}" class="btn btn-outline">
                Batal
            </a>
        </div>

    </form>
</div>

@endsection
