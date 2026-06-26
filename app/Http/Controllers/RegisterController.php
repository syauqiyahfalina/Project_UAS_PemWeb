<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Password tidak cocok.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        // 1. Buat User baru
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Hubungkan pelanggan dengan user_id yang baru dibuat
        Pelanggan::create([
            'user_id' => $user->id,
            'nama_pelanggan' => $validated['name'],
            'email' => $validated['email'],
            'alamat' => '-',
        ]);

        // 3. Login otomatis
        Auth::login($user);

        return redirect('/')->with('success', 'Akun berhasil dibuat dan Anda sudah login!');
    }
}