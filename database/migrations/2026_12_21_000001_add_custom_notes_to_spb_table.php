<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('spb')) {
            return;
        }

        Schema::table('spb', function (Blueprint $table) {
            if (!Schema::hasColumn('spb', 'catatan_penerimaan')) {
                $table->text('catatan_penerimaan')->nullable()->after('nama_penandatangan');
            }
            if (!Schema::hasColumn('spb', 'nama_penerima')) {
                $table->string('nama_penerima', 255)->nullable()->after('catatan_penerimaan');
            }
            if (!Schema::hasColumn('spb', 'label_penerima')) {
                $table->string('label_penerima', 255)->nullable()->after('nama_penerima');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('spb')) {
            return;
        }

        Schema::table('spb', function (Blueprint $table) {
            foreach (['label_penerima', 'nama_penerima', 'catatan_penerimaan'] as $col) {
                if (Schema::hasColumn('spb', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
