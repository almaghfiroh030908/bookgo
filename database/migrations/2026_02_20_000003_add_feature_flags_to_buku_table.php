<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->boolean('is_populer')->default(false)->after('cover');
            $table->boolean('is_rekomendasi')->default(false)->after('is_populer');
        });
    }

    public function down()
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn(['is_populer', 'is_rekomendasi']);
        });
    }
};
