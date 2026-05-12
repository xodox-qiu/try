<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    /**
     * Tampilkan form edit profil
     */
    public function edit()
    {
        $user = Auth::user();
        return view("livewire.profile.edit-profile-form", compact("user"));
    }

    /**
     * Proses update profil
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validasi input
        $request->validate([
            "name" => "required|string|max:255",
            "alamat" => "required|string|max:255",
            "password" => "nullable|string|min:6|confirmed",
        ]);

        // Update data
        $user->name = $request->name;
        $user->alamat = $request->alamat;

        // Jika password diisi, update juga
        if ($request->filled("password")) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()
            ->route("profile.edit")
            ->with("success", "Profil berhasil diperbarui.");
    }
}
