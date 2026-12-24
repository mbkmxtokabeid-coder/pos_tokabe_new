<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah kolom role dari ENUM menjadi VARCHAR(50) agar mendukung role 'Developer' tanpa merusak data lama
        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` VARCHAR(50) NOT NULL DEFAULT 'Admin'");

        $exists = DB::table('users')->where('email', 'developer@gmail.com')->exists();
        if (!$exists) {
            DB::table('users')->insert([
                'nama'              => 'Developer',
                'email'             => 'developer@gmail.com',
                'password'          => Hash::make('developertkb'),
                'nomor_telepon'     => '-',
                'status'            => 'Aktif',
                'role'              => 'Developer',
                'is_invoice_signer' => 0,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);
        } else {
            DB::table('users')->where('email', 'developer@gmail.com')->update([
                'password' => Hash::make('developertkb'),
                'role'     => 'Developer',
                'status'   => 'Aktif',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('users')->where('email', 'developer@gmail.com')->delete();
    }
};
