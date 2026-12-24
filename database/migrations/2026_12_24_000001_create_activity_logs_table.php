<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('user_name', 150)->index();
                $table->string('user_role', 50)->nullable()->index();
                $table->string('method', 10)->default('GET');
                $table->string('action', 40)->index();
                $table->string('module', 80)->index();
                $table->string('description', 500);
                $table->string('route_name', 150)->nullable();
                $table->string('url', 500);
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent', 255)->nullable();
                $table->unsignedSmallInteger('status_code')->nullable();
                $table->timestamp('created_at')->useCurrent()->index();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
