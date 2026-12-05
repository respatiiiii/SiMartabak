{{-- resources/views/bahan-baku/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Bahan Baku')

@section('content')
<h2>Edit Bahan Baku</h2>
<form method="POST" action="{{ route('bahan-baku.update', $bahanBaku) }}">
    @csrf
    @method('PUT')
    <p><label>Nama Bahan</label><br><input type="text" name="nama" value="{{ old('nama', $bahanBaku->nama) }}" required></p>
    <p><label>Satuan</label><br><input type="text" name="satuan" value="{{ old('satuan', $bahanBaku->satuan) }}" required></p>
    <p><label>Stok</label><br><input type="number" step="0.01" name="stok" value="{{ old('stok', $bahanBaku->stok) }}" required></p>
    <p><label>Stok Minimum</label><br><input type="number" step="0.01" name="stok_minimum" value="{{ old('stok_minimum', $bahanBaku->stok_minimum) }}" required></p>
    <button type="submit">Perbarui</button>
</form>
@endsection