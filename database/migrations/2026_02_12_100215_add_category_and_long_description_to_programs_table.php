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
        Schema::table('programs', function (Blueprint $table) {
            $table->enum('kategori', ['Pendidikan', 'Layanan Ekstrakurikuler', 'Layanan Bimbingan', 'Layanan Umum'])->after('description');
            $table->text('deskripsi_panjang')->after('kategori');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'deskripsi_panjang']);
        });
    }
};
