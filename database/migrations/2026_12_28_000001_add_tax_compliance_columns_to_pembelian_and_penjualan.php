<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pembelian')) {
            Schema::table('pembelian', function (Blueprint $table) {
                if (!Schema::hasColumn('pembelian', 'no_faktur_pajak')) {
                    $table->string('no_faktur_pajak', 100)->nullable()->after('ppn_nominal');
                }
                if (!Schema::hasColumn('pembelian', 'tgl_faktur_pajak')) {
                    $table->date('tgl_faktur_pajak')->nullable()->after('no_faktur_pajak');
                }
                if (!Schema::hasColumn('pembelian', 'kode_faktur_pajak')) {
                    $table->string('kode_faktur_pajak', 10)->nullable()->default('04')->after('tgl_faktur_pajak');
                }
                if (!Schema::hasColumn('pembelian', 'is_ppn_kredit')) {
                    $table->boolean('is_ppn_kredit')->default(true)->after('kode_faktur_pajak');
                }
            });
        }

        if (Schema::hasTable('penjualan_tokabe')) {
            Schema::table('penjualan_tokabe', function (Blueprint $table) {
                if (!Schema::hasColumn('penjualan_tokabe', 'no_bukti_potong_pph')) {
                    $table->string('no_bukti_potong_pph', 100)->nullable()->after('no_faktur_pajak');
                }
            });
        }

        if (Schema::hasTable('vendor')) {
            Schema::table('vendor', function (Blueprint $table) {
                if (!Schema::hasColumn('vendor', 'npwp')) {
                    $table->string('npwp', 50)->nullable();
                }
                if (!Schema::hasColumn('vendor', 'is_pkp')) {
                    $table->boolean('is_pkp')->default(false);
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pembelian')) {
            Schema::table('pembelian', function (Blueprint $table) {
                foreach (['no_faktur_pajak', 'tgl_faktur_pajak', 'kode_faktur_pajak', 'is_ppn_kredit'] as $col) {
                    if (Schema::hasColumn('pembelian', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('penjualan_tokabe') && Schema::hasColumn('penjualan_tokabe', 'no_bukti_potong_pph')) {
            Schema::table('penjualan_tokabe', function (Blueprint $table) {
                $table->dropColumn('no_bukti_potong_pph');
            });
        }

        if (Schema::hasTable('vendor')) {
            Schema::table('vendor', function (Blueprint $table) {
                foreach (['npwp', 'is_pkp'] as $col) {
                    if (Schema::hasColumn('vendor', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
