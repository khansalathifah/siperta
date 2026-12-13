<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('mata_kuliah')) {
            DB::statement('ALTER TABLE mata_kuliah MODIFY COLUMN nama VARCHAR(255) NOT NULL');
            if (Schema::hasColumn('mata_kuliah', 'semester')) {
                DB::statement('ALTER TABLE mata_kuliah MODIFY COLUMN semester TINYINT NOT NULL DEFAULT 1');
            } else {
                DB::statement('ALTER TABLE mata_kuliah ADD COLUMN semester TINYINT NOT NULL DEFAULT 1 AFTER nama');
            }
            if (!Schema::hasColumn('mata_kuliah', 'sks')) {
                DB::statement('ALTER TABLE mata_kuliah ADD COLUMN sks INT NULL AFTER nama');
            }
        }
    }

    public function down(): void
    {
        // Pertahankan kolom eksisting agar aman
    }
};
