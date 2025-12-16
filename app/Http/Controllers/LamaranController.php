<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\LamaranPekerjaan;
use App\Models\Pekerjaan;

class LamaranController extends Controller
{
    // Pekerja melamar pekerjaan
    public function store(Request $request, $pekerjaanId)
    {
        $pekerjaan = Pekerjaan::findOrFail($pekerjaanId);

        $validated = $request->validate([
            'pesan' => 'nullable|string',
        ]);

        // Cek apakah sudah pernah melamar
        $existingLamaran = LamaranPekerjaan::where('pekerjaan_id', $pekerjaanId)
            ->where('pekerja_id', Auth::id())
            ->first();

        if ($existingLamaran) {
            return back()->with('error', 'Anda sudah melamar pekerjaan ini.');
        }

        // Cek apakah pekerjaan milik sendiri (tidak bisa melamar pekerjaan sendiri)
        if ($pekerjaan->user_id === Auth::id()) {
            return back()->with('error', 'Anda tidak bisa melamar pekerjaan sendiri.');
        }

        LamaranPekerjaan::create([
            'pekerjaan_id' => $pekerjaanId,
            'pekerja_id' => Auth::id(),
            'status' => 'pending',
            'pesan' => $validated['pesan'] ?? null,
            'foto_path' => null,
        ]);

        return back()->with('success', 'Lamaran berhasil dikirim. Menunggu konfirmasi dari mitra.');
    }

    // Mitra melihat daftar lamaran untuk pekerjaan mereka
    public function index()
    {
        $lamaran = LamaranPekerjaan::whereHas('pekerjaan', function ($query) {
            $query->where('user_id', Auth::id());
        })
        ->with(['pekerjaan', 'pekerja'])
        ->latest()
        ->paginate(10);

        return view('mitra.lamaran', compact('lamaran'));
    }

    // Mitra mengubah status lamaran (diterima/ditolak)
    public function update(Request $request, $id)
    {
        $lamaran = LamaranPekerjaan::with('pekerjaan')->findOrFail($id);

        // Cek apakah pekerjaan milik mitra yang sedang login
        if ($lamaran->pekerjaan->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki akses untuk mengubah status lamaran ini.');
        }

        $validated = $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        $lamaran->update($validated);

        $statusText = $validated['status'] === 'diterima' ? 'diterima' : 'ditolak';
        return back()->with('success', "Lamaran berhasil {$statusText}.");
    }

    // Pekerja melihat lamaran mereka sendiri
    public function myApplications()
    {
        $lamaran = LamaranPekerjaan::where('pekerja_id', Auth::id())
            ->whereHas('pekerjaan', function ($q) {
                $q->where(function($qq){
                    $qq->whereNull('is_completed')->orWhere('is_completed', false);
                });
            })
            ->with('pekerjaan')
            ->latest()
            ->paginate(10);

        return view('pekerja.lamaran', compact('lamaran'));
    }
}
