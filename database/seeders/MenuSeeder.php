<?php

namespace Database\Seeders;

use App\Models\BahanBaku;
use App\Models\Menu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'nama' => 'Martabak Manis Coklat Keju',
                'harga' => 35000,
                'is_available' => true,
                'resep' => [
                    'Tepung Terigu' => 0.15,
                    'Telur' => 0.05,
                    'Coklat Meses' => 0.05,
                ],
            ],
            [
                'nama' => 'Martabak Manis Kacang Coklat',
                'harga' => 32000,
                'is_available' => true,
                'resep' => [
                    'Tepung Terigu' => 0.15,
                    'Telur' => 0.05,
                    'Coklat Meses' => 0.04,
                ],
            ],
            [
                'nama' => 'Martabak Telur Spesial',
                'harga' => 38000,
                'is_available' => true,
                'resep' => [
                    'Tepung Terigu' => 0.12,
                    'Telur' => 0.10,
                ],
            ],
            [
                'nama' => 'Martabak Manis Pandan Susu',
                'harga' => 30000,
                'is_available' => true,
                'resep' => [
                    'Tepung Terigu' => 0.15,
                    'Telur' => 0.05,
                ],
            ],
        ];

        $hasBahanTable = Schema::hasTable('bahan_bakus');
        $hasPivotTable = Schema::hasTable('bahan_baku_menu') || Schema::hasTable('menu_bahan_baku');

        foreach ($menus as $item) {
            $menu = Menu::updateOrCreate(
                ['nama' => $item['nama']],
                [
                    'harga' => $item['harga'],
                    'is_available' => $item['is_available'],
                ]
            );

            if ($hasBahanTable && $hasPivotTable && method_exists($menu, 'bahanBakus')) {
                $syncData = [];

                foreach ($item['resep'] as $namaBahan => $jumlahPakai) {
                    $bahan = BahanBaku::where('nama', $namaBahan)->first();
                    if ($bahan) {
                        $syncData[$bahan->id] = ['jumlah_pakai' => $jumlahPakai];
                    }
                }

                if (!empty($syncData)) {
                    $menu->bahanBakus()->syncWithoutDetaching($syncData);
                }
            }
        }
    }
}