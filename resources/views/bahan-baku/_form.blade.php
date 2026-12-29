@php
    $b = $bahanBaku ?? null;
    $stokMinimumTetap = 5;
@endphp

<div class="field">
    <label for="nama">Nama bahan</label>
    <input id="nama" name="nama" type="text" class="input @error('nama') is-invalid @enderror"
           value="{{ old('nama', $b?->nama) }}" placeholder="Mis. Tepung terigu" required autofocus>
    @error('nama') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="jenis">Jenis bahan</label>
    <select id="jenis" name="jenis" class="select" style="width:100%;" required>
        <option value="">Pilih jenis</option>
        <option value="utama" @selected(old('jenis', $b?->jenis) === 'utama')>Utama</option>
        <option value="pendukung" @selected(old('jenis', $b?->jenis) === 'pendukung')>Pendukung (topping)</option>
    </select>
</div>

<div class="field">
    <label for="satuan">Satuan</label>
    <input id="satuan" name="satuan" type="text" list="satuan-list"
           class="input @error('satuan') is-invalid @enderror"
           value="{{ old('satuan', $b?->satuan) }}" placeholder="kg, tray, liter, ..." required>
    <datalist id="satuan-list">
        <option value="kg">
        <option value="gram">
        <option value="liter">
        <option value="ml">
        <option value="tray">
        <option value="pcs">
        <option value="pak">
    </datalist>
    @error('satuan') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="stok">Stok</label>
    <input id="stok" name="stok" type="number" step="0.01" min="0"
           class="input @error('stok') is-invalid @enderror"
           value="{{ old('stok', $b?->stok) }}" placeholder="0" required>
    @error('stok') <div class="error-text">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="stok_minimum">Stok minimum (tetap)</label>
    <input id="stok_minimum" type="number" step="0.01" min="0"
           class="input"
           value="{{ $stokMinimumTetap }}" readonly aria-readonly="true"
           style="background:#f3ece2; color:#6b5b4b; cursor:not-allowed;">
    <input type="hidden" name="stok_minimum" value="{{ $stokMinimumTetap }}">
</div>

<div class="field">
    <label for="tanggal_kadaluarsa">Tanggal Kedaluwarsa</label>
    <input id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" type="date"
           class="input @error('tanggal_kadaluarsa') is-invalid @enderror"
           value="{{ old('tanggal_kadaluarsa', $b?->tanggal_kadaluarsa?->format('Y-m-d')) }}">
    @error('tanggal_kadaluarsa')
        <div class="error-text">{{ $message }}</div>
    @enderror
</div>

<div style="display:flex; gap:12px; margin-top:24px;">
    <button type="submit" class="btn btn-primary" style="flex:1;">Simpan</button>
    <a href="{{ route('bahan-baku.index') }}" class="btn btn-outline" style="flex:1;">Batal</a>
</div>