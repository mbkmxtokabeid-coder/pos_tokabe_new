<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb'], true)) {
            return;
        }

        $dbName = DB::getDatabaseName();

        // 1. Jadikan kolom `anggaran` pada tabel `pembelian` nullable & ON DELETE SET NULL
        if (Schema::hasTable('pembelian') && Schema::hasColumn('pembelian', 'anggaran')) {
            $fks = DB::select("
                SELECT CONSTRAINT_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = ?
                  AND TABLE_NAME = 'pembelian'
                  AND COLUMN_NAME = 'anggaran'
                  AND REFERENCED_TABLE_NAME IS NOT NULL
            ", [$dbName]);

            foreach ($fks as $fk) {
                DB::statement("ALTER TABLE `pembelian` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
            }

            DB::statement("ALTER TABLE `pembelian` MODIFY COLUMN `anggaran` BIGINT UNSIGNED NULL");

            if (Schema::hasTable('budget')) {
                DB::statement("
                    ALTER TABLE `pembelian`
                    ADD CONSTRAINT `pembelian_anggaran_foreign`
                    FOREIGN KEY (`anggaran`) REFERENCES `budget`(`id`)
                    ON UPDATE CASCADE ON DELETE SET NULL
                ");
            }
        }

        // 2. Jadikan kolom `anggaran_id` pada tabel `pembelian_pembayaran` nullable & ON DELETE SET NULL
        if (Schema::hasTable('pembelian_pembayaran') && Schema::hasColumn('pembelian_pembayaran', 'anggaran_id')) {
            $fks = DB::select("
                SELECT CONSTRAINT_NAME
                FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = ?
                  AND TABLE_NAME = 'pembelian_pembayaran'
                  AND COLUMN_NAME = 'anggaran_id'
                  AND REFERENCED_TABLE_NAME IS NOT NULL
            ", [$dbName]);

            foreach ($fks as $fk) {
                DB::statement("ALTER TABLE `pembelian_pembayaran` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`");
            }

            DB::statement("ALTER TABLE `pembelian_pembayaran` MODIFY COLUMN `anggaran_id` BIGINT UNSIGNED NULL");

            if (Schema::hasTable('budget')) {
                DB::statement("
                    ALTER TABLE `pembelian_pembayaran`
                    ADD CONSTRAINT `pembelian_pembayaran_anggaran_id_foreign`
                    FOREIGN KEY (`anggaran_id`) REFERENCES `budget`(`id`)
                    ON UPDATE CASCADE ON DELETE SET NULL
                ");
            }
        }
    }

    public function down(): void
    {
        // Tidak memaksa kembali NOT NULL agar data pembelian tanpa anggaran tetap aman
    }
};
