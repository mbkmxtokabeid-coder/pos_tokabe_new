<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('spt_masa')) {
            Schema::table('spt_masa', function (Blueprint $table) {
                if (!Schema::hasColumn('spt_masa', 'request_type')) {
                    $table->string('request_type', 20)->nullable()->after('approved_at');
                }
                if (!Schema::hasColumn('spt_masa', 'request_status')) {
                    $table->string('request_status', 20)->nullable()->after('request_type');
                }
                if (!Schema::hasColumn('spt_masa', 'request_reason')) {
                    $table->text('request_reason')->nullable()->after('request_status');
                }
                if (!Schema::hasColumn('spt_masa', 'requested_by')) {
                    $table->unsignedBigInteger('requested_by')->nullable()->after('request_reason');
                }
                if (!Schema::hasColumn('spt_masa', 'requested_at')) {
                    $table->timestamp('requested_at')->nullable()->after('requested_by');
                }
                if (!Schema::hasColumn('spt_masa', 'approved_by')) {
                    $table->unsignedBigInteger('approved_by')->nullable()->after('requested_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('spt_masa')) {
            Schema::table('spt_masa', function (Blueprint $table) {
                $cols = [
                    'request_type', 'request_status', 'request_reason',
                    'requested_by', 'requested_at', 'approved_by',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('spt_masa', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
