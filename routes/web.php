<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\socialiteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PekerjaanController;
use App\Http\Controllers\LamaranController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    $pekerjaan = \App\Models\Pekerjaan::where('is_completed', false)->latest()->take(4)->get();
    $lamaranByJobId = [];
    $lamaranCountByJobId = [];

    if (Auth::check() && Auth::user()) {
        $user = Auth::user();
        if ($user->role === 'pekerja') {
            $lamaranByJobId = \App\Models\LamaranPekerjaan::where('pekerja_id', Auth::id())
                ->whereIn('pekerjaan_id', $pekerjaan->pluck('id'))
                ->pluck('status', 'pekerjaan_id')
                ->toArray();
        } elseif ($user->role === 'mitra') {
            // Untuk mitra, ambil jumlah lamaran per pekerjaan
            $lamaranCountByJobId = \App\Models\LamaranPekerjaan::whereIn('pekerjaan_id', $pekerjaan->pluck('id'))
                ->whereHas('pekerjaan', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->selectRaw('pekerjaan_id, COUNT(*) as count')
                ->groupBy('pekerjaan_id')
                ->pluck('count', 'pekerjaan_id')
                ->toArray();
        }
    }

    return view('welcome', [
        'pekerjaan' => $pekerjaan,
        'lamaranByJobId' => $lamaranByJobId,
        'lamaranCountByJobId' => $lamaranCountByJobId
    ]);
});

Route::get('/redirect', [socialiteController::class, 'redirect'])->name('redirect')->middleware('guest');
Route::get('/callback', [socialiteController::class, 'callback'])->name('callback')->middleware('guest');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
});
Route::post('/logout', [socialiteController::class, 'logout'])->name('logout')->middleware('auth');
// Login page route to render resources/views/login.php
Route::view('/login', 'login');
// Also support /login.php for direct link compatibility
Route::view('/login.php', 'login');
// Register page route to render resources/views/register.php
Route::view('/register', 'register');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware('guest');

Route::get('/pekerjaan', function () {
    $pekerjaan = \App\Models\Pekerjaan::where('is_completed', false)->paginate(10);
    $lamaranIds = \App\Models\LamaranPekerjaan::where('pekerja_id', Auth::id())
        ->pluck('pekerjaan_id')
        ->toArray();
    return view('daftarkerja', ['pekerjaan' => $pekerjaan, 'lamaranIds' => $lamaranIds]);
})->middleware(['auth', 'pekerja'])->name('pekerjaan');

Route::get('/pekerjaan/{id}/image', [PekerjaanController::class, 'publicImage'])->name('pekerjaan.image.public');

// Routes untuk lamaran pekerja
Route::middleware(['auth', 'pekerja'])->group(function () {
    Route::post('/pekerjaan/{id}/lamar', [LamaranController::class, 'store'])->name('lamar.pekerjaan');
    Route::get('/pekerja/lamaran', [LamaranController::class, 'myApplications'])->name('pekerja.lamaran');
});


Route::middleware(['auth', 'mitra'])->group(function () {
    Route::get('/mitra/dashboard', [PekerjaanController::class, 'index'])->name('mitra.dashboard');

    Route::get('/mitra/pekerjaan/create', [PekerjaanController::class, 'create'])->name('pekerjaan.create');
    Route::post('/mitra/pekerjaan', [PekerjaanController::class, 'store'])->name('pekerjaan.store');
    Route::get('/mitra/pekerjaan/{id}/image', [PekerjaanController::class, 'image'])->name('pekerjaan.image');
    Route::get('/mitra/pekerjaan/{id}/edit', [PekerjaanController::class, 'edit'])->name('pekerjaan.edit');
    Route::put('/mitra/pekerjaan/{id}', [PekerjaanController::class, 'update'])->name('pekerjaan.update');
    Route::delete('/mitra/pekerjaan/{id}', [PekerjaanController::class, 'destroy'])->name('pekerjaan.destroy');

    // Routes untuk lamaran mitra
    Route::get('/mitra/lamaran', [LamaranController::class, 'index'])->name('mitra.lamaran');
    Route::put('/mitra/lamaran/{id}', [LamaranController::class, 'update'])->name('lamaran.update');
});

// Chat routes (auth only). Authorization to specific lamaran is handled in controller
Route::middleware(['auth'])->group(function () {
    Route::get('/chat/{lamaran}', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/{lamaran}', [ChatController::class, 'store'])->name('chat.store');
});

// Tambahan: rute pengajuan mitra dan admin
Route::middleware(['auth', 'pekerja'])->group(function () {
    Route::post('/pekerja/mitra/apply', [\App\Http\Controllers\MitraApplicationController::class, 'store'])->name('mitra.apply');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/profil/toggle-role', [\App\Http\Controllers\MitraApplicationController::class, 'toggleRole'])->name('profile.toggleRole');
});

Route::middleware(['auth', \App\Http\Middleware\EnsureUserIsAdmin::class])->group(function () {
    Route::get('/admin/dashboard', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/mitra-applications/{application}/approve', [\App\Http\Controllers\AdminController::class, 'approve'])->name('admin.mitra.approve');
    Route::post('/admin/mitra-applications/{application}/reject', [\App\Http\Controllers\AdminController::class, 'reject'])->name('admin.mitra.reject');
});

// Tambahan: penandaan pekerjaan selesai oleh mitra
Route::middleware(['auth', 'mitra'])->group(function () {
    Route::post('/mitra/pekerjaan/{id}/complete', [\App\Http\Controllers\PekerjaanController::class, 'complete'])->name('pekerjaan.complete');
});
// Contact form submission (public)
Route::post('/contact', [\App\Http\Controllers\ContactMessageController::class, 'store'])->name('contact.store');

// Admin - Contact messages
Route::middleware(['auth', \App\Http\Middleware\EnsureUserIsAdmin::class])->group(function () {
    Route::get('/admin/messages', [\App\Http\Controllers\ContactMessageController::class, 'index'])->name('admin.messages');
    Route::post('/admin/messages/{message}/respond', [\App\Http\Controllers\ContactMessageController::class, 'respond'])->name('admin.messages.respond');
});
