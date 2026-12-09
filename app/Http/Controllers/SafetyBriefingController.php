<?php

namespace App\Http\Controllers;

use App\Models\SafetyBriefing;
use Illuminate\Http\Request;

class SafetyBriefingController extends Controller
{
    public function index()
    {
        $agendas = SafetyBriefing::latest('tanggal')->get();

        return view('Admin.safety-briefing.index', compact('agendas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'divisi'        => 'required|string|max:255',
            'petugas_1'     => 'required|string|max:255',
            'petugas_2'     => 'nullable|string|max:255',
            'tanggal'       => 'required|date',
            'waktu'         => 'required',
            'lokasi'        => 'required|string|max:255',
            'status'        => 'required|in:Terjadwal,Reschedule,Terlaksana',
            'deskripsi'     => 'nullable|string',
        ]);

        SafetyBriefing::create($validated);

        return redirect()->route('admin.safety-briefing')
            ->with('success', 'Data Safety Briefing berhasil ditambahkan.');
    }

    public function update(Request $request, SafetyBriefing $safetyBriefing)
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:255',
            'divisi'        => 'required|string|max:255',
            'petugas_1'     => 'required|string|max:255',
            'petugas_2'     => 'nullable|string|max:255',
            'tanggal'       => 'required|date',
            'waktu'         => 'required',
            'lokasi'        => 'required|string|max:255',
            'status'        => 'required|in:Terjadwal,Reschedule,Terlaksana',
            'deskripsi'     => 'nullable|string',
        ]);

        $safetyBriefing->update($validated);

        return redirect()->route('admin.safety-briefing')
            ->with('success', 'Data Safety Briefing berhasil diperbarui.');
    }

    public function destroy(SafetyBriefing $safetyBriefing)
    {
        $safetyBriefing->delete();

        return redirect()->route('admin.safety-briefing')
            ->with('success', 'Data Safety Briefing berhasil dihapus.');
    }
}
