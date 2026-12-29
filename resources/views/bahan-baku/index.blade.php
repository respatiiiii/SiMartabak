
@extends('bahan-baku._layout')

@section('title', 'Bahan Baku')

@section('content')
@php $isOwner = auth()->user()->role === 'pemilik'; @endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Bahan Baku</h1>
        <p class="page-subtitle">Kelola bahan baku dan pantau stok</p>
    </div>
    @if ($isOwner)
        <a href="{{ route('bahan-baku.create') }}" class="btn btn-primary">+ Tambah bahan</a>
    @endif
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if ($lowStockCount > 0)
    <div class="alert alert-danger">{{ $lowStockCount }} bahan berada di bawah batas stok minimum.</div>
@endif

<form method="GET" action="{{ route('bahan-baku.index') }}" class="filters">
    <input type="text" name="search" class="input" value="{{ request('search') }}" placeholder="Cari nama bahan">

    <select name="status" class="select" onchange="this.form.submit()">
        <option value="">Semua status</option>
        <option value="habis" @selected(request('status') === 'habis')>Habis</option>
        <option value="menipis" @selected(request('status') === 'menipis')>Menipis</option>
        <option value="aman" @selected(request('status') === 'aman')>Aman</option>
    </select>

    <select name="sort" class="select" onchange="this.form.submit()">
        <option value="nama" @selected(request('sort', 'nama') === 'nama')>Urutkan: Nama</option>
        <option value="stok" @selected(request('sort') === 'stok')>Urutkan: Stok</option>
        <option value="stok_minimum" @selected(request('sort') === 'stok_minimum')>Urutkan: Stok minimum</option>
    </select>
</form>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nama bahan</th>
                <th>Satuan</th>
                <th>Stok</th>
                <th>Stok minimum</th>
                <th>Status</th>
                @if ($isOwner)
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($bahanBakus as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->satuan }}</td>
                    <td>{{ $item->stok_formatted }}</td>
                    <td>{{ $item->stok_minimum_formatted }}</td>
                    <td>
                        @if ((float) $item->stok <= 0)
                            <span class="pill pill-danger">Habis</span>
                        @elseif ($item->is_low_stock)
                            <span class="pill pill-danger">Menipis</span>
                        @else
                            <span class="pill pill-ok">Aman</span>
                        @endif
                    </td>

                    @if ($isOwner)
                        <td>
                            <div class="actions">
                                <a href="{{ route('bahan-baku.edit', $item) }}" class="link-action">Ubah</a>

                                <form action="{{ route('bahan-baku.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus bahan {{ e($item->nama) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-action danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $isOwner ? 6 : 5 }}" class="empty">
                        Belum ada data bahan baku.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $bahanBakus->links('bahan-baku._pagination') }}
@endsection
