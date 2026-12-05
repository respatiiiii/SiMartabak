{{-- resources/views/menus/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Menu Martabak')

@section('content')
<h2>Edit Menu Martabak & Komposisi</h2>
<form method="POST" action="{{ route('menus.update', $menu) }}">
    @csrf
    @method('PUT')
    <p><label>Nama Menu</label><br><input type="text" name="nama" value="{{ old('nama', $menu->nama) }}" required></p>
    <p><label>Harga (Rp)</label><br><input type="number" step="100" name="harga" value="{{ old('harga', $menu->harga) }}" required></p>
    <p><label><input type="checkbox" name="is_available" value="1" {{ $menu->is_available ? 'checked' : '' }}> Tersedia</label></p>

    <h4>Komposisi Bahan Baku</h4>
    @php $existing = $menu->bahanBakus->values(); @endphp
    @for($i = 0; $i < 4; $i++)
        @php $cur = $existing->get($i); @endphp
        <div style="margin-bottom: 8px;">
            <select name="komposisi[{{ $i }}][bahan_baku_id]">
                <option value="">-- Pilih Bahan Baku --</option>
                @foreach($bahanBakus as $b)
                    <option value="{{ $b->id }}" {{ ($cur && $cur->id === $b->id) ? 'selected' : '' }}>
                        {{ $b->nama }} ({{ $b->satuan }})
                    </option>
                @endforeach
            </select>
            <input type="number" step="0.01" name="komposisi[{{ $i }}][jumlah_pakai]" value="{{ $cur ? $cur->pivot->jumlah_pakai : '' }}" placeholder="Jumlah pakai">
        </div>
    @endfor

    <button type="submit">Perbarui Menu</button>
</form>
@endsection