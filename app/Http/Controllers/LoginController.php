<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('login-daftar'); // sesuaikan nama file di resources/views
    }

    public function login(Request $request)
    {
        $request->merge(json_decode($request->getContent(), true));

        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        // Bandingkan hash SHA-512 secara manual
        if ($user && hash('sha512', $request->password) === $user->password) {
            Auth::login($user);
            return response()->json(['message' => 'Login berhasil', 'redirect' => '/'.$user->name ]);
        }

        return response()->json(['message' => 'Email atau password salah'], 401);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login'); // atau ke halaman mana pun setelah logout
    }

}
