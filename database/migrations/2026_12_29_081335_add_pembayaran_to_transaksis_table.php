<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->string('metode_pembayaran', 20)->nullable()->after('total_bayar');
            $table->string('status_pembayaran', 20)->default('belum_bayar')->after('metode_pembayaran');
            $table->decimal('uang_diterima', 12, 2)->nullable()->after('status_pembayaran');
            $table->decimal('kembalian', 12, 2)->default(0)->after('uang_diterima');
            $table->string('midtrans_order_id')->nullable()->unique()->after('kembalian');
            $table->string('snap_token')->nullable()->after('midtrans_order_id');
            $table->timestamp('paid_at')->nullable()->after('snap_token');
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pembayaran',
                'status_pembayaran',
                'uang_diterima',
                'kembalian',
                'midtrans_order_id',
                'snap_token',
                'paid_at',
            ]);
        });
    }
};