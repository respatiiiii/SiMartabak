@extends('bahan-baku._layout')

@section('title', 'Catatan Stok')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Catatan Stok Harian</h1>
        <p class="page-subtitle">
            Riwayat perubahan stok bahan baku masuk dan keluar.
        </p>
    </div>

    <a href="{{ route('catatan-stok.create') }}" class="btn btn-primary">
        + Catat Stok
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@error('jumlah')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<form method="GET"
      action="{{ route('catatan-stok.index') }}"
      class="filters">

    <input
        type="text"
        name="search"
        class="input"
        value="{{ request('search') }}"
        placeholder="Cari nama bahan baku..."
    >

    <select name="jenis" class="select">
        <option value="">Semua jenis</option>
        <option value="masuk" @selected(request('jenis') === 'masuk')>
            Stok Masuk
        </option>
        <option value="keluar" @selected(request('jenis') === 'keluar')>
            Stok Keluar
        </option>
    </select>

    <button type="submit" class="btn btn-primary">
        Cari
    </button>

    <a href="{{ route('catatan-stok.index') }}" class="btn btn-outline">
        Reset
    </a>
</form>

<div class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Bahan</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Stok Sebelum</th>
                <th>Stok Sesudah</th>
                <th>Petugas</th>
                <th>Keterangan</th>
                @if (auth()->user()->role === 'pemilik')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>

        <tbody>
            @forelse ($catatanStoks as $item)
                <tr>
                    <td>
                        {{ $item->created_at->format('d/m/Y H:i') }}
                    </td>

                    <td>
                        {{ $item->bahanBaku->nama ?? '-' }}
                    </td>

                    <td>
                        @if ($item->jenis === 'masuk')
                            <span class="pill pill-ok">Masuk</span>
                        @else
                            <span class="pill pill-danger">Keluar</span>
                        @endif
                    </td>

                    <td>
                        {{ number_format((float) $item->jumlah, 2, ',', '.') }}
                    </td>

                    <td>
                        {{ number_format((float) $item->stok_sebelum, 2, ',', '.') }}
                    </td>

                    <td>
                        {{ number_format((float) $item->stok_sesudah, 2, ',', '.') }}
                    </td>

                    <td>
                        {{ $item->user->name ?? '-' }}
                    </td>

                    <td>
                        {{ $item->keterangan ?? '-' }}
                    </td>

                    @if (auth()->user()->role === 'pemilik')
                        <td>
                            <div class="actions">
                                <a href="{{ route('catatan-stok.edit', $item) }}" class="link-action">Edit</a>

                                <form action="{{ route('catatan-stok.destroy', $item) }}" method="POST"
                                      onsubmit="return confirm('Hapus catatan ini? Stok bahan akan disesuaikan kembali.')">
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
                    <td colspan="{{ auth()->user()->role === 'pemilik' ? 9 : 8 }}" class="empty">
                        Belum ada catatan stok.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $catatanStoks->links('bahan-baku._pagination') }}

@endsection