<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Add 'ditinjau' to the status enum and set default to 'ditinjau'
        DB::statement("ALTER TABLE `peminjaman` MODIFY `status` ENUM('ditinjau','dipinjam','terlambat','kembali') NOT NULL DEFAULT 'ditinjau'");
    }

    public function down(): void
    {
        // Revert back to previous enum (without 'ditinjau') and default 'dipinjam'
        DB::statement("ALTER TABLE `peminjaman` MODIFY `status` ENUM('dipinjam','terlambat','kembali') NOT NULL DEFAULT 'dipinjam'");
    }
};
