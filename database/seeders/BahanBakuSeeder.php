<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use Illuminate\Database\Seeder;

class BahanBakuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Tepung terigu', 'kg', 4, 10],
            ['Telur', 'tray', 2, 4],
            ['Coklat meses', 'kg', 1, 3],
            ['Keju parut', 'kg', 8, 3],
            ['Margarin', 'kg', 12, 5],
        ];

        foreach ($data as [$nama, $satuan, $stok, $min]) {
            BahanBaku::updateOrCreate(
                ['nama' => $nama],
                ['satuan' => $satuan, 'stok' => $stok, 'stok_minimum' => $min]
            );
        }
    }
}