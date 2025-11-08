<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pengaduan')->unique(); // WFC001 
            $table->string('nama_pelanggan');
            $table->string('email_pelanggan');
            $table->string('nomor_kontak');
            $table->text('deskripsi_pengaduan');
            $table->enum('status', ['terbuka', 'dalam_proses', 'terselesaikan', 'ditolak'])->default('terbuka');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
