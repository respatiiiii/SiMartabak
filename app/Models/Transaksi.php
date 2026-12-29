<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'kode_transaksi',
        'user_id',
        'tanggal',
        'total_bayar',
        'status',
        'alasan_batal',
        'metode_pembayaran',
        'status_pembayaran',
        'uang_diterima',
        'kembalian',
        'midtrans_order_id',
        'snap_token',
        'paid_at',
    ];

    protected $casts = [
    'uang_diterima' => 'decimal:2',
    'kembalian' => 'decimal:2',
    'paid_at' => 'datetime',
];

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
