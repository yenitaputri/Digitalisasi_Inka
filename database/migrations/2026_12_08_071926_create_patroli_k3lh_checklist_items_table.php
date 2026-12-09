<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patroli_k3lh_checklist_items', function (Blueprint $table) {
            $table->id();

            $table->string('kelompok');
            $table->unsignedInteger('urutan');
            $table->text('uraian_inspeksi');

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(['kelompok', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patroli_k3lh_checklist_items');
    }
};
