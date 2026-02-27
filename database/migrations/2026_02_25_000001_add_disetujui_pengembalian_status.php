<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Modify status enum to add 'disetujui_pengembalian'
            $table->enum('status', ['ditinjau', 'setuju', 'tolak', 'dipinjam', 'menunggu_pengembalian', 'disetujui_pengembalian', 'kembali', 'terlambat'])
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            // Revert to previous enum
            $table->enum('status', ['ditinjau', 'setuju', 'tolak', 'dipinjam', 'menunggu_pengembalian', 'kembali', 'terlambat'])
                ->change();
        });
    }
};
