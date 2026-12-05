@extends('layouts.app')
@section('title', 'Dashboard Operasional')

@section('content')
<h2>Dashboard Operasional Martabak</h2>
<p><strong>Penjualan Hari Ini:</strong> Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}</p>
<p><strong>Jumlah Transaksi Hari Ini:</strong> {{ $jumlahTransaksiHariIni }}</p>

<h3>Bahan Baku di Bawah Batas Minimum</h3>
@if($stokMenipis->isEmpty())
    <p>Semua stok bahan baku aman.</p>
@else
    <ul>
        @foreach($stokMenipis as $b)
            <li>{{ $b->nama }} — Sisa {{ $b->stok }} {{ $b->satuan }} (Min: {{ $b->stok_minimum }})</li>
        @endforeach
    </ul>
@endif
@endsection