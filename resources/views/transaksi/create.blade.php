<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir - SiMartabak</title>
    <link rel="stylesheet" href="{{ asset('css/simartabak.css') }}">
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SiMartabak">
                <div class="brand-name">SIMARTABAK</div>
            </div>

            <ul class="menu-list">
                <li class="menu-item">
                    <a href="{{ route('dashboard') }}">• Dashboard</a>
                </li>

                @if (auth()->user()->role === 'pemilik')
                    <li class="menu-item">
                        <a href="{{ route('menus.index') }}">• Menu Martabak</a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('bahan-baku.index') }}">• Bahan Baku</a>
                    </li>
                    <li class="menu-item active">
                        <a href="{{ route('transaksi.index') }}">• Transaksi</a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('users.index') }}">• Pengguna</a>
                    </li>
                @else
                    <li class="menu-item active">
                        <a href="{{ route('transaksi.create') }}">• Kasir</a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('transaksi.index') }}">• Riwayat Transaksi</a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('bahan-baku.index') }}">• Bahan Baku</a>
                    </li>
                @endif
            </ul>
        </div>

        <div class="sidebar-footer">
            <div class="user-name">{{ auth()->user()->name ?? 'Pengguna' }}</div>
            <div class="role-badge">{{ ucfirst(auth()->user()->role ?? 'Staf') }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <div class="page-header">
            <div>
                <h1 class="page-title">Kasir Penjualan</h1>
                <p class="page-subtitle">Input pesanan pelanggan dan potong stok bahan baku otomatis</p>
            </div>
            <div>
                <a href="{{ route('transaksi.index') }}" class="btn-outline">← Riwayat Transaksi</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <div class="card">
            <form method="POST" action="{{ route('transaksi.store') }}" id="trxForm">
                @csrf

                @for ($i = 0; $i < 3; $i++)
                    <div class="item-row">
                        <select name="items[{{ $i }}][menu_id]" class="select-control menu-select" style="min-width:260px;">
                            <option value="" data-harga="0">-- Pilih Menu Martabak --</option>
                            @foreach ($menus as $m)
                                <option value="{{ $m->id }}" data-harga="{{ $m->harga }}" {{ old("items.$i.menu_id") == $m->id ? 'selected' : '' }}>
                                    {{ $m->nama }} — Rp {{ number_format($m->harga, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>

                        <input type="number" name="items[{{ $i }}][qty]" class="input-control qty-input" min="1" value="{{ old("items.$i.qty", 1) }}" style="width:90px;">
                    </div>
                @endfor

                <div class="total-box">
                    <span>Estimasi Total Bayar</span>
                    <span class="total-amount">Rp <span id="totalPreview">0</span></span>
                </div>

                <div style="margin-top:18px;">
                    <button type="submit" class="btn-primary">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </main>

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
</body>
</html>