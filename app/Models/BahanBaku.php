<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $fillable = ['nama', 'satuan', 'stok', 'stok_minimum'];

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_bahan_baku')
            ->withPivot('jumlah_pakai')
            ->withTimestamps();
    }

    public function catatanStoks()
    {
        return $this->hasMany(CatatanStok::class);
    }

    public function getIsLowStockAttribute(): bool
    {
        return (float) $this->stok < (float) $this->stok_minimum;
    }

    /** 4.00 -> "4", 2.50 -> "2,5" (sesuai desain) */
    public function getStokFormattedAttribute(): string
    {
        return self::formatAngka($this->stok);
    }

    public function getStokMinimumFormattedAttribute(): string
    {
        return self::formatAngka($this->stok_minimum);
    }

    private static function formatAngka($nilai): string
    {
        return rtrim(rtrim(number_format((float) $nilai, 2, ',', '.'), '0'), ',');
    }
}