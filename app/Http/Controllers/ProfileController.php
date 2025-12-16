<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\MitraApplication;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $application = null;
        if ($user) {
            $application = MitraApplication::where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->first();
        }
        return view('profil', ['user' => $user, 'mitraApplication' => $application]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'title' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'about_me' => ['nullable', 'string', 'max:2000'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');

            $dir = public_path('uploads/avatars');
            if (!File::exists($dir)) {
                File::makeDirectory($dir, 0755, true);
            }

            $filename = 'avatar_' . Str::random(16) . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);

            if (!empty($user->profile_image)) {
                $oldPath = public_path($user->profile_image);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $validated['profile_image'] = 'uploads/avatars/' . $filename;
        }

        $user->first_name = $validated['first_name'];
        $user->last_name = $validated['last_name'];
        $user->title = $validated['title'] ?? null;
        $user->about_me = $validated['about_me'] ?? null;
        $user->email = $validated['email'];
        $user->name = trim(($validated['first_name'] ?? '') . ' ' . ($validated['last_name'] ?? ''));

        if (array_key_exists('profile_image', $validated)) {
            $user->profile_image = $validated['profile_image'];
        }

        $user->save();

        return redirect()->route('profile.show')->with('status', 'Profil berhasil diperbarui.');
    }
}
