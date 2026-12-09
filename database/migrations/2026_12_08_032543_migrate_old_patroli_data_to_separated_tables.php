<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {

            // Kolom data utama yang akan dipindahkan
            $kolomUtama = [
                'id',
                'user_id',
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
                'created_at',
                'updated_at',
            ];

            // Proses pemindahan data Perkantoran
            $this->pindahkanData(
                '5R Perkantoran',
                'patroli_perkantoran',
                'patroli_perkantoran_details',
                'patroli_perkantoran_id',
                $kolomUtama
            );

            // Proses pemindahan data Workshop/Gudang
            $this->pindahkanData(
                '5R Workshop / Gudang',
                'patroli_workshop',
                'patroli_workshop_details',
                'patroli_workshop_id',
                $kolomUtama
            );
        });
    }

    private function pindahkanData(
        string $kategori,
        string $tabelTujuan,
        string $tabelDetailTujuan,
        string $foreignKeyTujuan,
        array $kolomUtama
    ): void {
        // Ambil pemeriksaan berdasarkan kategori
        $dataUtama = DB::table('patroli_inspeksis')
            ->where('kategori', $kategori)
            ->orderBy('id')
            ->get($kolomUtama);

        if ($dataUtama->isEmpty()) {
            return;
        }

        $idsLama = $dataUtama->pluck('id')->all();

        // Pindahkan data utama dengan ID yang tetap sama
        $dataUntukDisimpan = $dataUtama
            ->map(fn ($item) => (array) $item)
            ->all();

        DB::table($tabelTujuan)->insert($dataUntukDisimpan);

        // Ambil seluruh detail pemeriksaan lama
        $dataDetail = DB::table('patroli_inspeksi_details')
            ->whereIn('patroli_inspeksi_id', $idsLama)
            ->orderBy('id')
            ->get();

        if ($dataDetail->isEmpty()) {
            return;
        }

        // Pindahkan detail dan sesuaikan foreign key
        $detailUntukDisimpan = $dataDetail->map(function ($item) use ($foreignKeyTujuan) {
            $detail = (array) $item;

            $detail[$foreignKeyTujuan] = $detail['patroli_inspeksi_id'];

            unset($detail['patroli_inspeksi_id']);

            return $detail;
        })->all();

        DB::table($tabelDetailTujuan)->insert($detailUntukDisimpan);
    }

    public function down(): void
    {
        // Data hasil pemindahan tidak dihapus saat rollback.
        // Tabel lama tetap menjadi cadangan.
    }
};
