<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patroli_k3lh', function (Blueprint $table) {
            $table->id();

            $table->string('nomor_dokumen')->nullable();
            $table->date('tanggal_pemeriksaan')->nullable();
            $table->string('nama_petugas')->nullable();
            $table->string('lokasi_patroli')->nullable();
            $table->string('bagian_vendor')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patroli_k3lh');
    }
};
