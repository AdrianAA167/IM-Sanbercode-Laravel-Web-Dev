<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FormController extends Controller
{
    /**
     * Menampilkan halaman Register ('/register') yang berisi form.
     */
    public function register()
    {
        return view('pages.register');
    }

    /**
     * Menerima data dari form Register (POST) lalu menampilkan
     * halaman Welcome ('/welcome') dengan membawa data nama depan
     * dan nama belakang (serta data lain jika ada).
     */
    public function welcome(Request $request)
    {
        $validated = $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'required|string|max:255',
            'gender'       => 'nullable|string',
            'nationality'  => 'nullable|string',
            'languages'    => 'nullable|array',
            'bio'          => 'nullable|string',
        ]);

        return view('pages.welcome', [
            'first_name'  => $validated['first_name'],
            'last_name'   => $validated['last_name'],
            'gender'      => $validated['gender'] ?? null,
            'nationality' => $validated['nationality'] ?? null,
            'languages'   => $validated['languages'] ?? [],
            'bio'         => $validated['bio'] ?? null,
        ]);
    }
}
