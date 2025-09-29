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
        Schema::create('uts', function (Blueprint $table) {
            $table->id('Uts_Id'); // Primary key dengan nama kustom
            $table->string('nama_matkul'); // Kolom untuk nama mata kuliah
            $table->integer('jumlah_sks'); // Kolom untuk jumlah SKS
            $table->text('keterangan')->nullable(); // Kolom keterangan, boleh kosong
            $table->timestamps(); // Otomatis membuat kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uts');
    }
};
