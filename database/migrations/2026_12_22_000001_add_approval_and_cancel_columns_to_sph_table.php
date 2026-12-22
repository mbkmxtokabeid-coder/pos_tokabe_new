<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sph')) {
            Schema::table('sph', function (Blueprint $table) {
                if (!Schema::hasColumn('sph', 'status')) {
                    $table->string('status', 20)->default('Aktif')->after('jabatan_penandatangan');
                }
                if (!Schema::hasColumn('sph', 'approval')) {
                    $table->string('approval', 20)->default('Lock')->after('status');
                }
                if (!Schema::hasColumn('sph', 'request_type')) {
                    $table->string('request_type', 20)->nullable()->after('approval');
                }
                if (!Schema::hasColumn('sph', 'request_status')) {
                    $table->string('request_status', 20)->nullable()->after('request_type');
                }
                if (!Schema::hasColumn('sph', 'request_reason')) {
                    $table->text('request_reason')->nullable()->after('request_status');
                }
                if (!Schema::hasColumn('sph', 'requested_by')) {
                    $table->unsignedBigInteger('requested_by')->nullable()->after('request_reason');
                }
                if (!Schema::hasColumn('sph', 'requested_at')) {
                    $table->timestamp('requested_at')->nullable()->after('requested_by');
                }
                if (!Schema::hasColumn('sph', 'approved_by')) {
                    $table->unsignedBigInteger('approved_by')->nullable()->after('requested_at');
                }
                if (!Schema::hasColumn('sph', 'approved_at')) {
                    $table->timestamp('approved_at')->nullable()->after('approved_by');
                }
                if (!Schema::hasColumn('sph', 'alasan_batal')) {
                    $table->text('alasan_batal')->nullable()->after('approved_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sph')) {
            Schema::table('sph', function (Blueprint $table) {
                $cols = [
                    'status', 'approval', 'request_type', 'request_status',
                    'request_reason', 'requested_by', 'requested_at',
                    'approved_by', 'approved_at', 'alasan_batal',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('sph', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
