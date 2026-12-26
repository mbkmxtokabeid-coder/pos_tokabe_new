<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('spt_masa_bukti_potong')) {
            return;
        }

        Schema::create('spt_masa_bukti_potong', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spt_masa_id')->constrained('spt_masa')->cascadeOnDelete();
            $table->string('nomor_bpu', 100)->index();
            $table->string('nama_lawan_transaksi', 255)->nullable();
            $table->string('npwp_lawan', 50)->nullable();
            $table->bigInteger('dpp')->default(0);
            $table->bigInteger('nominal_pph')->default(0);
            $table->string('file_path', 255)->nullable();
            $table->string('original_name', 255)->nullable();
            $table->string('keterangan', 255)->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['spt_masa_id', 'nomor_bpu'], 'spt_masa_bpu_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spt_masa_bukti_potong');
    }
};
