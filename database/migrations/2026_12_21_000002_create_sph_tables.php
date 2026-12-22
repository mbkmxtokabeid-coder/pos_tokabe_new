<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('sph')) {
            Schema::create('sph', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_sph', 120);
                $table->date('tanggal_sph');
                $table->string('kota', 100)->default('Medan');
                $table->string('lampiran', 120)->nullable()->default('1 (Satu) Hal');
                $table->string('perihal', 255)->default('Penawaran Harga');
                $table->string('tujuan_instansi', 255);
                $table->string('tujuan_nama', 255)->nullable();
                $table->string('tujuan_lokasi', 255)->nullable()->default('Ditempat.');
                $table->text('pembuka')->nullable();
                $table->text('catatan')->nullable();
                $table->text('penutup')->nullable();
                $table->string('nama_penandatangan', 150)->nullable()->default('Yusni Kurniasih');
                $table->string('jabatan_penandatangan', 150)->nullable()->default('Direktur');
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('sph_items')) {
            Schema::create('sph_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sph_id');
                $table->string('uraian_pekerjaan', 255);
                $table->text('spesifikasi')->nullable();
                $table->string('qty_order', 100)->nullable();
                $table->bigInteger('harga_satuan')->default(0);
                $table->integer('urutan')->default(1);
                $table->timestamps();

                $table->foreign('sph_id')->references('id')->on('sph')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('sph_images')) {
            Schema::create('sph_images', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('sph_id');
                $table->string('image_path', 500);
                $table->string('caption', 255)->nullable();
                $table->integer('urutan')->default(1);
                $table->timestamps();

                $table->foreign('sph_id')->references('id')->on('sph')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sph_images');
        Schema::dropIfExists('sph_items');
        Schema::dropIfExists('sph');
    }
};
