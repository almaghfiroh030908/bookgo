<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop the global unique constraint on kode_peminjaman
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropUnique(['kode_peminjaman']);
        });

        // Add nullable constraint if not already exists
        // Kode bisa NULL jika status adalah tolak/kembali
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate the unique constraint  
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->unique('kode_peminjaman');
        });
    }
};
