<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MitraApplication;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;
use App\Models\User;
use App\Models\ContactMessage;

class AdminController extends Controller
{
    public function index()
    {
        $pending = MitraApplication::with('user')
            ->where('status', 'pending')
            ->orderByDesc('created_at')
            ->get();
        $recent = MitraApplication::with(['user','approver'])
            ->whereIn('status', ['approved','rejected'])
            ->orderByDesc('approved_at')
            ->limit(20)
            ->get();
        $countPekerja = User::where('role','pekerja')->count();
        $countMitra = User::where('role','mitra')->count();
        $countAdmin = User::where('role','admin')->count();

        $pekerjaSample = User::where('role','pekerja')->latest('id')->limit(10)->get(['id','name','email','created_at']);
        $mitraSample = User::where('role','mitra')->latest('id')->limit(10)->get(['id','name','email','created_at']);

        // Contact messages summary and list for dashboard tab
        $countMessages = ContactMessage::count();
        $countMessagesPending = ContactMessage::whereNull('responded_at')->count();
        $countMessagesResponded = ContactMessage::whereNotNull('responded_at')->count();
        $messages = ContactMessage::with('responder')->orderByDesc('created_at')->limit(25)->get();

        return view('admin.dashboard', compact(
            'pending', 'recent', 'countPekerja', 'countMitra', 'countAdmin', 'pekerjaSample', 'mitraSample',
            'messages', 'countMessages', 'countMessagesPending', 'countMessagesResponded'
        ));
    }

    public function approve(Request $request, MitraApplication $application)
    {
        if ($application->status !== 'pending') {
            return back()->with('error', 'Aplikasi sudah diproses.');
        }
        $application->status = 'approved';
        $application->approved_by = Auth::id();
        $application->approved_at = now();
        $application->save();
        return back()->with('success', 'Aplikasi mitra disetujui.');
    }

    public function reject(Request $request, MitraApplication $application)
    {
        if ($application->status !== 'pending') {
            return back()->with('error', 'Aplikasi sudah diproses.');
        }
        $application->status = 'rejected';
        $application->approved_by = Auth::id();
        $application->approved_at = now();
        $application->save();
        return back()->with('success', 'Aplikasi mitra ditolak.');
    }
}
