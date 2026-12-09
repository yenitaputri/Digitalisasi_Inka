<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PatroliChecklistItem;

class PatroliChecklistWorkshopSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = '5R Workshop / Gudang';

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
                'Mesin dan peralatan yang rusak dan tidak diperlukan lagi',
                'Barang, scrap, part sisa proyek',
                'Pelaksana kerja /locker',
                'Penandaan/Label bagi barang yang tidak digunakan',
                'Tempat sampah',
                'Penempatan dokumen yang tidak terpakai dan kadaluwarsa',
                'Standar penghapusan dokumen dan barang  yang tidak terpakai',
                'Pencarian penyebab kotor dan kebocoran',
                'Jadwal pelaksanaan RINGKAS',
            ],

            'C. RAPI' => [
                'Garis jalan',
                'Tempat penyimpanan/rak/almari benda kerja dan peralatan',
                'Penempatan benda kerja',
                'Peletakan peralatan kerja',
                'Pakaian kerja dan APD',
                'Denah area kerja',
                'Isi filling cabinet dan almari',
                'Gambar, foto, pengumuman kadaluwarsa',
                'Penataan dokumen',
            ],

            'D. RESIK' => [
                'Kondisi mesin-mesin produksi',
                'Kondisi peralatan kerja',
                'Kondisi meja kerja',
                'Kondisi lantai kerja',
                'Kondisi tembok, jendela, kusen, lanpu dsb',
                'Coretan yang tidak perlu di area kerja, kamar mandi, dsb',
                'Sarana kebersihan',
                'Tanggung jawab kegiatan harian 5R',
                'Ruang / area basah',
            ],

            'E. RAWAT' => [
                'Petunjuk perawat 3R awal',
                'Perawatan dinding, pintu, lampu, dan fasilitas lain',
                'Perawatan mesin dan alat kerja',
                'Kalender kerja/pemeriksaan berkala 5R',
                'Komitmen pimpinan dan karyawan',
                'Perawatan lantai kerja',
                'Dokumentasi pelaksanaan 5R',
                'Pembuatan standar kerj dan standar penghapusan barang',
                'Pelaksanaan perawatan 3R',
            ],

            'F. RAJIN' => [
                'Organisasi 5R',
                'Rencana kerja unit termasuk 5R',
                'Petunjuk-petunjuk 5R',
                'Slogan dan promosi 5R',
                'Pembagian tugas piket',
                'Atasan dan karyawan berpartisipasi aktif',
                'Training 5R seluruh karyawan',
                'Secara umum kondisi tempat kerja',
                'Upaya penghijauan di tempat kerja',
                'Evaluasi berkala',
            ],
        ];

        $urutan = 1;

        foreach ($checklists as $kelompok => $pertanyaanList) {
            foreach ($pertanyaanList as $index => $pertanyaan) {

                PatroliChecklistItem::updateOrCreate(
                    [
                        'kategori' => $kategori,
                        'kelompok' => $kelompok,
                        'nomor' => $index + 1,
                    ],
                    [
                        'pertanyaan' => $pertanyaan,
                        'urutan' => $urutan,
                        'aktif' => true,
                    ]
                );

                $urutan++;
            }
        }
    }
}
