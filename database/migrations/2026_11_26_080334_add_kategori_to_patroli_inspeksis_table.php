<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patroli_inspeksis', function (Blueprint $table) {
            $table->string('kategori', 100)
                ->default('5R Perkantoran');
        });
    }

    public function down(): void
    {
        Schema::table('patroli_inspeksis', function (Blueprint $table) {
            $table->dropColumn('kategori');
        });
    }
};
