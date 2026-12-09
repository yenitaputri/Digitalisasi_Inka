<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patroli_inspeksis', function (Blueprint $table) {
            $table->string('nomor_pemeriksaan')->nullable();
            $table->date('tanggal_pemeriksaan')->nullable();
            $table->string('lokasi_patroli')->nullable();
            $table->string('divisi')->nullable();
            $table->string('nama_inspektor')->nullable();
            $table->string('nama_mengetahui')->nullable();
            $table->string('jabatan_mengetahui')->nullable();
            $table->longText('ttd_inspektor')->nullable();
            $table->longText('ttd_mengetahui')->nullable();
            $table->decimal('total_nilai', 8, 2)->default(0);
            $table->string('status')->default('Draft');
        });
    }

    public function down(): void
    {
        Schema::table('patroli_inspeksis', function (Blueprint $table) {
            $table->dropColumn([
                'nomor_pemeriksaan',
                'tanggal_pemeriksaan',
                'lokasi_patroli',
                'divisi',
                'nama_inspektor',
                'nama_mengetahui',
                'jabatan_mengetahui',
                'ttd_inspektor',
                'ttd_mengetahui',
                'total_nilai',
                'status',
            ]);
        });
    }
};
