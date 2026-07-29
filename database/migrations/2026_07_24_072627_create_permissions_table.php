<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // contoh: 'items.create'
            $table->string('label'); // contoh: 'Tambah Barang'
            $table->string('group'); // contoh: 'Barang', 'Kategori', 'Transaksi', 'Laporan'
            $table->boolean('staff_allowed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
