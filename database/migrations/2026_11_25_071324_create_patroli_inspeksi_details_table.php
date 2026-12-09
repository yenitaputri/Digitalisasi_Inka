
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patroli_inspeksi_details', function (Blueprint $table) {
            $table->id();

            // Relasi ke pemeriksaan utama
            $table->foreignId('patroli_inspeksi_id')
                ->constrained('patroli_inspeksis')
                ->cascadeOnDelete();

            // Referensi ke master checklist
            $table->unsignedBigInteger('checklist_item_id')->nullable()->index();

            // Salinan informasi checklist saat pemeriksaan
            $table->string('kelompok', 100);
            $table->unsignedInteger('nomor');
            $table->text('pertanyaan');

            // Hasil penilaian
            $table->decimal('nilai', 8, 2)->nullable();
            $table->text('keterangan')->nullable();

            $table->timestamps();

            $table->unique(
                ['patroli_inspeksi_id', 'checklist_item_id'],
                'patroli_detail_item_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patroli_inspeksi_details');
    }
};
