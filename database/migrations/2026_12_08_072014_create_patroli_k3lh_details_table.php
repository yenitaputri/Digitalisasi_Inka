<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patroli_k3lh_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patroli_k3lh_id')
                ->constrained('patroli_k3lh')
                ->cascadeOnDelete();

            $table->foreignId('checklist_item_id')
                ->constrained('patroli_k3lh_checklist_items')
                ->restrictOnDelete();

            $table->enum('penilaian', ['OK', 'NOK', 'N/A'])->nullable();

            $table->text('deskripsi_temuan')->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique([
                'patroli_k3lh_id',
                'checklist_item_id'
            ], 'unique_patroli_k3lh_checklist');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patroli_k3lh_details');
    }
};
