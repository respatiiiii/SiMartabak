{{-- resources/views/menus/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Tambah Menu Martabak')

@section('content')
<h2>Tambah Menu Martabak & Komposisi</h2>
<form method="POST" action="{{ route('menus.store') }}">
    @csrf
    <p><label>Nama Menu</label><br><input type="text" name="nama" value="{{ old('nama') }}" required></p>
    <p><label>Harga (Rp)</label><br><input type="number" step="100" name="harga" value="{{ old('harga') }}" required></p>

    <h4>Komposisi Bahan Baku (isi baris yang dipakai)</h4>
    @for($i = 0; $i < 4; $i++)
        <div style="margin-bottom: 8px;">
            <select name="komposisi[{{ $i }}][bahan_baku_id]">
                <option value="">-- Pilih Bahan Baku --</option>
                @foreach($bahanBakus as $b)
                    <option value="{{ $b->id }}">{{ $b->nama }} ({{ $b->satuan }})</option>
                @endforeach
            </select>
            <input type="number" step="0.01" name="komposisi[{{ $i }}][jumlah_pakai]" placeholder="Jumlah pakai">
        </div>
    @endfor

    <button type="submit">Simpan Menu</button>
</form>
@endsection