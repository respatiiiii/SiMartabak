
@extends('bahan-baku._layout')

@section('title', 'Daftar Menu Martabak')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Daftar Menu Martabak</h1>
        <p class="page-subtitle">
            Kelola daftar menu, harga, dan komposisi bahan baku martabak.
        </p>
    </div>

    @if(auth()->user()->role === 'pemilik')
        <a href="{{ route('menus.create') }}" class="btn btn-primary">
            + Tambah Menu
        </a>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card">

    <form method="GET" action="{{ route('menus.index') }}" class="filters">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama menu martabak..."
            class="input"
        >

        <button type="submit" class="btn btn-primary">
            Cari
        </button>

        @if(request('search'))
            <a href="{{ route('menus.index') }}" class="btn btn-outline">
                Reset
            </a>
        @endif
    </form>

    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Menu</th>
                    <th>Harga</th>
                    <th>Komposisi Bahan Baku</th>
                    <th>Ketersediaan</th>
                    @if(auth()->user()->role === 'pemilik')
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>

            <tbody>
                @forelse($menus as $menu)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <strong>{{ $menu->nama }}</strong>
                        </td>

                        <td>
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </td>

                        <td>
                            @forelse($menu->bahanBakus as $b)
                                <div>
                                    {{ $b->nama }}
                                    ({{ $b->pivot->jumlah_pakai }} {{ $b->satuan }})
                                </div>
                            @empty
                                <span class="empty">Belum ada komposisi</span>
                            @endforelse
                        </td>

                        <td>
                            @if($menu->is_available)
                                <span class="pill pill-ok">Tersedia</span>
                            @else
                                <span class="pill pill-danger">Habis</span>
                            @endif
                        </td>

                        @if(auth()->user()->role === 'pemilik')
                            <td>
                                <div class="actions">
                                    <a
                                        href="{{ route('menus.edit', $menu) }}"
                                        class="link-action"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('menus.destroy', $menu) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus menu ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="link-action danger"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'pemilik' ? 6 : 5 }}" class="empty">
                            Belum ada data menu martabak.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pager">
        {{ $menus->links() }}
    </div>

</div>

@endsection