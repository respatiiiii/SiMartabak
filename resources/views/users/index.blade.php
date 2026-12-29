
@extends('bahan-baku._layout')

@section('title', 'Pengguna')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Pengguna</h1>
            <p class="page-subtitle">
                Kelola akun Pemilik dan Staf outlet SiMartabak
            </p>
        </div>

        <a href="{{ route('users.create') }}" class="btn btn-primary">
            + Tambah Pengguna
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card table-wrap">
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
                @forelse ($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                        </td>

                        <td>{{ $user->email }}</td>

                        <td>
                            <span class="pill">
                                {{ $user->role === 'pemilik' ? 'Pemilik' : 'Staf' }}
                            </span>
                        </td>

                        <td>
                            @if ($user->is_active)
                                <span class="pill pill-ok">Aktif</span>
                            @else
                                <span class="pill pill-danger">Nonaktif</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('users.edit', $user) }}" class="link-action">
                                Ubah
                            </a>

                            @if ($user->is_active && auth()->id() !== $user->id)
                                <form
                                    action="{{ route('users.destroy', $user) }}"
                                    method="POST"
                                    style="display: inline;"
                                    onsubmit="return confirm('Nonaktifkan pengguna ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="link-action danger">
                                        Nonaktifkan
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 24px;">
                            Belum ada data pengguna.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $users->links('bahan-baku._pagination') }}
    </div>
@endsection
