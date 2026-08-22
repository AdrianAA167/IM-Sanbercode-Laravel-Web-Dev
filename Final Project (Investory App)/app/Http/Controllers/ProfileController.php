<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * GET /profile
     * Menampilkan halaman profile milik user yang sedang login.
     * Kalau belum punya profile, tampil dalam mode edit langsung (karena belum ada apa-apa untuk dilihat).
     * Kalau sudah punya, tampil dalam mode lihat (read-only) sampai user klik tombol Edit.
     */
    public function edit()
    {
        $profile = auth()->user()->profile;

        return view('pages.profile.edit', compact('profile'));
    }

    /**
     * PUT /profile
     * Membuat profile baru jika belum ada, atau update jika sudah ada.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'first_name'    => 'required|string|max:255',
            'last_name'     => 'required|string|max:255',
            'gender'        => 'required|in:Male,Female,Other',
            'nationality'   => 'required|string|max:255',
            'languages'     => 'nullable|array',
            'languages.*'   => 'string',
            'age'           => 'required|integer|min:1|max:150',
            'bio'           => 'required|string',
        ]);

        $isCreating = auth()->user()->profile === null;

        auth()->user()->profile()->updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return redirect()->route('profile.edit')
            ->with('success', $isCreating ? 'Berhasil buat profile.' : 'Berhasil update profile.');
    }
}
