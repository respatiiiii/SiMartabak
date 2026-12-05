@extends('layouts.app')
@section('title', 'Kelola Pengguna')

@section('content')
<h2>Daftar Pengguna</h2>
<a href="{{ route('users.create') }}">+ Tambah Pengguna</a>

<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Peran</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->role }}</td>
                <td>{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                <td>
                    <a href="{{ route('users.edit', $u) }}">Edit</a>
                    @if($u->is_active)
                        <form action="{{ route('users.destroy', $u) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Nonaktifkan</button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
{{ $users->links() }}
@endsection