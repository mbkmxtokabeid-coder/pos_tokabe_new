<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('rekening')) {
            return;
        }

        $exists = DB::table('rekening')
            ->where('nomor_rekening', '1050009589999')
            ->exists();

        if (!$exists) {
            DB::table('rekening')->insert([
                'nama_bank'      => 'Bank Mandiri',
                'atas_nama'      => 'PT. Total Karya Berkah',
                'nomor_rekening' => '1050009589999',
                'keterangan'     => 'Rekening Pembayaran Invoice Telkomsel',
                'status'         => 'Aktif',
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('rekening')) {
            DB::table('rekening')
                ->where('nomor_rekening', '1050009589999')
                ->where('keterangan', 'Rekening Pembayaran Invoice Telkomsel')
                ->delete();
        }
    }
};
