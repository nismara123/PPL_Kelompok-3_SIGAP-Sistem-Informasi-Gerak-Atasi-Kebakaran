<?php

namespace App\Http\Controllers;

use App\Models\LaporanKarhutla;
use App\Models\TindakLanjutLaporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TindakLanjutLaporanController extends Controller
{
    public function store(Request $request, int $id): RedirectResponse
    {
        $user = $request->user();
        if (!$user || $user->role !== 'pusdalops') {
            abort(403, 'Akses ditolak. Hanya Petugas BPBD Pusdalops yang dapat mencatat tindak lanjut.');
        }

        $validated = $request->validate([
            'catatan' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'catatan.required' => 'Catatan tindak lanjut wajib diisi.',
            'catatan.min' => 'Catatan tindak lanjut minimal 3 karakter.',
            'catatan.max' => 'Catatan tindak lanjut maksimal 2000 karakter.',
        ]);

        $laporan = LaporanKarhutla::findOrFail($id);

        TindakLanjutLaporan::create([
            'laporan_karhutla_id' => $laporan->id,
            'user_id' => $user->id,
            'catatan' => $validated['catatan'],
        ]);

        return redirect()
            ->to(route('laporan.show', $laporan->id) . '#catatan-tindak-lanjut')
            ->with('success', 'Catatan tindak lanjut berhasil disimpan.');
    }

    public function update(Request $request, int $id, int $tindakLanjutId): RedirectResponse
    {
        $user = $request->user();
        if (!$user || $user->role !== 'pusdalops') {
            abort(403, 'Akses ditolak. Hanya Petugas BPBD Pusdalops yang dapat memperbarui tindak lanjut.');
        }

        $validated = $request->validate([
            'catatan' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'catatan.required' => 'Catatan tindak lanjut wajib diisi.',
            'catatan.min' => 'Catatan tindak lanjut minimal 3 karakter.',
            'catatan.max' => 'Catatan tindak lanjut maksimal 2000 karakter.',
        ]);

        $tindakLanjut = TindakLanjutLaporan::where('laporan_karhutla_id', $id)
            ->findOrFail($tindakLanjutId);

        $tindakLanjut->update([
            'catatan' => $validated['catatan'],
        ]);

        return redirect()
            ->to(route('laporan.show', $id) . '#catatan-tindak-lanjut')
            ->with('success', 'Catatan tindak lanjut berhasil diperbarui.');
    }
}
