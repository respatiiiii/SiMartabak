@extends('bahan-baku._layout')

@section('title', 'Ubah Bahan Baku')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Ubah Bahan Baku</h1>
        <p class="page-subtitle">Perbarui data {{ $bahanBaku->nama }}</p>
    </div>
</div>

<div class="card" style="max-width: 520px;">
    <form method="POST" action="{{ route('bahan-baku.update', $bahanBaku) }}">
        @csrf
        @method('PUT')
        @include('bahan-baku._form')
    </form>
</div>
@endsection