
@extends('bahan-baku._layout')

@section('title', 'Riwayat Transaksi')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Riwayat Transaksi</h1>
            <p class="page-subtitle">
                Pantau transaksi masuk, status pesanan, dan pembatalan
            </p>
        </div>

        <a href="{{ route('transaksi.create') }}" class="btn btn-primary">
            + Buat Transaksi
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    {{-- Filter Transaksi --}}
    <div class="card" style="margin-bottom: 20px;">
        <form method="GET"
              action="{{ route('transaksi.index') }}"
              class="filters">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari kode transaksi..."
                class="input"
            >

            <select name="status" class="select">
                <option value="">Semua Status</option>
                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>
                    Diproses
                </option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>
                    Selesai
                </option>
                <option value="batal" {{ request('status') === 'batal' ? 'selected' : '' }}>
                    Batal
                </option>
            </select>

            <button type="submit" class="btn btn-outline">
                Filter
            </button>
        </form>
    </div>

    {{-- Tabel Transaksi --}}
    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($transaksis as $trx)
                    <tr>
                        <td>
                            <strong>{{ $trx->kode_transaksi }}</strong>
                        </td>

                        <td>{{ $trx->tanggal }}</td>

                        <td>{{ $trx->user->name ?? '-' }}</td>

                        <td>
                            <strong>
                                Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                            </strong>
                        </td>

                        <td>
                            @if ($trx->status === 'selesai')
                                <span class="pill pill-ok">Selesai</span>
                            @elseif ($trx->status === 'batal')
                                <span class="pill pill-danger">Batal</span>
                            @else
                                <span class="pill">Diproses</span>
                            @endif

                            @if ($trx->status === 'batal' && $trx->alasan_batal)
                                <div class="page-subtitle">
                                    Alasan: {{ $trx->alasan_batal }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <div style="display: flex; gap: 6px; flex-wrap: wrap; align-items: center;">

                                <a href="{{ route('transaksi.show', $trx) }}"
                                   class="link-action">
                                    Detail
                                </a>

                                @if ($trx->status === 'diproses')
                                    <a href="{{ route('transaksi.edit', $trx) }}"
                                       class="link-action">
                                        Edit Item
                                    </a>

                                    <form action="{{ route('transaksi.status', $trx) }}"
                                          method="POST"
                                          style="display: inline;">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="status" value="selesai">

                                        <button type="submit" class="link-action">
                                            Selesai
                                        </button>
                                    </form>
                                @endif

                                @if ($trx->status !== 'batal')
                                    <form action="{{ route('transaksi.cancel', $trx) }}"
                                          method="POST"
                                          style="display: inline-flex; gap: 4px; align-items: center; flex-wrap: wrap;">
                                        @csrf
                                        @method('PATCH')

                                        <input
                                            type="text"
                                            name="alasan_batal"
                                            placeholder="Alasan batal..."
                                            required
                                            class="input"
                                            style="padding: 5px 8px; font-size: 12px; width: 130px;"
                                        >

                                        <button type="submit" class="link-action danger">
                                            Batalkan
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 24px;">
                            Belum ada data transaksi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $transaksis->links('bahan-baku._pagination') }}
    </div>
@endsection
