<?php

namespace App\Services;

use App\Models\Menu;

class MenuAvailabilityService
{
    public function refresh(): void
    {
        $menus = Menu::with('bahanBakus')->get();

        foreach ($menus as $menu) {
            // Menu harus memiliki resep.
            $tersedia = $menu->bahanBakus->isNotEmpty();

            // Semua bahan harus memiliki stok lebih dari 0.
            if ($tersedia) {
                foreach ($menu->bahanBakus as $bahan) {
                    if ((float) $bahan->stok <= 0) {
                        $tersedia = false;
                        break;
                    }
                }
            }

            $menu->update([
                'tersedia' => $tersedia,
            ]);
        }
    }
}