@extends('layouts.app')
@section('title', 'Edit Pengguna')

@section('content')
<h2>Edit Pengguna</h2>
<form method="POST" action="{{ route('users.update', $user) }}">
    @csrf
    @method('PUT')
    <p><label>Nama</label><br><input type="text" name="name" value="{{ old('name', $user->name) }}" required></p>
    <p><label>Email</label><br><input type="email" name="email" value="{{ old('email', $user->email) }}" required></p>
    <p><label>Kata Sandi Baru (kosongkan jika tidak diubah)</label><br><input type="password" name="password"></p>
    <p>
        <label>Peran</label><br>
        <select name="role" required>
            <option value="staf" {{ $user->role === 'staf' ? 'selected' : '' }}>Staf</option>
            <option value="pemilik" {{ $user->role === 'pemilik' ? 'selected' : '' }}>Pemilik</option>
        </select>
    </p>
    <p>
        <label><input type="checkbox" name="is_active" value="1" {{ $user->is_active ? 'checked' : '' }}> Aktif</label>
    </p>
    <button type="submit">Perbarui</button>
</form>
@endsection