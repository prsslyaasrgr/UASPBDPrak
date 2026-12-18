<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        if (session()->has('iduser')) {
            return redirect('/dashboard');
        }

        return view('auth.login');
    }

    // Memeriksa username dan password
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Mengambil data user dan role dari database
        $user = DB::selectOne(
            "SELECT u.iduser, u.username, u.password, r.nama_role
             FROM `user` u
             JOIN role r ON r.idrole = u.idrole
             WHERE u.username = ?",
            [$request->username]
        );

        if (!$user) {
            return back()->withInput()->with('error', 'Username atau password salah.');
        }

        // Mendukung password lama berbentuk teks dan password hash
        $passwordBenar = $user->password === $request->password
            || password_verify($request->password, $user->password);

        if (!$passwordBenar) {
            return back()->withInput()->with('error', 'Username atau password salah.');
        }

        // Membuat session login
        $request->session()->regenerate();

        session([
            'iduser' => $user->iduser,
            'username' => $user->username,
            'nama_role' => $user->nama_role,
        ]);

        return redirect('/dashboard');
    }

    // Mengakhiri sesi login
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}
