@extends('layouts.app')
@section('title', 'Login')

@section('content')
<h2>Login Sistem Martabak</h2>
<form method="POST" action="{{ route('login.post') }}">
    @csrf
    <div>
        <label>Email</label><br>
        <input type="email" name="email" value="{{ old('email') }}" required>
    </div><br>
    <div>
        <label>Kata Sandi</label><br>
        <input type="password" name="password" required>
    </div><br>
    <button type="submit">Masuk</button>
</form>
@endsection