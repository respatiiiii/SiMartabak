@extends('bahan-baku._layout')

@section('title', 'Edit Catatan Stok')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Catatan Stok</h1>
        <p class="page-subtitle">
            {{ $catatanStok->bahanBaku->nama }}, dicatat {{ $catatanStok->created_at->format('d/m/Y H:i') }}.
            Stok bahan akan disesuaikan otomatis.
        </p>
    </div>
</div>

<div class="card" style="max-width: 700px; padding: 24px;">
    <form action="{{ route('catatan-stok.update', $catatanStok) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="jenis">Jenis Perubahan Stok</label>
            <select name="jenis" id="jenis" class="select" required>
                <option value="masuk" @selected(old('jenis', $catatanStok->jenis) === 'masuk')>Stok Masuk</option>
                <option value="keluar" @selected(old('jenis', $catatanStok->jenis) === 'keluar')>Stok Keluar</option>
            </select>
            @error('jenis')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="jumlah">Jumlah Stok ({{ $catatanStok->bahanBaku->satuan }})</label>
            <input type="number" name="jumlah" id="jumlah" class="input"
                   value="{{ old('jumlah', $catatanStok->jumlah) }}" min="0.01" step="0.01" required>
            @error('jumlah')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="keterangan">Keterangan</label>
            <textarea name="keterangan" id="keterangan" class="input" rows="4"
                      maxlength="1000">{{ old('keterangan', $catatanStok->keterangan) }}</textarea>
            @error('keterangan')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('catatan-stok.index') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>

@endsection