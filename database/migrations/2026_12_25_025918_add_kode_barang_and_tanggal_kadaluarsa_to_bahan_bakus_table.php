
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bahan_bakus', function (Blueprint $table) {
            $table->string('kode_barang', 30)->nullable()->after('id');
            $table->date('tanggal_kadaluarsa')->nullable()->after('stok_minimum');
        });

        $counter = 1;

        DB::table('bahan_bakus')
            ->orderBy('id')
            ->chunkById(100, function ($bahans) use (&$counter) {
                foreach ($bahans as $bahan) {
                    DB::table('bahan_bakus')
                        ->where('id', $bahan->id)
                        ->update([
                            'kode_barang' => 'BB-' . str_pad(
                                $counter,
                                4,
                                '0',
                                STR_PAD_LEFT
                            ),
                        ]);

                    $counter++;
                }
            });

        Schema::table('bahan_bakus', function (Blueprint $table) {
            $table->unique('kode_barang');
        });
    }

    public function down(): void
    {
        Schema::table('bahan_bakus', function (Blueprint $table) {
            $table->dropUnique(['kode_barang']);
            $table->dropColumn([
                'kode_barang',
                'tanggal_kadaluarsa',
            ]);
        });
    }
};
