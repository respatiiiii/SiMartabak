<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengguna - SiMartabak</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f6f1ea;
            color: #24160d;
            min-height: 100vh;
            display: flex;
        }
        .sidebar {
            width: 245px;
            background: #24150c;
            color: #f5ece2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 16px;
            flex-shrink: 0;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 8px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 18px;
        }
        .brand-logo {
            width: 36px; height: 36px; border-radius: 10px;
            background: #e3a038; color: #24150c;
            font-weight: 800; font-size: 18px;
            display: flex; align-items: center; justify-content: center;
        }
        .brand-name { font-size: 17px; font-weight: 800; color: #ffffff; }
        .menu-list { list-style: none; display: flex; flex-direction: column; gap: 6px; }
        .menu-item a, .menu-item span {
            display: flex; align-items: center; justify-content: space-between;
            padding: 10px 12px; border-radius: 10px;
            text-decoration: none; font-size: 14px; color: #cbbba9;
        }
        .menu-item a:hover { background: rgba(255, 255, 255, 0.08); color: #ffffff; }
        .menu-item.active a { background: #e3a038; color: #24150c; font-weight: 700; }
        .menu-item.soon span { opacity: 0.58; }
        .tag-soon { font-size: 10px; background: rgba(255,255,255,0.1); padding: 2px 6px; border-radius: 6px; color: #e6d5c3; }
        .sidebar-footer { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 16px; }
        .user-box { padding: 0 8px 12px; }
        .user-name { font-size: 14px; font-weight: 700; color: #ffffff; }
        .user-role {
            display: inline-block; margin-top: 4px; font-size: 11.5px; font-weight: 700;
            padding: 3px 9px; border-radius: 999px;
            background: rgba(227, 160, 56, 0.2); color: #f3bd63;
        }
        .btn-logout {
            width: 100%; padding: 10px 12px; border: 1px solid rgba(255,255,255,0.16);
            border-radius: 10px; background: rgba(255,255,255,0.06);
            color: #f8ece0; font-size: 13.5px; font-weight: 600; cursor: pointer;
        }
        .btn-logout:hover { background: #b91c1c; border-color: #b91c1c; color: #fff; }

        .main { flex: 1; padding: 28px 32px; overflow-y: auto; }
        .page-header {
            display: flex; flex-wrap: wrap; justify-content: space-between;
            align-items: center; gap: 14px; margin-bottom: 22px;
        }
        .page-title { font-size: 24px; font-weight: 800; color: #24160d; }
        .page-subtitle { font-size: 13.5px; color: #776457; margin-top: 3px; }
        .btn-primary {
            padding: 10px 16px; border-radius: 10px; border: none;
            background: #e3a038; color: #24150c; font-size: 13.5px;
            font-weight: 700; text-decoration: none; cursor: pointer;
        }
        .btn-primary:hover { background: #d28d24; }
        .alert-success {
            background: #edfdf2; border: 1px solid #b7ebc6; color: #166534;
            padding: 12px 16px; border-radius: 12px; margin-bottom: 18px; font-size: 14px;
        }
        .table-card {
            background: #ffffff; border: 1px solid #eadfd2; border-radius: 16px;
            overflow: hidden; box-shadow: 0 4px 14px rgba(36, 22, 13, 0.04);
        }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th {
            background: #faf5ee; color: #4a3525; text-align: left;
            padding: 14px 16px; font-weight: 700; border-bottom: 1px solid #eadfd2;
        }
        td { padding: 13px 16px; border-bottom: 1px solid #f3ebe0; color: #2c1e16; }
        tr:last-child td { border-bottom: none; }
        .pill { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
        .pill-owner { background: #ffedd5; color: #9a3412; }
        .pill-staff { background: #fef3c7; color: #92400e; }
        .pill-active { background: #dcfce7; color: #166534; }
        .pill-inactive { background: #fee2e2; color: #991b1b; }
        .btn-edit {
            display: inline-block; text-decoration: none; background: #fff3e4; color: #8e4312;
            border: 1px solid #e7be8d; padding: 6px 12px; border-radius: 8px;
            font-size: 12.5px; font-weight: 600;
        }
        .btn-disable {
            background: #fff1f0; color: #b91c1c; border: 1px solid #fecaca;
            padding: 6px 12px; border-radius: 8px; font-size: 12.5px; font-weight: 600; cursor: pointer;
        }
        @media (max-width: 900px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div>
            <div class="brand">
                <div class="brand-logo">M</div>
                <div class="brand-name">SIMARTABAK</div>
            </div>
            <ul class="menu-list">
                <li class="menu-item"><a href="{{ route('dashboard') }}">• Dashboard</a></li>
                <li class="menu-item soon"><span>• Menu Martabak <small class="tag-soon">Tim</small></span></li>
                <li class="menu-item soon"><span>• Bahan Baku <small class="tag-soon">Tim</small></span></li>
                <li class="menu-item soon"><span>• Transaksi <small class="tag-soon">Tim</small></span></li>
                <li class="menu-item soon"><span>• Catatan Stok <small class="tag-soon">Tim</small></span></li>
                <li class="menu-item soon"><span>• Laporan <small class="tag-soon">Tim</small></span></li>
                <li class="menu-item active"><a href="{{ route('users.index') }}">• Pengguna</a></li>
            </ul>
        </div>
        <div class="sidebar-footer">
            <div class="user-box">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">Pemilik</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <div class="page-header">
            <div>
                <h1 class="page-title">Pengguna</h1>
                <p class="page-subtitle">Kelola akun Pemilik dan Staf outlet SiMartabak</p>
            </div>
            <a href="{{ route('users.create') }}" class="btn-primary">+ Tambah pengguna</a>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="pill {{ $user->role === 'pemilik' ? 'pill-owner' : 'pill-staff' }}">
                                    {{ $user->role === 'pemilik' ? 'Pemilik' : 'Staf' }}
                                </span>
                            </td>
                            <td>
                                <span class="pill {{ $user->is_active ? 'pill-active' : 'pill-inactive' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('users.edit', $user) }}" class="btn-edit">Ubah</a>
                                @if ($user->is_active && auth()->id() !== $user->id)
                                    <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-disable" onclick="return confirm('Nonaktifkan pengguna ini?')">Nonaktifkan</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $users->links() }}
        </div>
    </main>
</body>
</html>