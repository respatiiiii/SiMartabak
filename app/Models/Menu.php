<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['nama', 'harga', 'is_available'];

    public function bahanBakus()
    {
        return $this->belongsToMany(BahanBaku::class, 'menu_bahan_baku')
            ->withPivot('jumlah_pakai')
            ->withTimestamps();
    }
}