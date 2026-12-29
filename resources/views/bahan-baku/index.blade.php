@extends('bahan-baku._layout')

@section('title', 'Bahan Baku')

@section('content')
@php
    $isOwner = auth()->user()->role === 'pemilik';
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Bahan Baku</h1>
        <p class="page-subtitle">Kelola bahan baku dan pantau stok serta tanggal kedaluwarsa.</p>
    </div>

    @if ($isOwner)
        <a href="{{ route('bahan-baku.create') }}" class="btn btn-primary">
            + Tambah bahan
        </a>
    @endif
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if ($lowStockCount > 0)
    <div class="alert alert-danger">
        {{ $lowStockCount }} bahan berada di bawah batas stok minimum.
    </div>
@endif

<div class="filters">
    @foreach (['' => 'Semua bahan', 'utama' => 'Bahan Utama', 'pendukung' => 'Bahan Pendukung'] as $nilai => $label)
        <a href="{{ route('bahan-baku.index', array_merge(request()->except('jenis', 'page'), $nilai ? ['jenis' => $nilai] : [])) }}"
           class="btn {{ request('jenis', '') === $nilai ? 'btn-primary' : 'btn-outline' }}">{{ $label }}</a>
    @endforeach
</div>

<form method="GET" action="{{ route('bahan-baku.index') }}" class="filters">
    <input type="hidden" name="jenis" value="{{ request('jenis') }}">

    <input
        type="text"
        name="search"
        class="input"
        value="{{ request('search') }}"
        placeholder="Cari nama atau kode barang"
    >

    <select name="status" class="select" onchange="this.form.submit()">
        <option value="">Semua status</option>
        <option value="habis" @selected(request('status') === 'habis')>Habis</option>
        <option value="aman" @selected(request('status') === 'aman')>Aman</option>
        <option value="menipis" @selected(request('status') === 'menipis')>Menipis</option>
        <option value="mendekati_exp" @selected(request('status') === 'mendekati_exp')>Mendekati Exp</option>
        <option value="expired" @selected(request('status') === 'expired')>Expired</option>
    </select>

    <select name="sort" class="select" onchange="this.form.submit()">
        <option value="kode_barang" @selected(request('sort') === 'kode_barang')>
            Urutkan: Kode Barang
        </option>
        <option value="nama" @selected(request('sort', 'nama') === 'nama')>Urutkan: Nama</option>
        <option value="stok" @selected(request('sort') === 'stok')>Urutkan: Stok</option>
        <option value="stok_minimum" @selected(request('sort') === 'stok_minimum')>Urutkan: Stok minimum</option>
        <option value="tanggal_kadaluarsa" @selected(request('sort') === 'tanggal_kadaluarsa')>Urutkan: Kedaluwarsa</option>
    </select>

    <button type="submit" class="btn">Cari</button>
</form>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Kode Barang</th>
                <th>Nama Bahan</th>
                <th>Jenis</th>
                <th>Satuan</th>
                <th>Stok</th>
                <th>Stok Minimum</th>
                <th>Tanggal Exp</th>
                <th>Status</th>
                @if ($isOwner)
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($bahanBakus as $item)
                @php
                    $today = now()->startOfDay();
                    $limitDate = now()->addDays(30)->endOfDay();

                    if ($item->tanggal_kadaluarsa && $item->tanggal_kadaluarsa->lt($today)) {
                        $status = 'expired';
                    } elseif (
                        $item->tanggal_kadaluarsa &&
                        $item->tanggal_kadaluarsa->lte($limitDate)
                    ) {
                        $status = 'mendekati_exp';
                    } elseif ($item->is_low_stock) {
                        $status = 'menipis';
                    } else {
                        $status = 'aman';
                    }
                @endphp

                <tr>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ ucfirst($item->jenis) }}</td>
                    <td>{{ $item->satuan }}</td>
                    <td>{{ $item->stok_formatted }}</td>
                    <td>{{ $item->stok_minimum_formatted }}</td>
                    <td>
                        {{ $item->tanggal_kadaluarsa
                            ? $item->tanggal_kadaluarsa->format('d-m-Y')
                            : '-' }}
                    </td>
                    <td>
                        @if ($status === 'expired')
                            <span class="pill pill-danger">Expired</span>
                        @elseif ($status === 'mendekati_exp')
                            <span class="pill pill-danger">Mendekati Exp</span>
                        @elseif ((float) $item->stok <= 0)
                            <span class="pill pill-danger">Habis</span>
                        @elseif ($status === 'menipis')
                            <span class="pill pill-danger">Menipis</span>
                        @else
                            <span class="pill pill-ok">Aman</span>
                        @endif
                    </td>

                    @if ($isOwner)
                        <td>
                            <div class="actions">
                                <a href="{{ route('bahan-baku.edit', $item) }}" class="link-action">
                                    Ubah
                                </a>

                                <form
                                    action="{{ route('bahan-baku.destroy', $item) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus bahan {{ e($item->nama) }}?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-action danger">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $isOwner ? 9 : 8 }}" class="empty">
                        Belum ada data bahan baku.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $bahanBakus->links('bahan-baku._pagination') }}

@endsection