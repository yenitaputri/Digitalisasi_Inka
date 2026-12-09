<?php

namespace App\Http\Controllers;

use App\Models\PatroliK3lh;
use App\Models\PatroliK3lhChecklistItem;
use App\Models\PatroliK3lhDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PatroliK3lhController extends Controller
{
    /**
     * Mengambil data pemeriksaan berdasarkan akun login.
     */
    private function queryMilikUser()
    {
        $query = PatroliK3lh::query();
        $user = Auth::user();

        if ($user->role === 'staff') {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhereNull('user_id');
            });
        }

        return $query;
    }

    /**
     * Memastikan Staff hanya mengubah pemeriksaan
     * miliknya dengan status yang diperbolehkan.
     */
    private function pastikanBolehMengubah($patroli, array $statusDiizinkan)
    {
        abort_unless(Auth::user()->role === 'staff', 403);

        if ($patroli->user_id !== null) {
            abort_unless(
                (int) $patroli->user_id === (int) Auth::id(),
                403
            );
        }

        abort_unless(
            in_array($patroli->status, $statusDiizinkan, true),
            403,
            'Pemeriksaan dengan status ini tidak dapat diubah.'
        );
    }

    /**
     * Mengambil checklist K3LH aktif.
     */
    private function checklist()
    {
        return PatroliK3lhChecklistItem::where('is_active', true)
            ->orderBy('id')
            ->get()
            ->groupBy('kelompok');
    }

    /**
     * Menampilkan daftar pemeriksaan K3LH.
     */
    public function index(Request $request)
    {
        $query = $this->queryMilikUser();

        // Pencarian data
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nomor_dokumen', 'like', "%{$search}%")
                    ->orWhere('lokasi_patroli', 'like', "%{$search}%")
                    ->orWhere('nama_petugas', 'like', "%{$search}%")
                    ->orWhere('bagian_vendor', 'like', "%{$search}%");
            });
        }

        // Filter tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_pemeriksaan',
                '>=',
                $request->tanggal_mulai
            );
        }

        // Filter tanggal selesai
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate(
                'tanggal_pemeriksaan',
                '<=',
                $request->tanggal_selesai
            );
        }

        // Filter status: hanya On progress dan Close
        if (in_array($request->status, ['On progress', 'Close'], true)) {
            $query->where('status', $request->status);
        }

        $patrolis = $query->with('details')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('Admin.patroli.k3lh.index', compact('patrolis'));
    }

    /**
     * Menampilkan form pemeriksaan baru.
     */
    public function create()
    {
        $checklists = $this->checklist();

        return view(
            'Admin.patroli.k3lh.form',
            compact('checklists')
        );
    }

    /**
     * Menyimpan pemeriksaan baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_dokumen' => 'nullable|string|max:255',
            'tanggal_pemeriksaan' => 'required|date',
            'nama_petugas' => 'required|string|max:255',
            'lokasi_patroli' => 'required|string|max:255',
            'bagian_vendor' => 'nullable|string|max:255',

            'details' => 'required|array',
            'details.*.penilaian' => 'nullable|in:OK,NOK,N/A',
            'details.*.deskripsi_temuan' => 'nullable|string',
            'details.*.keterangan' => 'nullable|string',
            'details.*.dokumentasi' => 'nullable|array',
            'details.*.dokumentasi.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $checklistIds = PatroliK3lhChecklistItem::where('is_active', true)
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        DB::transaction(function () use ($validated, $request, $checklistIds) {
            $patroli = PatroliK3lh::create([
                'user_id' => Auth::id(),
                'nomor_dokumen' => $validated['nomor_dokumen'] ?? null,
                'tanggal_pemeriksaan' => $validated['tanggal_pemeriksaan'],
                'nama_petugas' => $validated['nama_petugas'],
                'lokasi_patroli' => $validated['lokasi_patroli'],
                'bagian_vendor' => $validated['bagian_vendor'] ?? null,
                'status' => 'On progress',
            ]);

            foreach ($validated['details'] as $itemId => $detail) {
                if (!in_array((string) $itemId, $checklistIds, true)) {
                    continue;
                }

                $hasil = $patroli->details()->create([
                    'checklist_item_id' => $itemId,
                    'penilaian' => $detail['penilaian'] ?? null,
                    'deskripsi_temuan' => $detail['deskripsi_temuan'] ?? null,
                    'keterangan' => $detail['keterangan'] ?? null,
                ]);

                $this->simpanDokumentasi(
                    $request,
                    $itemId,
                    $hasil
                );
            }
        });

        return redirect()
            ->route('admin.k3lh.index')
            ->with('success', 'Data inspeksi K3LH berhasil disimpan.');
    }

    /**
     * Menampilkan form edit.
     */
    public function edit($id)
    {
        $patroli = $this->queryMilikUser()->findOrFail($id);

        $this->pastikanBolehMengubah($patroli, [
            'Draft',
            'Revisi',
        ]);

        $checklists = $this->checklist();

        $patroli->load([
            'details.dokumentasis',
        ]);

        $details = $patroli->details->keyBy('checklist_item_id');

        return view('Admin.patroli.k3lh.form', compact(
            'patroli',
            'checklists',
            'details'
        ));
    }

    /**
     * Menyimpan perubahan pemeriksaan.
     */
    public function update(Request $request, $id)
    {
        $patroli = $this->queryMilikUser()->findOrFail($id);

        $this->pastikanBolehMengubah($patroli, [
            'Draft',
            'Revisi',
        ]);

        $validated = $request->validate([
            'nomor_dokumen' => 'nullable|string|max:255',
            'tanggal_pemeriksaan' => 'required|date',
            'nama_petugas' => 'required|string|max:255',
            'lokasi_patroli' => 'required|string|max:255',
            'bagian_vendor' => 'nullable|string|max:255',

            'details' => 'required|array',
            'details.*.penilaian' => 'nullable|in:OK,NOK,N/A',
            'details.*.deskripsi_temuan' => 'nullable|string',
            'details.*.keterangan' => 'nullable|string',
            'details.*.dokumentasi' => 'nullable|array',
            'details.*.dokumentasi.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $checklistIds = PatroliK3lhChecklistItem::where('is_active', true)
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        DB::transaction(function () use (
            $validated,
            $request,
            $patroli,
            $checklistIds
        ) {
            $patroli->update([
                'nomor_dokumen' => $validated['nomor_dokumen'] ?? null,
                'tanggal_pemeriksaan' => $validated['tanggal_pemeriksaan'],
                'nama_petugas' => $validated['nama_petugas'],
                'lokasi_patroli' => $validated['lokasi_patroli'],
                'bagian_vendor' => $validated['bagian_vendor'] ?? null,
            ]);

            $processedIds = [];

            foreach ($validated['details'] as $itemId => $detail) {
                if (!in_array((string) $itemId, $checklistIds, true)) {
                    continue;
                }

                $hasil = $patroli->details()->updateOrCreate(
                    [
                        'checklist_item_id' => $itemId,
                    ],
                    [
                        'penilaian' => $detail['penilaian'] ?? null,
                        'deskripsi_temuan' => $detail['deskripsi_temuan'] ?? null,
                        'keterangan' => $detail['keterangan'] ?? null,
                    ]
                );

                $processedIds[] = $itemId;

                $this->simpanDokumentasi(
                    $request,
                    $itemId,
                    $hasil
                );
            }

            // Hapus hasil checklist aktif yang tidak dikirim dari form.
            $patroli->details()
                ->whereIn('checklist_item_id', $checklistIds)
                ->whereNotIn('checklist_item_id', $processedIds)
                ->delete();
        });

        return redirect()
            ->route('admin.k3lh.index')
            ->with('success', 'Data inspeksi K3LH berhasil diperbarui.');
    }

    /**
     * Menyimpan beberapa foto untuk satu item checklist.
     */
    private function simpanDokumentasi(
        Request $request,
        $itemId,
        PatroliK3lhDetail $hasil
    ) {
        $files = $request->file("details.{$itemId}.dokumentasi", []);

        foreach ($files as $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }

            $path = $file->store(
                "dokumentasi-k3lh/{$hasil->patroli_k3lh_id}/{$hasil->id}",
                'public'
            );

            $hasil->dokumentasis()->create([
                'file_path' => $path,
                'nama_file_asli' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'ukuran_file' => $file->getSize(),
            ]);
        }
    }

    /**
     * Menampilkan detail pemeriksaan.
     */
    public function show($id)
    {
        $patroli = $this->queryMilikUser()
            ->with([
                'details.checklistItem',
                'details.dokumentasis',
            ])
            ->findOrFail($id);

        $checklists = $patroli->details
            ->sortBy(function ($detail) {
                return $detail->checklistItem->id ?? 0;
            })
            ->groupBy(function ($detail) {
                return $detail->checklistItem->kelompok ?? 'Lainnya';
            });

        return view('Admin.patroli.k3lh.detail', compact(
            'patroli',
            'checklists'
        ));
    }

    /**
     * Menghapus pemeriksaan berstatus Draft.
     */
    public function destroy($id)
    {
        $patroli = $this->queryMilikUser()->findOrFail($id);

        $this->pastikanBolehMengubah($patroli, [
            'Draft',
        ]);

        // Hapus file foto dari storage sebelum menghapus data.
        $patroli->load('details.dokumentasis');

        foreach ($patroli->details as $detail) {
            foreach ($detail->dokumentasis as $foto) {
                Storage::disk('public')->delete($foto->file_path);
            }
        }

        $patroli->delete();

        return redirect()
            ->route('admin.k3lh.index')
            ->with('success', 'Data inspeksi K3LH berhasil dihapus.');
    }
}
