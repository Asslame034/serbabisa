<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContactMessageController extends Controller
{
    // Store from public form
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:191'],
            'email' => ['required','email','max:191'],
            'phone' => ['nullable','string','max:50'],
            'subject' => ['nullable','string','max:191'],
            'message' => ['required','string','max:5000'],
        ]);

        ContactMessage::create($data);

        return back()->with('success', 'Pesan Anda telah terkirim. Terima kasih!');
    }

    // Admin listing
    public function index()
    {
        $messages = ContactMessage::orderByDesc('created_at')->paginate(20);
        return view('admin.messages', compact('messages'));
    }

    // Mark as responded
    public function respond(ContactMessage $message)
    {
        if (!$message->responded_at) {
            $message->responded_at = now();
            $message->responded_by = Auth::id();
            $message->save();
        }
        return back()->with('success', 'Pesan ditandai sudah ditanggapi.');
    }
}
