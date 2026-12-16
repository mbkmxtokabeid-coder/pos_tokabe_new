<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penjualan_tokabe', function (Blueprint $table) {
            if (!Schema::hasColumn('penjualan_tokabe', 'is_telkomsel')) {
                $table->boolean('is_telkomsel')->default(false)->after('is_custom');
            }
            if (!Schema::hasColumn('penjualan_tokabe', 'no_po')) {
                $table->string('no_po', 100)->nullable()->after('no_faktur_pajak');
            }
            if (!Schema::hasColumn('penjualan_tokabe', 'no_bast')) {
                $table->string('no_bast', 100)->nullable()->after('no_po');
            }
            if (!Schema::hasColumn('penjualan_tokabe', 'reference_buyer')) {
                $table->string('reference_buyer', 191)->nullable()->after('no_bast');
            }
            if (!Schema::hasColumn('penjualan_tokabe', 'bill_to_address')) {
                $table->text('bill_to_address')->nullable()->after('reference_buyer');
            }
        });
    }

    public function down(): void
    {
        Schema::table('penjualan_tokabe', function (Blueprint $table) {
            $cols = [];
            foreach (['is_telkomsel', 'no_po', 'no_bast', 'reference_buyer', 'bill_to_address'] as $col) {
                if (Schema::hasColumn('penjualan_tokabe', $col)) {
                    $cols[] = $col;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
