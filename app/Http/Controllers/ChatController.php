<?php

namespace App\Http\Controllers;

use App\Models\LamaranPekerjaan;
use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    private function authorizeLamaran($lamaran)
    {
        $userId = auth()->id();
        // mitra pemilik pekerjaan atau pekerja pelamar
        if ($lamaran->pekerjaan->user_id !== $userId && $lamaran->pekerja_id !== $userId) {
            abort(403, 'Tidak memiliki akses ke percakapan ini');
        }
    }

    public function index($lamaranId)
    {
        $lamaran = LamaranPekerjaan::with('pekerjaan')->findOrFail($lamaranId);
        $this->authorizeLamaran($lamaran);

        $messages = Message::with('sender')
            ->where('lamaran_id', $lamaran->id)
            ->orderBy('created_at')
            ->get()
            ->map(function ($m) {
                return [
                    'id' => $m->id,
                    'sender_id' => $m->sender_id,
                    'sender_name' => optional($m->sender)->name,
                    'body' => $m->body,
                    'created_at' => $m->created_at->format('H:i d M Y'),
                ];
            });

        return response()->json(['messages' => $messages]);
    }

    public function store(Request $request, $lamaranId)
    {
        $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $lamaran = LamaranPekerjaan::with('pekerjaan')->findOrFail($lamaranId);
        $this->authorizeLamaran($lamaran);

        $message = Message::create([
            'lamaran_id' => $lamaran->id,
            'sender_id' => auth()->id(),
            'body' => $request->input('body'),
        ]);

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'sender_id' => $message->sender_id,
                'sender_name' => optional($message->sender)->name,
                'body' => $message->body,
                'created_at' => $message->created_at->format('H:i d M Y'),
            ],
        ]);
    }
}
