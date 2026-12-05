@extends('layouts.app')
@section('title', 'Daftar Menu Martabak')

@section('content')
<h2>Daftar Menu Martabak</h2>

@if(auth()->user()->role === 'pemilik')
    <p><a href="{{ route('menus.create') }}">+ Tambah Menu Martabak</a></p>
@endif

<form method="GET" action="{{ route('menus.index') }}">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari menu...">
    <button type="submit">Cari</button>
</form>

<table>
    <thead>
        <tr>
            <th>Nama Menu</th>
            <th>Harga</th>
            <th>Komposisi Bahan Baku</th>
            <th>Ketersediaan</th>
            @if(auth()->user()->role === 'pemilik')
                <th>Aksi</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @foreach($menus as $menu)
            <tr>
                <td>{{ $menu->nama }}</td>
                <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                <td>
                    @forelse($menu->bahanBakus as $b)
                        <div>{{ $b->nama }} ({{ $b->pivot->jumlah_pakai }} {{ $b->satuan }})</div>
                    @empty
                        -
                    @endforelse
                </td>
                <td>{{ $menu->is_available ? 'Tersedia' : 'Habis' }}</td>
                @if(auth()->user()->role === 'pemilik')
                    <td>
                        <a href="{{ route('menus.edit', $menu) }}">Edit</a>
                        <form action="{{ route('menus.destroy', $menu) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus menu ini?')">Hapus</button>
                        </form>
                    </td>
                @endif
            </tr>
        @endforeach
    </tbody>
</table>
{{ $menus->links() }}
@endsection