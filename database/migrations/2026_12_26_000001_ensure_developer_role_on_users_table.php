<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users') || !Schema::hasColumn('users', 'role')) {
            return;
        }

        $driver = DB::getDriverName();
        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $column = DB::selectOne("SHOW COLUMNS FROM `users` WHERE Field = 'role'");
            $type = strtolower((string) ($column->Type ?? ''));

            // Aman untuk ENUM maupun VARCHAR: pastikan kolom role dapat menampung 'Developer'
            if (str_starts_with($type, 'enum(')) {
                DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` VARCHAR(50) NOT NULL DEFAULT 'Admin'");
            } elseif (preg_match('/varchar\((\d+)\)/', $type, $m) && (int) $m[1] < 50) {
                DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` VARCHAR(50) NOT NULL DEFAULT 'Admin'");
            }
        }
    }

    public function down(): void
    {
        // Tidak mengubah balik tipe kolom agar data role 'Developer' tidak hilang
    }
};
