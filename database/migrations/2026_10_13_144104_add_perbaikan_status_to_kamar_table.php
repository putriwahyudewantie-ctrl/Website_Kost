
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE kamar
            MODIFY COLUMN status
            ENUM('tersedia', 'terisi', 'perbaikan')
            DEFAULT 'tersedia'
        ");
    }

    public function down(): void
    {
        if (DB::table('kamar')
            ->where('status', 'perbaikan')
            ->exists()) {
            throw new \RuntimeException(
                'Ubah status kamar perbaikan sebelum rollback.'
            );
        }

        DB::statement("
            ALTER TABLE kamar
            MODIFY COLUMN status
            ENUM('tersedia', 'terisi')
            DEFAULT 'tersedia'
        ");
    }
};
