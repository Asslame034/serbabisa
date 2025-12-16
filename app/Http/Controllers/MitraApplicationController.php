<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\MitraApplication;
use App\Models\User;

class MitraApplicationController extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();
        // Pastikan hanya pekerja yang boleh mengajukan
        if (!$user || $user->role !== 'pekerja') {
            abort(403);
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:32'],
            'alasan' => ['nullable', 'string', 'max:2000'],
        ]);

        $hasPending = MitraApplication::where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();
        if ($hasPending) {
            return back()->with('status', 'Pengajuan mitra Anda masih pending. Mohon menunggu konfirmasi admin.');
        }

        MitraApplication::create([
            'user_id' => $user->id,
            'nama' => $validated['nama'],
            'nik' => $validated['nik'],
            'alasan' => $validated['alasan'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('profile.show')->with('status', 'Pengajuan mitra berhasil dikirim. Menunggu konfirmasi admin.');
    }

    public function toggleRole(Request $request)
    {
        $user = $request->user();
        if (!$user) abort(403);

        // Cek apakah user memiliki aplikasi yang disetujui
        $approvedExists = MitraApplication::where('user_id', $user->id)
            ->where('status', 'approved')
            ->exists();

        if (!$approvedExists) {
            return back()->with('status', 'Anda belum disetujui sebagai mitra oleh admin.');
        }

        // Toggle role
        if ($user->role === 'pekerja') {
            $user->role = 'mitra';
        } elseif ($user->role === 'mitra') {
            $user->role = 'pekerja';
        }
        $user->save();

        // Arahkan sesuai role baru
        if ($user->role === 'mitra') {
            return redirect()->route('mitra.dashboard')->with('success', 'Berhasil beralih ke peran Mitra.');
        }

        return redirect()->route('profile.show')->with('status', 'Berhasil beralih ke peran Pekerja.');
    }
}
