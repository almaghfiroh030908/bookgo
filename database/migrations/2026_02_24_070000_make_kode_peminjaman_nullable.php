<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Use raw statement to avoid requiring the doctrine/dbal dependency for column changes
        DB::statement("ALTER TABLE `peminjaman` MODIFY `kode_peminjaman` varchar(255) NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `peminjaman` MODIFY `kode_peminjaman` varchar(255) NOT NULL");
    }
};
