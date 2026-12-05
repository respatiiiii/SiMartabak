{{-- resources/views/bahan-baku/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Tambah Bahan Baku')

@section('content')
<h2>Tambah Bahan Baku</h2>
<form method="POST" action="{{ route('bahan-baku.store') }}">
    @csrf
    <p><label>Nama Bahan</label><br><input type="text" name="nama" value="{{ old('nama') }}" required></p>
    <p><label>Satuan (gram, ml, butir, pcs)</label><br><input type="text" name="satuan" value="{{ old('satuan') }}" required></p>
    <p><label>Stok Awal</label><br><input type="number" step="0.01" name="stok" value="{{ old('stok', 0) }}" required></p>
    <p><label>Stok Minimum</label><br><input type="number" step="0.01" name="stok_minimum" value="{{ old('stok_minimum', 0) }}" required></p>
    <button type="submit">Simpan</button>
</form>
@endsection