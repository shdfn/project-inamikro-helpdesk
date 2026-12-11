<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        // ⭐ Validasi Email dihapus dari sini
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|unique:users,username,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ], [
            'password.min' => 'Kata sandi minimal harus 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // ⭐ Email dihapus dari array $data agar tidak terupdate
        $data = [
            'name' => $request->name,
            'username' => $request->username,
        ];

        // Jika password diisi, update password-nya
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Jika request datang dari pop-up modal, hilangkan status temporary
        if ($request->has('clear_temporary')) {
            $data['is_temporary_password'] = false;
        }

        $user->update($data);

        // Jika berasal dari pop-up, arahkan ke dashboard dengan pesan sukses
        if ($request->has('clear_temporary')) {
            $route = match ($user->role) {
                'mentor' => 'mentor.dashboard',
                'it_support' => 'it.dashboard',
                'kepala_it' => 'kepala.dashboard',
                default => 'login',
            };
            
            return redirect()->route($route)
                ->with('success', 'Kata sandi berhasil diperbarui. Akun Anda sekarang aman.');
        }

        return back()->with('success', 'Profil berhasil diupdate.');
    }
}