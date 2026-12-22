<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spl', function (Blueprint $table) {
            if (!Schema::hasColumn('spl', 'status')) {
                $table->string('status', 20)->default('Aktif')->after('created_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('spl', function (Blueprint $table) {
            if (Schema::hasColumn('spl', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
