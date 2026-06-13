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
    Schema::create('employees', function (Blueprint $table) {
        // Mengubah ID utama menjadi integer biasa + auto increment
        $table->integer('id')->autoIncrement();
        $table->string('nama');
        $table->string('divisi');

        // Kolom krusial untuk Service Jiji (default jatah awal 12 hari)
        $table->integer('sisa_jatah_cuti')->default(12);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('karyawan');
    }
};
