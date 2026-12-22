<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('spl')) {
            Schema::create('spl', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_spl', 120);
                $table->date('tanggal');
                $table->string('hal', 255);
                $table->text('kepada_yth');
                $table->longText('isi_surat');
                $table->unsignedBigInteger('penandatangan_id')->nullable();
                $table->string('nama_penandatangan', 255)->nullable();
                $table->string('jabatan_penandatangan', 255)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('spl');
    }
};
