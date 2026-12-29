<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BahanBaku extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama',
        'satuan',
        'stok',
        'stok_minimum',
        'tanggal_kadaluarsa',
        'jenis',
    ];

    protected $casts = [
        'tanggal_kadaluarsa' => 'date',
    ];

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

    /**
     * Status otomatis bahan baku:
     * - Kedaluwarsa
     * - Mendekati EXP (30 hari)
     * - Menipis
     * - Aman
     */
    public function getStatusAttribute(): string
    {
        // Periksa tanggal kedaluwarsa terlebih dahulu
        if ($this->tanggal_kadaluarsa) {
            $today = now()->startOfDay();
            $tanggalExp = $this->tanggal_kadaluarsa->copy()->startOfDay();

            if ($tanggalExp->lt($today)) {
                return 'Kedaluwarsa';
            }

            if ($tanggalExp->lte($today->copy()->addDays(30))) {
                return 'Mendekati EXP';
            }
        }

        // Jika tidak bermasalah dengan tanggal EXP,
        // periksa jumlah stok
        if ($this->is_low_stock) {
            return 'Menipis';
        }

        return 'Aman';
    }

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
        return rtrim(
            rtrim(number_format((float) $nilai, 2, ',', '.'), '0'),
            ','
        );
    }
}
