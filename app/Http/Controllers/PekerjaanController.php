<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Pekerjaan;
use App\Models\LamaranPekerjaan;

class PekerjaanController extends Controller
{
    public function index()
    {
        // Mengambil data pekerjaan dari database termasuk kolom image_path
        // PASTIKAN image_path diambil dari database
        $pekerjaan = Pekerjaan::where('user_id', Auth::id())
            ->select('id', 'judul', 'deskripsi', 'lokasi', 'gaji', 'kategori', 'deadline', 'image_path', 'user_id', 'created_at', 'updated_at')
            ->latest()
            ->paginate(10);

        // Mengambil data lamaran dari database termasuk kolom foto_path
        $lamaran = LamaranPekerjaan::whereHas('pekerjaan', function ($query) {
            $query->where('user_id', Auth::id());
        })
        ->with(['pekerjaan', 'pekerja'])
        ->latest()
        ->take(10)
        ->get();

        return view('mitra.dashboard', compact('pekerjaan', 'lamaran'));
    }

    public function create()
    {
        return view('mitra.pekerjaan-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'          => 'required|string|max:255',
            'deskripsi'      => 'required|string',
            'lokasi'         => 'required|string|max:255',
            'gaji'           => 'nullable|string|max:255',
            'kategori'       => 'nullable|in:bersih-bersih,jaga peliharaan,perbaiki barang,antar-jemput,teman curhat',
            'deadline'       => 'nullable|date',
            'image'          => 'nullable|image|max:2048',
        ]);

        $validated['user_id'] = Auth::id();

        // handle image upload - PASTIKAN FOTO TERUPLOAD DAN TERSIMPAN KE DATABASE
        if ($request->hasFile('image')) {
            try {
                // Simpan file ke storage/app/public/jobs/
                $path = $request->file('image')->store('jobs', 'public');
                // Pastikan path disimpan dengan benar (format: jobs/filename.jpg)
                $validated['image_path'] = $path;
                Log::info('File diupload ke: ' . $path);
            } catch (\Exception $e) {
                return back()->withInput()->with('error', 'Gagal mengupload gambar: ' . $e->getMessage());
            }
        }

        // PASTIKAN DATA TERMASUK image_path TERSIMPAN KE DATABASE
        try {
            $pekerjaan = Pekerjaan::create($validated);

            // Verifikasi bahwa image_path tersimpan di database
            $pekerjaan->refresh(); // Ambil data terbaru dari database
            if ($pekerjaan->image_path) {
                Log::info('Gambar BERHASIL tersimpan di database dengan path: ' . $pekerjaan->image_path);
            } else {
                Log::warning('Gambar TIDAK tersimpan di database untuk pekerjaan ID: ' . $pekerjaan->id);
            }
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan pekerjaan: ' . $e->getMessage());
        }

        return redirect()->route('mitra.dashboard')->with('success', 'Pekerjaan berhasil ditambahkan.');
    }

    public function image($id)
    {
        $job = Pekerjaan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!$job->image_path) {
            abort(404);
        }

        $path = $job->image_path;
        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $file = Storage::disk('public')->get($path);
        $absolutePath = Storage::disk('public')->path($path);
        $mime = @mime_content_type($absolutePath) ?: 'application/octet-stream';

        return new Response($file, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function publicImage($id)
    {
        $job = Pekerjaan::where('id', $id)->firstOrFail();

        if (!$job->image_path) {
            abort(404);
        }

        $path = $job->image_path;
        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        $file = Storage::disk('public')->get($path);
        $absolutePath = Storage::disk('public')->path($path);
        $mime = @mime_content_type($absolutePath) ?: 'application/octet-stream';

        return new Response($file, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function edit($id)
    {
        $job = Pekerjaan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('mitra.pekerjaan-edit', compact('job'));
    }

    public function update(Request $request, $id)
    {
        $job = Pekerjaan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'judul'          => 'required|string|max:255',
            'deskripsi'      => 'required|string',
            'lokasi'         => 'required|string|max:255',
            'gaji'           => 'nullable|string|max:255',
            'kategori'       => 'nullable|in:bersih-bersih,jaga peliharaan,perbaiki barang,antar-jemput,teman curhat',
            'deadline'       => 'nullable|date',
            'image'          => 'nullable|image|max:2048',
        ]);

        // Handle image upload - hanya update jika ada file baru
        if ($request->hasFile('image')) {
            try {
                // Hapus gambar lama jika ada
                if ($job->image_path && Storage::disk('public')->exists($job->image_path)) {
                    Storage::disk('public')->delete($job->image_path);
                }
                $path = $request->file('image')->store('jobs', 'public');
                // Pastikan path disimpan dengan benar (format: jobs/filename.jpg)
                $validated['image_path'] = $path;
                Log::info('Gambar baru diupload dengan path: ' . $path);
            } catch (\Exception $e) {
                return back()->withInput()->with('error', 'Gagal mengupload gambar: ' . $e->getMessage());
            }
        }
        // Jika tidak ada file baru, image_path tetap menggunakan yang lama (tidak diubah)

        try {
            $job->update($validated);

            // Verifikasi bahwa image_path tersimpan di database setelah update
            $job->refresh(); // Refresh untuk mendapatkan data terbaru dari database
            if ($job->image_path) {
                Log::info('Gambar tersimpan di database dengan path: ' . $job->image_path);
            } else {
                Log::warning('Gambar tidak tersimpan di database untuk pekerjaan ID: ' . $job->id);
            }
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui pekerjaan: ' . $e->getMessage());
        }

        return redirect()->route('mitra.dashboard')->with('success', 'Pekerjaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $job = Pekerjaan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Hapus gambar dari storage jika ada
        if ($job->image_path && Storage::disk('public')->exists($job->image_path)) {
            Storage::disk('public')->delete($job->image_path);
        }

        $job->delete();

        return back()->with('success', 'Pekerjaan berhasil dihapus.');
    }

    // Tandai pekerjaan selesai (hanya untuk pemilik pekerjaan/mitra)
    public function complete($id)
    {
        $job = Pekerjaan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($job->is_completed) {
            return back()->with('success', 'Pekerjaan sudah selesai.');
        }

        // Pastikan ada lamaran yang diterima untuk pekerjaan ini
        $hasAccepted = LamaranPekerjaan::where('pekerjaan_id', $job->id)
            ->where('status', 'diterima')
            ->exists();

        if (!$hasAccepted) {
            return back()->with('error', 'Tidak bisa menandai selesai karena belum ada lamaran yang diterima.');
        }

        $job->is_completed = true;
        $job->save();

        return back()->with('success', 'Pekerjaan ditandai selesai.');
    }
}
