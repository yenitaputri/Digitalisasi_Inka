<?php

namespace App\Http\Controllers;

use App\Models\PatroliPerkantoran;
use App\Models\PatroliPerkantoranDetail;
use App\Models\PatroliWorkshop;
use App\Models\PatroliWorkshopDetail;
use App\Models\PatroliChecklistItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PatroliInspeksiController extends Controller
{
    /**
     * Menentukan model berdasarkan kategori.
     */
    private function modelClass(string $kategori): string
    {
        return match ($kategori) {
            '5R Perkantoran' => PatroliPerkantoran::class,
            '5R Workshop / Gudang' => PatroliWorkshop::class,
            default => abort(404, 'Kategori patroli tidak ditemukan.'),
        };
    }

    /**
     * Menentukan foreign key detail berdasarkan kategori.
     */
    private function detailForeignKey(string $kategori): string
    {
        return match ($kategori) {
            '5R Perkantoran' => 'patroli_perkantoran_id',
            '5R Workshop / Gudang' => 'patroli_workshop_id',
            default => abort(404),
        };
    }

    /**
     * Mengambil data berdasarkan akun yang sedang login.
     */
    private function queryMilikUser(string $kategori)
    {
        $model = $this->modelClass($kategori);

        $query = $model::query();

        $user = Auth::user();

        // Staff hanya dapat melihat data miliknya sendiri.
        // Admin dapat melihat seluruh data.
        if ($user->role === 'staff') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereNull('user_id');
            });
        }

        return $query;
    }

    /**
     * Memastikan hak akses perubahan data.
     *
     * Admin dapat mengubah data tanpa dibatasi kepemilikan.
     * Staff hanya dapat mengubah data miliknya sendiri.
     */
    private function pastikanBolehMengubah($patroli, array $statusDiizinkan)
    {
        $user = Auth::user();

        // Admin boleh mengubah data tanpa pemeriksaan kepemilikan.
        if ($user->role !== 'admin') {

            // Selain admin, hanya staff yang diperbolehkan.
            abort_unless($user->role === 'staff', 403);

            // Staff hanya boleh mengubah data miliknya sendiri.
            if ($patroli->user_id !== null) {
                abort_unless(
                    (int) $patroli->user_id === (int) $user->id,
                    403
                );
            }
        }

        // Status tetap harus sesuai ketentuan.
        abort_unless(
            in_array($patroli->status, $statusDiizinkan, true),
            403,
            'Pemeriksaan dengan status ini tidak dapat diubah.'
        );
    }

    /**
     * Mengambil kategori dari query string atau input form.
     */
    private function kategoriDariRequest(Request $request): string
    {
        $kategori = $request->query(
            'kategori',
            $request->input('kategori', '5R Perkantoran')
        );

        abort_unless(
            in_array($kategori, [
                '5R Perkantoran',
                '5R Workshop / Gudang',
            ], true),
            404
        );

        return $kategori;
    }

    /**
     * Menampilkan daftar pemeriksaan.
     */
    public function index(Request $request)
    {
        $kategori = $this->kategoriDariRequest($request);

        $query = $this->queryMilikUser($kategori);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nomor_pemeriksaan', 'like', "%{$search}%")
                    ->orWhere('lokasi_patroli', 'like', "%{$search}%")
                    ->orWhere('nama_inspektor', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_pemeriksaan',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'tanggal_pemeriksaan',
                '<=',
                $request->tanggal_selesai
            );
        }

        $query->with('details');

        $patrolis = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $patrolis->getCollection()->transform(function ($patroli) {
            $nilaiTerisi = $patroli->details
                ->pluck('nilai')
                ->filter(fn ($nilai) => $nilai !== null && $nilai !== '');

            $totalNilai = $nilaiTerisi->sum(
                fn ($nilai) => (float) $nilai
            );

            $jumlahNilai = $nilaiTerisi->count();

            $patroli->setAttribute('total_nilai', $totalNilai);

            $patroli->setAttribute(
                'rata_rata_nilai',
                $jumlahNilai > 0
                    ? $totalNilai / $jumlahNilai
                    : null
            );

            return $patroli;
        });

        $view = $kategori === '5R Workshop / Gudang'
            ? 'Admin.patroli.workshop.index'
            : 'Admin.patroli.perkantoran.index';

        return view($view, compact('patrolis', 'kategori'));
    }

    /**
     * Menampilkan form pemeriksaan baru.
     */
    public function create(Request $request)
    {
        $kategori = $this->kategoriDariRequest($request);

        $checklists = PatroliChecklistItem::where('kategori', $kategori)
            ->where('aktif', true)
            ->orderBy('urutan')
            ->get()
            ->groupBy('kelompok');

        $view = $kategori === '5R Workshop / Gudang'
            ? 'Admin.patroli.workshop.form'
            : 'Admin.patroli.perkantoran.form';

        return view($view, compact('kategori', 'checklists'));
    }

    /**
     * Menyimpan pemeriksaan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_pemeriksaan' => 'required|date',
            'kategori' => [
                'required',
                'string',
                'in:5R Perkantoran,5R Workshop / Gudang',
            ],
            'lokasi_patroli' => 'required|string|max:255',
            'divisi' => 'required|string|max:255',
            'nama_inspektor' => 'required|string|max:255',
            'nama_mengetahui' => 'nullable|string|max:255',
            'jabatan_mengetahui' => 'nullable|string|max:255',
            'ttd_inspektor' => 'nullable|string',
            'ttd_mengetahui' => 'nullable|string',
            'details' => 'required|array',
            'details.*.nilai' => 'nullable|numeric',
            'details.*.keterangan' => 'nullable|string',
        ]);

        $kategori = $validated['kategori'];
        $model = $this->modelClass($kategori);

        DB::transaction(function () use ($validated, $model, $kategori) {
            $patroli = $model::create([
                'user_id' => Auth::id(),
                'tanggal_pemeriksaan' => $validated['tanggal_pemeriksaan'],
                'lokasi_patroli' => $validated['lokasi_patroli'],
                'divisi' => $validated['divisi'],
                'nama_inspektor' => $validated['nama_inspektor'],
                'nama_mengetahui' => $validated['nama_mengetahui'] ?? null,
                'jabatan_mengetahui' => $validated['jabatan_mengetahui'] ?? null,
                'ttd_inspektor' => $validated['ttd_inspektor'] ?? null,
                'ttd_mengetahui' => $validated['ttd_mengetahui'] ?? null,
                'status' => 'Draft',
            ]);

            $totalNilai = 0;

            foreach ($validated['details'] as $itemId => $detail) {
                $item = PatroliChecklistItem::where('id', $itemId)
                    ->where('kategori', $kategori)
                    ->where('aktif', true)
                    ->first();

                if (!$item) {
                    continue;
                }

                $nilai = $detail['nilai'] ?? null;

                $patroli->details()->create([
                    'checklist_item_id' => $item->id,
                    'kelompok' => $item->kelompok,
                    'nomor' => $item->nomor,
                    'pertanyaan' => $item->pertanyaan,
                    'nilai' => $nilai,
                    'keterangan' => $detail['keterangan'] ?? null,
                ]);

                if ($nilai !== null && $nilai !== '') {
                    $totalNilai += (float) $nilai;
                }
            }

            $patroli->update([
                'total_nilai' => $totalNilai,
            ]);
        });

        return redirect()->route('admin.patroli.index', [
            'kategori' => $kategori,
        ])->with('success', 'Data patroli berhasil disimpan.');
    }

    /**
     * Menampilkan form edit.
     */
    public function edit(Request $request, $id)
    {
        $kategori = $this->kategoriDariRequest($request);

        $patroli = $this->queryMilikUser($kategori)->findOrFail($id);

        $this->pastikanBolehMengubah($patroli, [
            'Draft',
            'Revisi',
        ]);

        $checklists = PatroliChecklistItem::where('kategori', $kategori)
            ->where('aktif', true)
            ->orderBy('urutan')
            ->get()
            ->groupBy('kelompok');

        $patroli->load('details');

        $details = $patroli->details->keyBy('checklist_item_id');

        $view = $kategori === '5R Workshop / Gudang'
            ? 'Admin.patroli.workshop.form'
            : 'Admin.patroli.perkantoran.form';

        return view($view, compact(
            'kategori',
            'checklists',
            'patroli',
            'details'
        ));
    }

    /**
     * Menyimpan perubahan pemeriksaan.
     */
    public function update(Request $request, $id)
    {
        $kategori = $this->kategoriDariRequest($request);

        $patroli = $this->queryMilikUser($kategori)->findOrFail($id);

        $this->pastikanBolehMengubah($patroli, [
            'Draft',
            'Revisi',
        ]);

        $validated = $request->validate([
            'tanggal_pemeriksaan' => 'required|date',
            'kategori' => [
                'required',
                'string',
                'in:5R Perkantoran,5R Workshop / Gudang',
            ],
            'lokasi_patroli' => 'required|string|max:255',
            'divisi' => 'required|string|max:255',
            'nama_inspektor' => 'required|string|max:255',
            'nama_mengetahui' => 'nullable|string|max:255',
            'jabatan_mengetahui' => 'nullable|string|max:255',
            'ttd_inspektor' => 'nullable|string',
            'ttd_mengetahui' => 'nullable|string',
            'details' => 'required|array',
            'details.*.nilai' => 'nullable|numeric',
            'details.*.keterangan' => 'nullable|string',
        ]);

        // Pastikan kategori yang dikirim sesuai dengan kategori
        // yang digunakan untuk membuka data pemeriksaan.
        // Kategori tidak dipindahkan ke model lain.
        abort_unless(
            $validated['kategori'] === $kategori,
            422,
            'Kategori pemeriksaan tidak sesuai dengan data yang diedit.'
        );

        DB::transaction(function () use ($validated, $patroli, $kategori) {

            $patroli->update([
                'tanggal_pemeriksaan' => $validated['tanggal_pemeriksaan'],
                'lokasi_patroli' => $validated['lokasi_patroli'],
                'divisi' => $validated['divisi'],
                'nama_inspektor' => $validated['nama_inspektor'],
                'nama_mengetahui' => $validated['nama_mengetahui'] ?? null,
                'jabatan_mengetahui' => $validated['jabatan_mengetahui'] ?? null,
                'ttd_inspektor' => $validated['ttd_inspektor'] ?? null,
                'ttd_mengetahui' => $validated['ttd_mengetahui'] ?? null,
            ]);

            $activeItemIds = PatroliChecklistItem::where('kategori', $kategori)
                ->where('aktif', true)
                ->pluck('id');

            $processedIds = [];
            $totalNilai = 0;

            foreach ($validated['details'] as $itemId => $detail) {

                $item = PatroliChecklistItem::where('id', $itemId)
                    ->where('kategori', $kategori)
                    ->where('aktif', true)
                    ->first();

                if (!$item) {
                    continue;
                }

                $nilai = $detail['nilai'] ?? null;

                $patroli->details()->updateOrCreate(
                    [
                        'checklist_item_id' => $item->id,
                    ],
                    [
                        'kelompok' => $item->kelompok,
                        'nomor' => $item->nomor,
                        'pertanyaan' => $item->pertanyaan,
                        'nilai' => $nilai,
                        'keterangan' => $detail['keterangan'] ?? null,
                    ]
                );

                $processedIds[] = $item->id;

                if ($nilai !== null && $nilai !== '') {
                    $totalNilai += (float) $nilai;
                }
            }

            // Hapus detail aktif yang tidak lagi dikirim dari form.
            if ($activeItemIds->isNotEmpty()) {

                $detailsToDelete = $patroli->details()
                    ->whereIn('checklist_item_id', $activeItemIds);

                if (!empty($processedIds)) {
                    $detailsToDelete->whereNotIn(
                        'checklist_item_id',
                        $processedIds
                    );
                }

                $detailsToDelete->delete();
            }

            $patroli->update([
                'total_nilai' => $totalNilai,
            ]);
        });

        return redirect()->route('admin.patroli.index', [
            'kategori' => $kategori,
        ])->with('success', 'Data patroli berhasil diperbarui.');
    }

    /**
     * Menghapus pemeriksaan berstatus Draft.
     */
    public function destroy(Request $request, $id)
    {
        $kategori = $this->kategoriDariRequest($request);

        $patroli = $this->queryMilikUser($kategori)->findOrFail($id);

        $this->pastikanBolehMengubah($patroli, [
            'Draft',
        ]);

        $patroli->delete();

        return redirect()->route('admin.patroli.index', [
            'kategori' => $kategori,
        ])->with('success', 'Data patroli berhasil dihapus.');
    }

    /**
     * Menampilkan detail pemeriksaan.
     */
    public function show(Request $request, $id)
    {
        $kategori = $this->kategoriDariRequest($request);

        $patroli = $this->queryMilikUser($kategori)
            ->with('details')
            ->findOrFail($id);

        $view = $kategori === '5R Workshop / Gudang'
            ? 'Admin.patroli.workshop.detail'
            : 'Admin.patroli.perkantoran.detail';

        return view($view, compact('patroli', 'kategori'));
    }
}
