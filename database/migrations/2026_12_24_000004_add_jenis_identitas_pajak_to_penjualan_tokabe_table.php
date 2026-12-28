<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('penjualan_tokabe', 'jenis_identitas_pajak')) {
            Schema::table('penjualan_tokabe', function (Blueprint $table) {
                $table->string('jenis_identitas_pajak', 20)->nullable()->default('NPWP')->after('npwp');
            });

            DB::table('penjualan_tokabe')
                ->where(function ($q) {
                    $q->whereNull('npwp')->orWhere('npwp', '');
                })
                ->update(['jenis_identitas_pajak' => 'Non-PKP']);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('penjualan_tokabe', 'jenis_identitas_pajak')) {
            Schema::table('penjualan_tokabe', function (Blueprint $table) {
                $table->dropColumn('jenis_identitas_pajak');
            });
        }
    }
};
