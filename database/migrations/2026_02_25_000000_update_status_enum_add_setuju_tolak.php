<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Add 'setuju' and 'tolak' to the status enum
        DB::statement("ALTER TABLE `peminjaman` MODIFY `status` ENUM('ditinjau','setuju','tolak','dipinjam','terlambat','kembali') NOT NULL DEFAULT 'ditinjau'");
    }

    public function down(): void
    {
        // Revert back to previous enum (without 'setuju' and 'tolak')
        DB::statement("ALTER TABLE `peminjaman` MODIFY `status` ENUM('ditinjau','dipinjam','terlambat','kembali') NOT NULL DEFAULT 'ditinjau'");
    }
};
