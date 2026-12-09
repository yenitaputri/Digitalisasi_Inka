<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patroli_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->string('kategori', 100);
            $table->string('kelompok', 100);
            $table->unsignedInteger('nomor');
            $table->text('pertanyaan');
            $table->unsignedInteger('urutan');
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->unique(['kategori', 'urutan']);
            $table->index(['kategori', 'kelompok']);
        });

        $kategori = '5R Perkantoran';

        $checklists = [
            'A. MANAJERIAL 5R' => [
                'Keterlibatan pimpinan',
                'Teladan pelaksanaan 5R dari pimpinan',
                'Jadwal dan tugas piket 5R',
                'Promosi 5R',
                'Informasi tertulis dan dalam bentuk grafis',
                'Master plan (Program kerja) 5R',
                'Tim penggerak 5R',
            ],
            'B. RINGKAS' => [
                'Perlakukan alat kerja yang rusak',
                'Barang tidak diperlukan di tempat kerja',
                'Barang tidak berhubungan dengan pekerjaan di atas meja kerja',
                'Isi filling cabinet dan almari',
                'Gambar, foto, pengumuman kadaluwarsa',
                'Penempatan dokumen yang tidak dipakai dan kadaluwarsa',
                'Standar penghapusan dokumen',
                'Pakaian tergantung dan sepeda/motor di area kerja',
                'Tempat sampah',
            ],
            'C. RAPI' => [
                'Penempatan meja, alat kerja, kursi, almari, dsb',
                'Peletakan barang di atas meja dan lantai',
                'Kerapian isi filling cabinet dan almari',
                'Kelapangan ruang kerja',
                'Identifikasi seluruh aset kantor',
                'Semua disimpan pada tempatnya',
                'Kondisi lorong jalan/koridor',
                'Papan/tempat pengumuman',
                'Denah lokasi penyimpanan barang',
                'Pakaian kerja karyawan',
            ],
            'D. RESIK' => [
                'Debu/kotoran yang menempel pada peralatan kerja, meja, kursi dll.',
                'Debu/kotoran yang menempal pada tembok, jendela, kusen, langit-langit, lampu',
                'Coretan dan template yang tidak diperlukan pada dinding, jendela',
                'Kebersihan lantai',
                'Tempat sampah',
                'Sarana kebersihan',
                'Ruang/area basah',
                'Tanggung jawab kegiatan harian 5R',
            ],
            'E. RAWAT' => [
                'Perawatan meja, almari, rak, dan tempat penyimpanan lain',
                'Perawatan komputer, mesin ketik, dan peralatan lain',
                'Perawatan dinding, pintu, lampu dan fasilitas penunjang lain',
                'Perawatan lantai kerja',
                'Kalender kerja/pemeriksaan berkala 5R',
                'Dokumentasi pelaksanaan 5R',
                'Pembuatan standar kerja dan standar penghapus barang/file',
                'Petunjuk perawatan 3R (ringkas, rapi, resik)',
                'Komitmen pimpinan dan karyawan',
                'Pelaksanaan perawatan 3R',
            ],
            'F. RAJIN' => [
                'Organisasi 5R',
                'Rencana kerja unit termasuk 5R',
                'Petunjuk-petunjuk 5R',
                'Slogan dan promosi 5R',
                'Pembagian tugas piket',
                'Atasan dan karyawan berpatisipasi aktif',
                'Training 5R seluruh karyawan',
                'Secara umum kondisi tempat kerja',
                'Upaya penghijauan di tempat kerja',
                'Evaluasi berkala',
            ],
        ];

        $rows = [];
        $urutan = 1;

        foreach ($checklists as $kelompok => $pertanyaanList) {
            foreach ($pertanyaanList as $index => $pertanyaan) {
                $rows[] = [
                    'kategori' => $kategori,
                    'kelompok' => $kelompok,
                    'nomor' => $index + 1,
                    'pertanyaan' => $pertanyaan,
                    'urutan' => $urutan++,
                    'aktif' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('patroli_checklist_items')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('patroli_checklist_items');
    }
};
