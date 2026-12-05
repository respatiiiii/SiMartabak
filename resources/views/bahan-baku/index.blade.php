@extends('layouts.app')
@section('title', 'Stok Bahan Baku')

@section('content')
<h2>Daftar Bahan Baku</h2>

@if($lowStockItems->count() > 0)
    <div class="alert-error">
        <strong>Peringatan Stok Minimum:</strong>
        {{ $lowStockItems->pluck('nama')->join(', ') }} berada di bawah batas minimum.
    </div>
@endif

@if(auth()->user()->role === 'pemilik')
    <p><a href="{{ route('bahan-baku.create') }}">+ Tambah Bahan Baku</a></p>
@endif

<form method="GET" action="{{ route('bahan-baku.index') }}">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama bahan...">
    <select name="sort">
        <option value="nama" {{ request('sort') === 'nama' ? 'selected' : '' }}>Urut: Nama</option>
        <option value="stok" {{ request('sort') === 'stok' ? 'selected' : '' }}>Urut: Stok</option>
        <option value="stok_minimum" {{ request('sort') === 'stok_minimum' ? 'selected' : '' }}>Urut: Batas Min</option>
    </select>
    <select name="dir">
        <option value="asc" {{ request('dir') === 'asc' ? 'selected' : '' }}>ASC</option>
        <option value="desc" {{ request('dir') === 'desc' ? 'selected' : '' }}>DESC</option>
    </select>
    <label><input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }}> Hanya Stok Menipis</label>
    <button type="submit">Terapkan</button>
</form>

<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>Satuan</th>
            <th>Stok</th>
            <th>Batas Minimum</th>
            <th>Status</th>
            @if(auth()->user()->role === 'pemilik')
                <th>Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($bahanBakus as $item)
            <tr>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->satuan }}</td>
                <td>{{ $item->stok }}</td>
                <td>{{ $item->stok_minimum }}</td>
                <td>{{ $item->is_low_stock ? 'Menipis' : 'Aman' }}</td>
                @if(auth()->user()->role === 'pemilik')
                    <td>
                        <a href="{{ route('bahan-baku.edit', $item) }}">Edit</a>
                        <form action="{{ route('bahan-baku.destroy', $item) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus bahan baku ini?')">Hapus</button>
                        </form>
                    </td>
                @endif
            </tr>
        @endforeach
    </tbody>
</table>
{{ $bahanBakus->links() }}
@endsection