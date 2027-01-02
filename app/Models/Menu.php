<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nama',
        'harga',
        'harga_besar',
        'harga_sedang',
        'is_available'
    ];

    public function bahanBakus()
    {
        return $this->belongsToMany(BahanBaku::class, 'menu_bahan_baku')
            ->withPivot(
                'jumlah_pakai',
                'jumlah_pakai_besar',
                'jumlah_pakai_sedang'
            )
            ->withTimestamps();
    }
}