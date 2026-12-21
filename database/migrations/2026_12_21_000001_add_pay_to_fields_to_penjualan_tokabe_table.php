<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penjualan_tokabe', function (Blueprint $table) {
            if (!Schema::hasColumn('penjualan_tokabe', 'pay_to_name')) {
                $table->string('pay_to_name', 255)->nullable()->after('bill_to_address');
            }
            if (!Schema::hasColumn('penjualan_tokabe', 'pay_to_address')) {
                $table->text('pay_to_address')->nullable()->after('pay_to_name');
            }
            if (!Schema::hasColumn('penjualan_tokabe', 'pay_to_email')) {
                $table->string('pay_to_email', 191)->nullable()->after('pay_to_address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('penjualan_tokabe', function (Blueprint $table) {
            $cols = [];
            foreach (['pay_to_name', 'pay_to_address', 'pay_to_email'] as $col) {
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
