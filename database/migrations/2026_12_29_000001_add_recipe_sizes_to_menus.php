<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $table->decimal('harga_besar', 12, 2)->default(0);
            $table->decimal('harga_sedang', 12, 2)->default(0);
        });

        Schema::table('menu_bahan_baku', function (Blueprint $table) {
            $table->decimal('jumlah_pakai_besar', 12, 2)->default(0);
            $table->decimal('jumlah_pakai_sedang', 12, 2)->default(0);
        });

        // Menyalin data harga lama agar tidak hilang.
        DB::table('menus')->update([
            'harga_besar' => DB::raw('harga'),
            'harga_sedang' => DB::raw('harga'),
        ]);

        // Menyalin resep lama sebagai resep awal kedua ukuran.
        DB::table('menu_bahan_baku')->update([
            'jumlah_pakai_besar' => DB::raw('jumlah_pakai'),
            'jumlah_pakai_sedang' => DB::raw('jumlah_pakai'),
        ]);
    }

    public function down(): void
    {
        Schema::table('menu_bahan_baku', function (Blueprint $table) {
            $table->dropColumn([
                'jumlah_pakai_besar',
                'jumlah_pakai_sedang'
            ]);
        });

        Schema::table('menus', function (Blueprint $table) {
            $table->dropColumn([
                'harga_besar',
                'harga_sedang'
            ]);
        });
    }
};