@extends('bahan-baku._layout')

@section('title', 'Tambah Bahan Baku')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Bahan Baku</h1>
        <p class="page-subtitle">Isi data bahan baku baru</p>
    </div>
</div>

<div class="card" style="max-width: 520px;">
    <form method="POST" action="{{ route('bahan-baku.store') }}">
        @csrf
        @include('bahan-baku._form')
    </form>
</div>
@endsection