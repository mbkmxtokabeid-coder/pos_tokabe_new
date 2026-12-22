<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('invoice_bulk_requests')) {
            Schema::create('invoice_bulk_requests', function (Blueprint $table) {
                $table->id();
                $table->string('token', 64)->unique();
                $table->string('action_type', 30); // edit, pelunasan, batal, hapus
                $table->json('invoice_ids');
                $table->text('reason')->nullable();
                $table->string('status', 20)->default('pending'); // pending, approved, rejected
                $table->unsignedBigInteger('requested_by')->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_bulk_requests');
    }
};
