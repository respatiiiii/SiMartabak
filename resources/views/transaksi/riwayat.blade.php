<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - SiMartabak</title>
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
                <h1 class="page-title">Riwayat Transaksi</h1>
                <p class="page-subtitle">Pantau transaksi masuk, status pesanan, dan pembatalan</p>
            </div>
            <div>
                <a href="{{ route('transaksi.create') }}" class="btn-primary">+ Buat Transaksi</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <div class="card">
            <form method="GET" action="{{ route('transaksi.index') }}" class="filter-bar">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode transaksi..." class="input-control">
                <select name="status" class="select-control">
                    <option value="">Semua Status</option>
                    <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="batal" {{ request('status') === 'batal' ? 'selected' : '' }}>Batal</option>
                </select>
                <button type="submit" class="btn-outline">Filter</button>
            </form>
        </div>

        <div class="card">
            <div class="table-wrap">
                <table class="data-table">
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
                                <td><strong>{{ $trx->kode_transaksi }}</strong></td>
                                <td>{{ $trx->tanggal }}</td>
                                <td>{{ $trx->user->name ?? '-' }}</td>
                                <td><strong>Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</strong></td>
                                <td>
                                    <span class="badge-status status-{{ $trx->status }}">{{ $trx->status }}</span>
                                    @if ($trx->status === 'batal' && $trx->alasan_batal)
                                        <div class="page-subtitle">Alasan: {{ $trx->alasan_batal }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div style="display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
                                        <a href="{{ route('transaksi.show', $trx) }}" class="btn-sm">Detail</a>

                                        @if ($trx->status === 'diproses')
                                            <a href="{{ route('transaksi.edit', $trx) }}" class="btn-sm">Edit Item</a>

                                            <form action="{{ route('transaksi.status', $trx) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="selesai">
                                                <button type="submit" class="btn-sm">Selesai</button>
                                            </form>
                                        @endif

                                        @if ($trx->status !== 'batal')
                                            <form action="{{ route('transaksi.cancel', $trx) }}" method="POST" style="display:inline-flex; gap:4px; align-items:center;">
                                                @csrf
                                                @method('PATCH')
                                                <input type="text" name="alasan_batal" placeholder="Alasan batal..." required class="input-control" style="padding:5px 8px; font-size:12px; width:130px;">
                                                <button type="submit" class="btn-danger-sm">Batalkan</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; padding:24px; color:#7c6d63;">
                                    Belum ada data transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:16px;">
                {{ $transaksis->links() }}
            </div>
        </div>
    </main>
</body>
</html>