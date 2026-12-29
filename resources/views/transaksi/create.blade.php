@extends('bahan-baku._layout')

@section('title', 'Kasir')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Kasir Penjualan</h1>
        <p class="page-subtitle">Input pesanan pelanggan dan potong stok bahan baku otomatis</p>
    </div>
    <a href="{{ route('transaksi.index') }}" class="btn btn-outline">← Riwayat Transaksi</a>
</div>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <div class="card">
            <form method="POST" action="{{ route('transaksi.store') }}" id="trxForm">
                @csrf

                @for ($i = 0; $i < 3; $i++)
                    <div class="item-row" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
                        <select name="items[{{ $i }}][menu_id]" class="select menu-select" style="width:auto; min-width:260px;">
                            <option value="" data-harga="0">-- Pilih Menu Martabak --</option>
                            @foreach ($menus as $m)
                                <option value="{{ $m->id }}" data-harga="{{ $m->harga }}" {{ old("items.$i.menu_id") == $m->id ? 'selected' : '' }}>
                                    {{ $m->nama }} — Rp {{ number_format($m->harga, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>

                        <input type="number" name="items[{{ $i }}][qty]" class="input qty-input" min="1" value="{{ old("items.$i.qty", 1) }}" style="width:90px;">
                    </div>
                @endfor

                <div style="display:flex; justify-content:space-between; margin-top:16px; padding:14px 18px; border-radius:10px; background:#faf4ec; border:1px solid #eddcc6; font-weight:700;">
                    <span>Estimasi Total Bayar</span>
                    <span style="color:#c4730c; font-size:19px;">Rp <span id="totalPreview">0</span></span>
                </div>

                <div style="margin-top:18px;">
                    <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                </div>
            </form>
        </div>

    <script>
        function hitungTotal() {
            let total = 0;
            document.querySelectorAll('#trxForm .item-row').forEach(row => {
                const sel = row.querySelector('.menu-select');
                const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
                const harga = parseFloat(sel.options[sel.selectedIndex]?.dataset.harga || 0);
                if (sel.value && qty > 0) {
                    total += harga * qty;
                }
            });
            document.getElementById('totalPreview').textContent = total.toLocaleString('id-ID');
        }

        document.querySelectorAll('.menu-select, .qty-input').forEach(el => {
            el.addEventListener('change', hitungTotal);
            el.addEventListener('input', hitungTotal);
        });

        hitungTotal();
    </script>
@endsection