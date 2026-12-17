
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')

<style>
    .welcome-section {
        margin-bottom: 25px;
    }

    .welcome-section h2 {
        font-size: 24px;
        color: #28170d;
        margin-bottom: 8px;
    }

    .welcome-section p {
        color: #88786b;
        font-size: 14px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }

    .stat-card, .dashboard-section {
        background: #fffaf2;
        border: 1px solid #eee5dc;
        border-radius: 16px;
        padding: 23px;
        box-shadow: 0 3px 12px rgba(40,23,13,.04);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .stat-label {
        font-size: 13px;
        color: #88786b;
        font-weight: bold;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #fff1d8;
        color: #a86b12;
        font-size: 19px;
        font-weight: bold;
    }

    .stat-value {
        font-size: 25px;
        font-weight: bold;
        color: #28170d;
        margin-bottom: 7px;
    }

    .stat-description {
        font-size: 12px;
        color: #a08f81;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.2fr 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        gap: 10px;
    }

    .section-heading h3 {
        font-size: 17px;
        color: #28170d;
    }

    .section-heading span {
        font-size: 12px;
        color: #88786b;
    }

    .dashboard-table {
        width: 100%;
        border-collapse: collapse;
    }

    .dashboard-table th {
        text-align: left;
        padding: 13px;
        background: #f3eadc;
        color: #88786b;
        font-size: 12px;
    }

    .dashboard-table td {
        padding: 15px 13px;
        border-bottom: 1px solid #eee5dc;
        font-size: 13px;
        color: #49382c;
    }

    .stock-badge {
        display: inline-block;
        background: #fbe8e5;
        color: #a94335;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
    }

    .empty-stock {
        padding: 25px;
        text-align: center;
        color: #88786b;
        font-size: 13px;
    }

    .chart-area {
        height: 210px;
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        gap: 12px;
        padding: 15px 5px 0;
        border-bottom: 1px solid #e5ddd1;
    }

    .chart-column {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        height: 100%;
        min-width: 0;
    }

    .chart-bar {
        width: 65%;
        max-width: 42px;
        min-height: 4px;
        background: #e8a334;
        border-radius: 7px 7px 0 0;
        transition: .2s;
    }

    .chart-bar:hover {
        background: #c78320;
    }

    .chart-label {
        font-size: 11px;
        color: #88786b;
        margin-top: 9px;
        margin-bottom: 5px;
    }

    .chart-value {
        font-size: 10px;
        color: #88786b;
        margin-bottom: 6px;
        text-align: center;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    @media(max-width: 900px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    @media(max-width: 600px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-table {
            min-width: 520px;
        }
    }
</style>

{{-- Sambutan --}}
<div class="welcome-section">
    <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
    <p>Berikut adalah ringkasan aktivitas Martabak Pecenongan 78 hari ini.</p>
</div>

{{-- Ringkasan --}}
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Penjualan Hari Ini</span>
            <div class="stat-icon">Rp</div>
        </div>

        <div class="stat-value">
            Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}
        </div>

        <div class="stat-description">
            Total transaksi yang telah selesai
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Transaksi Hari Ini</span>
            <div class="stat-icon">▤</div>
        </div>

        <div class="stat-value">
            {{ $jumlahTransaksiHariIni }}
        </div>

        <div class="stat-description">
            Jumlah transaksi berstatus selesai
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-top">
            <span class="stat-label">Stok Menipis</span>
            <div class="stat-icon">!</div>
        </div>

        <div class="stat-value">
            {{ $stokMenipis->count() }}
        </div>

        <div class="stat-description">
            Bahan baku perlu diperhatikan
        </div>
    </div>

</div>

{{-- Grafik dan Menu Terlaris --}}
<div class="dashboard-grid">

    {{-- Grafik Penjualan --}}
    <div class="dashboard-section">

        <div class="section-heading">
            <h3>Grafik Penjualan</h3>
            <span>7 hari terakhir</span>
        </div>

        @php
            $maksPenjualan = max($penjualanMingguan->max('total'), 1);
        @endphp

        <div class="chart-area">

            @foreach($penjualanMingguan as $data)

                <div class="chart-column">

                    <div class="chart-value">
                        @if($data['total'] > 0)
                            {{ number_format($data['total'] / 1000, 0, ',', '.') }} rb
                        @else
                            -
                        @endif
                    </div>

                    <div class="chart-bar"
                         style="height: {{ max(4, ($data['total'] / $maksPenjualan) * 140) }}px;">
                    </div>

                    <div class="chart-label">
                        {{ $data['hari'] }}
                    </div>

                </div>

            @endforeach

        </div>

        <p style="font-size: 11px; color: #88786b; margin-top: 15px;">
            Grafik menunjukkan omzet dari transaksi yang telah selesai.
        </p>

    </div>

    {{-- Menu Terlaris --}}
    <div class="dashboard-section">

        <div class="section-heading">
            <h3>Menu Martabak Terlaris</h3>
            <span>5 menu teratas</span>
        </div>

        <div class="table-wrapper">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>Nama Menu</th>
                        <th>Terjual</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($menuTerlaris as $menu)
                        <tr>
                            <td>
                                <strong>
                                    {{ $menu->menu->nama ?? 'Menu tidak ditemukan' }}
                                </strong>
                            </td>

                            <td>
                                {{ $menu->total_terjual }} porsi
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="empty-stock">
                                Belum ada data penjualan menu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

{{-- Peringatan Stok --}}
<div class="dashboard-section">

    <div class="section-heading">
        <h3>Peringatan Stok Bahan Baku</h3>
        <span>Informasi persediaan</span>
    </div>

    @if($stokMenipis->count() > 0)

        <div class="table-wrapper">
            <table class="dashboard-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Bahan Baku</th>
                        <th>Stok Saat Ini</th>
                        <th>Stok Minimum</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($stokMenipis as $index => $bahan)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $bahan->nama }}</strong>
                            </td>

                            <td>
                                {{ $bahan->stok }} {{ $bahan->satuan }}
                            </td>

                            <td>
                                {{ $bahan->stok_minimum }} {{ $bahan->satuan }}
                            </td>

                            <td>
                                <span class="stock-badge">
                                    Stok Menipis
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    @else

        <div class="empty-stock">
            Tidak ada bahan baku yang stoknya menipis. Persediaan aman!
        </div>

    @endif

</div>

@endsection
