<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Mengambil data pengguna melalui VIEW v_user
        $user = DB::selectOne(
            "SELECT
                id_user AS iduser,
                username,
                password,
                nama_role
             FROM v_user
             WHERE username = ?",
            [$request->username]
        );

        if (!$user) {
            return back()->with('error', 'Username tidak ditemukan.');
        }

        // Memeriksa password
        $passwordValid = password_verify(
            $request->password,
            $user->password
        ) || $request->password === $user->password;

        if (!$passwordValid) {
            return back()->with('error', 'Password salah.');
        }

        // Menyimpan data pengguna ke session
        session([
            'iduser' => $user->iduser,
            'username' => $user->username,
            'nama_role' => $user->nama_role,
        ]);

        return redirect('/dashboard')
            ->with('success', 'Login berhasil.');
    }

    public function logout()
    {
        session()->flush();

        return redirect('/login')
            ->with('success', 'Berhasil logout.');
    }
}
