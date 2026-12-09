<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agenda_hses', function (Blueprint $table) {
            $table->id();

            $table->string('nama_kegiatan');
            $table->string('divisi');
            $table->string('petugas_1');
            $table->string('petugas_2')->nullable();

            $table->date('tanggal');
            $table->time('waktu');

            $table->string('lokasi');
            $table->string('status')->default('Terjadwal');
            $table->text('deskripsi')->nullable();

            $table->timestamps();

            $table->index('tanggal');
            $table->index('status');
            $table->index('lokasi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda_hses');
    }
};
