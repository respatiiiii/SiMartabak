@extends('bahan-baku._layout')

@section('title', 'Bahan Baku')

@section('content')
@php
    $isOwner = auth()->user()->role === 'pemilik';
    $today = now()->startOfDay();
    $limitDate = now()->addDays(30)->endOfDay();

    $itemsCollection = collect($bahanBakus->items() ?? $bahanBakus);
    $groupedBatches = $itemsCollection->groupBy(function ($item) {
        $exp = $item->tanggal_kadaluarsa
            ? \Carbon\Carbon::parse($item->tanggal_kadaluarsa)
            : null;

        return $exp ? $exp->translatedFormat('F Y') : 'Tanpa Tanggal Expired';
    });
@endphp

<div class="page-header">
    <div>
        <h1 class="page-title">Bahan Baku</h1>
        <p class="page-subtitle">Prioritas expired terdekat per batch/kode barang untuk operasional resto.</p>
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
        <option value="tanggal_kadaluarsa" @selected(request('sort', 'tanggal_kadaluarsa') === 'tanggal_kadaluarsa')>Urutkan: Kedaluwarsa</option>
        <option value="kode_barang" @selected(request('sort') === 'kode_barang')>Urutkan: Kode Barang</option>
        <option value="nama" @selected(request('sort') === 'nama')>Urutkan: Nama</option>
        <option value="stok" @selected(request('sort') === 'stok')>Urutkan: Stok</option>
        <option value="stok_minimum" @selected(request('sort') === 'stok_minimum')>Urutkan: Stok minimum</option>
    </select>

    <button type="submit" class="btn">Cari</button>
</form>

<div class="exp-timeline">
    @forelse ($groupedBatches as $bulanLabel => $groupItems)
        <section class="card exp-group">
            <div class="exp-group-head">
                <h2 class="exp-group-title">{{ $bulanLabel }}</h2>
                <span class="pill">{{ $groupItems->count() }} item</span>
            </div>

            <div class="exp-list">
                @foreach ($groupItems as $item)
                    @php
                        $exp = $item->tanggal_kadaluarsa
                            ? \Carbon\Carbon::parse($item->tanggal_kadaluarsa)->startOfDay()
                            : null;
                        $isHabis = (float) $item->stok <= 0;
                        $isUtama = strtolower((string) $item->jenis) === 'utama';

                        if ($exp && $exp->lt($today)) {
                            $status = 'expired';
                            $badgeClass = 'is-expired';
                            $pillText = 'Expired';
                        } elseif ($exp && $exp->lte($limitDate)) {
                            $status = 'mendekati_exp';
                            $badgeClass = 'is-warn';
                            $daysLeft = $today->diffInDays($exp);
                            $pillText = 'H-' . $daysLeft . ' Exp';
                        } elseif ($isHabis) {
                            $status = 'habis';
                            $badgeClass = 'is-expired';
                            $pillText = 'Habis';
                        } elseif ($item->is_low_stock) {
                            $status = 'menipis';
                            $badgeClass = 'is-warn';
                            $pillText = 'Menipis';
                        } else {
                            $status = 'aman';
                            $badgeClass = 'is-ok';
                            $pillText = 'Aman';
                        }

                        $tanggalBeli = !empty($item->tanggal_beli)
                            ? \Carbon\Carbon::parse($item->tanggal_beli)->format('d M Y')
                            : null;
                    @endphp

                    <div class="exp-row {{ $status === 'expired' || $status === 'habis' ? 'is-row-danger' : '' }}">
                        <div class="exp-date-box {{ $badgeClass }}" title="Tanggal Expired">
                            <span class="exp-day">{{ $exp ? $exp->format('d') : '--' }}</span>
                            <span class="exp-month">{{ $exp ? strtoupper($exp->translatedFormat('M')) : 'EXP' }}</span>
                        </div>

                        <div class="exp-main">
                            <div class="exp-top">
                                <strong class="exp-name">{{ $item->nama }}</strong>
                                <span class="exp-code">{{ $item->kode_barang ?: 'TANPA-KODE' }}</span>
                            </div>

                            <div class="exp-jenis">
                                {{ $isUtama ? 'Bahan Utama' : 'Bahan Pendukung' }}
                            </div>

                            <div class="exp-meta">
                                <span>Stok: <strong>{{ $item->stok_formatted }} {{ $item->satuan }}</strong></span>
                                <span>•</span>
                                <span>Min: {{ $item->stok_minimum_formatted }} {{ $item->satuan }}</span>
                                @if ($tanggalBeli)
                                    <span>•</span>
                                    <span>Beli: {{ $tanggalBeli }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="exp-side">
                            <span class="pill {{ in_array($status, ['expired', 'mendekati_exp', 'habis', 'menipis'], true) ? 'pill-danger' : 'pill-ok' }}">
                                {{ $pillText }}
                            </span>

                            @if ($isOwner)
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
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @empty
        <div class="card empty">
            Belum ada data bahan baku.
        </div>
    @endforelse
</div>

@if (method_exists($bahanBakus, 'links'))
    {{ $bahanBakus->links('bahan-baku._pagination') }}
@endif

<style>
    .exp-timeline {
        display: grid;
        gap: 16px;
    }
    .exp-group {
        padding: 18px 20px;
    }
    .exp-group-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #efe4d4;
    }
    .exp-group-title {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        color: #2b1d12;
    }
    .exp-list {
        display: grid;
        gap: 10px;
    }
    .exp-row {
        display: grid;
        grid-template-columns: 62px 1fr auto;
        gap: 16px;
        align-items: center;
        padding: 14px 16px;
        border: 1px solid #eadfce;
        border-radius: 12px;
        background: #fffdf9;
    }
    .exp-row.is-row-danger {
        border-color: #fecaca;
        background: #fff8f8;
    }
    .exp-date-box {
        width: 62px;
        height: 62px;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 1px solid #e5d5be;
        background: #fef3c7;
        color: #92400e;
        flex-shrink: 0;
    }
    .exp-date-box.is-ok {
        background: #dcfce7;
        border-color: #86efac;
        color: #166534;
    }
    .exp-date-box.is-warn {
        background: #ffedd5;
        border-color: #fdba74;
        color: #9a3412;
    }
    .exp-date-box.is-expired {
        background: #fee2e2;
        border-color: #fca5a5;
        color: #991b1b;
    }
    .exp-day {
        font-size: 20px;
        font-weight: 900;
        line-height: 1.05;
    }
    .exp-month {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.6px;
        margin-top: 2px;
    }
    .exp-main {
        min-width: 0;
        display: grid;
        gap: 3px;
    }
    .exp-top {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .exp-name {
        font-size: 15px;
        font-weight: 800;
        color: #2b1d12;
    }
    .exp-code {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 11px;
        padding: 2px 8px;
        border-radius: 6px;
        background: #f3ece2;
        color: #5c4b3c;
    }
    .exp-jenis {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.3px;
        color: #c4730c;
        text-transform: uppercase;
    }
    .exp-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        font-size: 12px;
        color: #6b5b4b;
        margin-top: 2px;
    }
    .exp-side {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 8px;
    }
    @media (max-width: 720px) {
        .exp-row {
            grid-template-columns: 56px 1fr;
        }
        .exp-side {
            grid-column: 1 / -1;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
        }
    }
</style>
@endsection