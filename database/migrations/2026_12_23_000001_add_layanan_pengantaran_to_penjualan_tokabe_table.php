<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penjualan_tokabe', function (Blueprint $table) {
            if (!Schema::hasColumn('penjualan_tokabe', 'layanan')) {
                $table->string('layanan', 30)->default('Reguler')->after('tgl_selesai');
            }
            if (!Schema::hasColumn('penjualan_tokabe', 'biaya_express')) {
                $table->unsignedBigInteger('biaya_express')->default(0)->after('layanan');
            }
            if (!Schema::hasColumn('penjualan_tokabe', 'pengantaran')) {
                $table->string('pengantaran', 30)->default('Ambil di Tempat')->after('biaya_express');
            }
            if (!Schema::hasColumn('penjualan_tokabe', 'ongkir')) {
                $table->unsignedBigInteger('ongkir')->default(0)->after('pengantaran');
            }
            if (!Schema::hasColumn('penjualan_tokabe', 'alamat_pengiriman')) {
                $table->text('alamat_pengiriman')->nullable()->after('ongkir');
            }
        });
    }

    public function down(): void
    {
        Schema::table('penjualan_tokabe', function (Blueprint $table) {
            $cols = array_filter(
                ['layanan', 'biaya_express', 'pengantaran', 'ongkir', 'alamat_pengiriman'],
                fn ($col) => Schema::hasColumn('penjualan_tokabe', $col)
            );
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
