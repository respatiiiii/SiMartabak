
@extends('bahan-baku._layout')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Laporan Penjualan</h1>
        <p class="page-subtitle">
            Rekap penjualan martabak berdasarkan rentang tanggal.
        </p>
    </div>
</div>

<style>
    .report-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    .report-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        border: 1px solid #eee5dc;
    }

    .report-card p {
        margin: 0 0 10px;
        color: #786b60;
        font-size: 13px;
    }

    .report-card h2 {
        margin: 0;
        color: #57351f;
        font-size: 23px;
    }

    .report-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .report-actions a {
        text-decoration: none;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
    }

    .report-table th,
    .report-table td {
        padding: 13px 15px;
        text-align: left;
        border-bottom: 1px solid #eee5dc;
        font-size: 13px;
    }

    .report-table th {
        color: #786b60;
        background: #faf7f3;
    }

    .report-empty {
        text-align: center;
        padding: 25px;
        color: #786b60;
    }

    @media (max-width: 700px) {
        .report-summary {
            grid-template-columns: 1fr;
        }

        .table-wrap {
            overflow-x: auto;
        }
    }
</style>

<div class="report-summary">
    <div class="report-card">
        <p>Total Pendapatan</p>
        <h2>
            Rp {{ number_format($ringkasan->total_pendapatan ?? 0, 0, ',', '.') }}
        </h2>
    </div>

    <div class="report-card">
        <p>Jumlah Transaksi Selesai</p>
        <h2>{{ $ringkasan->jumlah_transaksi ?? 0 }}</h2>
    </div>

    <div class="report-card">
        <p>Jumlah Menu Terjual</p>
        <h2>{{ $jumlahMenuTerjual }}</h2>
    </div>
</div>

<div class="card" style="padding: 18px; margin-bottom: 18px;">
    <form method="GET" action="{{ route('laporan.index') }}" class="filters">
        <div>
            <label for="tanggal_mulai">Dari Tanggal</label>
            <input
                class="input"
                type="date"
                id="tanggal_mulai"
                name="tanggal_mulai"
                value="{{ $tanggalMulai }}"
                required
            >
        </div>

        <div>
            <label for="tanggal_akhir">Sampai Tanggal</label>
            <input
                class="input"
                type="date"
                id="tanggal_akhir"
                name="tanggal_akhir"
                value="{{ $tanggalAkhir }}"
                required
            >
        </div>

        <button type="submit" class="link-action">
            Tampilkan
        </button>
    </form>
</div>

<div class="report-actions">
    <a
        class="link-action"
        href="{{ route('laporan.export-csv', [
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_akhir' => $tanggalAkhir
        ]) }}"
    >
        Unduh CSV
    </a>

    <a
        class="link-action"
        href="{{ route('laporan.export-pdf', [
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_akhir' => $tanggalAkhir
        ]) }}"
    >
        Unduh PDF
    </a>
</div>

<div class="card table-wrap">
    <table class="report-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Staf</th>
                <th>Total Pembayaran</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($transaksis as $index => $transaksi)
                <tr>
                    <td>{{ $transaksis->firstItem() + $index }}</td>
                    <td>{{ $transaksi->kode_transaksi }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d-m-Y H:i') }}
                    </td>
                    <td>{{ $transaksi->user->name ?? '-' }}</td>
                    <td>
                        Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                    </td>
                    <td>
                        <span class="pill">Selesai</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="report-empty">
                        Belum ada transaksi selesai pada rentang tanggal ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="padding: 15px;">
        {{ $transaksis->links('bahan-baku._pagination') }}
    </div>
</div>
@endsection
