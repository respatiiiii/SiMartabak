<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bahan_bakus', function (Blueprint $table) {
            $table->string('jenis', 20)->default('pendukung');
        });

        DB::table('bahan_bakus')
            ->whereIn('nama', ['Tepung terigu', 'Telur', 'Margarin'])
            ->update(['jenis' => 'utama']);
    }

    public function down(): void
    {
        Schema::table('bahan_bakus', function (Blueprint $table) {
            $table->dropColumn('jenis');
        });
    }
};