<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel utama 5R Perkantoran
        Schema::create('patroli_perkantoran', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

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

            $table->timestamps();
        });

        // Detail checklist 5R Perkantoran
        Schema::create('patroli_perkantoran_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patroli_perkantoran_id')
                ->constrained('patroli_perkantoran')
                ->cascadeOnDelete();

            $table->foreignId('checklist_item_id')
                ->nullable()
                ->constrained('patroli_checklist_items')
                ->nullOnDelete();

            $table->string('kelompok')->nullable();
            $table->string('nomor')->nullable();
            $table->text('pertanyaan')->nullable();
            $table->string('nilai')->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique(
                ['patroli_perkantoran_id', 'checklist_item_id'],
                'perkantoran_checklist_unique'
            );
        });

        // Tabel utama 5R Workshop/Gudang
        Schema::create('patroli_workshop', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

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

            $table->timestamps();
        });

        // Detail checklist 5R Workshop/Gudang
        Schema::create('patroli_workshop_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patroli_workshop_id')
                ->constrained('patroli_workshop')
                ->cascadeOnDelete();

            $table->foreignId('checklist_item_id')
                ->nullable()
                ->constrained('patroli_checklist_items')
                ->nullOnDelete();

            $table->string('kelompok')->nullable();
            $table->string('nomor')->nullable();
            $table->text('pertanyaan')->nullable();
            $table->string('nilai')->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique(
                ['patroli_workshop_id', 'checklist_item_id'],
                'workshop_checklist_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patroli_workshop_details');
        Schema::dropIfExists('patroli_perkantoran_details');
        Schema::dropIfExists('patroli_workshop');
        Schema::dropIfExists('patroli_perkantoran');
    }
};
