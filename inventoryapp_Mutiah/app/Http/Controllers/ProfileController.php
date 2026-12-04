<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class ProfileController extends Controller
{
    // Menampilkan profil user
    public function index()
    {
        $profile = Auth::user()->profile;

        return view('profile.index', compact('profile'));
    }

    // Menampilkan form tambah/edit profil
    public function edit()
    {
        $profile = Auth::user()->profile;

        return view('profile.edit', compact('profile'));
    }

    // Menyimpan profil
    public function update(Request $request)
    {
        $request->validate([
            'age' => 'required|integer|min:1',
            'bio' => 'required|string',
        ]);

        $user = Auth::user();

$user->profile()->updateOrCreate(
    ['user_id' => $user->id],
    [
        'age' => $request->age,
        'bio' => $request->bio,
    ]
);

        return redirect()->route('profile.index')
            ->with('success', 'Profil berhasil disimpan!');
    }
}