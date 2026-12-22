<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spl', function (Blueprint $table) {
            if (!Schema::hasColumn('spl', 'approval')) {
                $table->string('approval', 20)->default('Lock')->after('created_by');
            }
            if (!Schema::hasColumn('spl', 'request_type')) {
                $table->string('request_type', 20)->nullable()->after('approval'); // 'edit' or 'delete'
            }
            if (!Schema::hasColumn('spl', 'request_reason')) {
                $table->text('request_reason')->nullable()->after('request_type');
            }
            if (!Schema::hasColumn('spl', 'request_status')) {
                $table->string('request_status', 20)->nullable()->after('request_reason'); // 'pending', 'approved', 'rejected'
            }
            if (!Schema::hasColumn('spl', 'requested_by')) {
                $table->unsignedBigInteger('requested_by')->nullable()->after('request_status');
            }
            if (!Schema::hasColumn('spl', 'requested_at')) {
                $table->timestamp('requested_at')->nullable()->after('requested_by');
            }
            if (!Schema::hasColumn('spl', 'approved_by')) {
                $table->unsignedBigInteger('approved_by')->nullable()->after('requested_at');
            }
            if (!Schema::hasColumn('spl', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('spl', function (Blueprint $table) {
            $cols = [];
            foreach (['approval', 'request_type', 'request_reason', 'request_status', 'requested_by', 'requested_at', 'approved_by', 'approved_at'] as $col) {
                if (Schema::hasColumn('spl', $col)) {
                    $cols[] = $col;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
