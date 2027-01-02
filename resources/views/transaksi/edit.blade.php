<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaksi - SiMartabak</title>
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
                    <li class="menu-item">
                        <a href="{{ route('transaksi.create') }}">• Kasir</a>
                    </li>
                    <li class="menu-item active">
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
                <h1 class="page-title">Edit Item Transaksi</h1>
                <p class="page-subtitle">Kode: <strong>{{ $transaksi->kode_transaksi }}</strong></p>
            </div>
            <div>
                <a href="{{ route('transaksi.index') }}" class="btn-outline">← Kembali</a>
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
            <form method="POST" action="{{ route('transaksi.update', $transaksi) }}">
                @csrf
                @method('PUT')

                @php $details = $transaksi->details->values(); @endphp

                @for ($i = 0; $i < max(3, $details->count()); $i++)
                    @php $d = $details->get($i); @endphp
                    <div class="item-row">
                        <select name="items[{{ $i }}][menu_id]" class="select-control" style="min-width:260px;">
                            <option value="">-- Pilih Menu Martabak --</option>
                            @foreach ($menus as $m)
                                @php $selectedMenuId = old("items.$i.menu_id", $d?->menu_id); @endphp
                                <option value="{{ $m->id }}" {{ $selectedMenuId == $m->id ? 'selected' : '' }}>
                                    {{ $m->nama }} — Sedang Rp {{ number_format($m->harga_sedang, 0, ',', '.') }} / Besar Rp {{ number_format($m->harga_besar, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>

                        <select name="items[{{ $i }}][ukuran_loyang]" class="select-control">
                            @foreach (['Sedang', 'Besar'] as $u)
                                <option value="{{ $u }}" {{ old("items.$i.ukuran_loyang", ucfirst($d?->ukuran ?? 'sedang')) === $u ? 'selected' : '' }}>{{ $u }}</option>
                            @endforeach
                        </select>

                        <input type="number" name="items[{{ $i }}][qty]" class="input-control" min="1" value="{{ old("items.$i.qty", $d?->qty ?? 1) }}" style="width:90px;">
                    </div>
                @endfor

                <div style="margin-top:18px;">
                    <button type="submit" class="btn-primary">Simpan Perubahan Item</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>