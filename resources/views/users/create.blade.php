@extends('layouts.app')
@section('title', 'Tambah Pengguna')

@section('content')
<h2>Tambah Pengguna</h2>
<form method="POST" action="{{ route('users.store') }}">
    @csrf
    <p><label>Nama</label><br><input type="text" name="name" value="{{ old('name') }}" required></p>
    <p><label>Email</label><br><input type="email" name="email" value="{{ old('email') }}" required></p>
    <p><label>Kata Sandi</label><br><input type="password" name="password" required></p>
    <p>
        <label>Peran</label><br>
        <select name="role" required>
            <option value="staf">Staf</option>
            <option value="pemilik">Pemilik</option>
        </select>
    </p>
    <button type="submit">Simpan</button>
</form>
@endsection