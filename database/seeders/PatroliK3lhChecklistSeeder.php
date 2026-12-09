<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PatroliK3lhChecklistItem;

class PatroliK3lhChecklistSeeder extends Seeder
{
    public function run(): void
    {
        $checklists = [

            'Alat Pelindung Diri (APD)' => [
                'Kelengkapan APD sesuai dengan pekerjaan',
                'Kondisi APD',
                'Kebutuhan APD (consumable) terpenuhi',
                'Kesesuaian pakaian kerja',
            ],

            'Mesin & Peralatan' => [
                'Kondisi mesin/alat secara visual',
                'Mesin/alat berfungsi dengan baik',
                'Kondisi pendingin dan oli pada mesin',
                'Kondisi instalasi kelistrikan',
                'Terdapat sistem grounding',
                'Pemasangan/penggunaan selang angin sesuai',
                'Terdapat PIC/Penanggung jawab mesin',
                'Operator memiliki SIO yang masih berlaku',
                'Tersedia manual/petunjuk operasional?',
                'Pemeliharaan berkala pada mesin/alat',
                'Penggunaan mesin sesuai peruntukan',
                'Alat pelindung pada mesin/alat',
                'Safety sign pada mesin',
            ],

            'Tanggap Darurat' => [
                'Tersedia APAR dengan jumlah yang mencukupi',
                'Kesesuaian jenis APAR dengan jenis bahaya kebakaran',
                'Kondisi APAR',
                'Inspeksi rutin pada APAR',
                'Akses menuju APAR',
                'Terdapat petunjuk cara pengoperasian APAR',
                'Tersedia fasilitas hydrant',
                'Kondisi hydrant secara visual',
                'Kelengkapan hydrant',
                'Inspeksi rutin pada hydrant',
                'Akses menuju hydrant',
                'Terdapat petunjuk pengoperasian Hydrant',
                'Tersedia pintu darurat yang aman dan bebas halangan',
                'Terdapat petunjuk arah menuju pintu darurat/titik kumpul',
                'Tersedia denah jalur evakuasi',
                'Tersedia petunjuk/prosedur tanggap darurat',
                'Tersedia kotak P3K dengan jumlah yang mencukupi',
                'Kelengkapan isi kotak P3K',
            ],

            'Faktor Fisik Lingkungan Kerja' => [
                'Daya tampung ruangan terhadap tenaga kerja, material, mesin dan peralatan',
                'Kondisi lampu penerangan',
                'Intensitas pencahayaan dalam gedung',
                'Kondisi sirkulasi udara',
                'Suhu ruangan',
                'Intensitas kebisingan',
            ],

            'Lingkungan Hidup' => [
                'Kondisi lantai gedung',
                'Kondisi dinding gedung',
                'Kondisi langit-langit gedung',
                'Lantai bebas tumpahan cairan',
                'Kondisi selokan',
                'Selokan bebas tumpahan B3',
            ],

            'Manajemen K3LH' => [
                'Komitmen pimpinan tentang K3LH',
                'Pimpinan aktif dalam mempromosikan/sosialisasi tentang K3LH',
                'Prosedur terkait K3LH (Penanganan Kecelakaan, Keadaan Darurat, P3K, dll) di tempat kerja',
                'Rambu peringatan/poster K3LH',
            ],
        ];

        foreach ($checklists as $kelompok => $items) {
            foreach ($items as $index => $uraian) {
                PatroliK3lhChecklistItem::updateOrCreate(
                    [
                        'kelompok' => $kelompok,
                        'urutan' => $index + 1,
                    ],
                    [
                        'uraian_inspeksi' => $uraian,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
