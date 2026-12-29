@extends('bahan-baku._layout')

@section('title', 'Tambah Pengguna')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Pengguna</h1>
            <p class="page-subtitle">
                Tambahkan akun Pemilik atau Staf outlet SiMartabak.
            </p>
        </div>
    </div>

    <div style="max-width: 600px;">
        <div class="card">
            <a href="{{ route('users.index') }}" class="link-action">
                ← Kembali ke Daftar Pengguna
            </a>

            <h2 style="font-size: 20px; margin: 18px 0;">
                Form Tambah Pengguna
            </h2>

            @if ($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 18px;">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('users.store') }}">
                @csrf

                <div class="field">
                    <label for="name">Nama Lengkap</label>
                    <input
                        class="input"
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input
                        class="input"
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan alamat email"
                        required
                    >
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <input
                        class="input"
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                </div>

                <div class="field">
                    <label for="role">Role</label>
                    <select class="select" id="role" name="role" required>
                        <option value="staf" {{ old('role') === 'staf' ? 'selected' : '' }}>
                            Staf
                        </option>
                        <option value="pemilik" {{ old('role') === 'pemilik' ? 'selected' : '' }}>
                            Pemilik
                        </option>
                    </select>
                </div>

                <div style="margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">
                        Simpan Pengguna
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
