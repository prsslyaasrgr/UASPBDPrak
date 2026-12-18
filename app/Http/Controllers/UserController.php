<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // Menampilkan daftar user beserta nama role.
    public function index()
    {
        $user = DB::select(
            "SELECT u.iduser AS id_user, u.username AS username_user,
                    u.idrole AS id_role, r.nama_role AS nama_role
             FROM `user` u
             LEFT JOIN role r ON u.idrole = r.idrole
             ORDER BY u.iduser"
        );

        // Mengambil daftar role untuk pilihan pada form.
        $role = DB::select("SELECT idrole AS id_role, nama_role FROM role ORDER BY idrole");

        return view('user.index', compact('user', 'role'));
    }

    // Menambahkan user baru.
    public function store(Request $request)
    {
        try {
            DB::insert(
                'INSERT INTO `user` (iduser, username, password, idrole) VALUES (?, ?, ?, ?)',
                [$request->iduser, $request->username, $request->password, $request->idrole]
            );

            return redirect('/user')->with('success', 'User berhasil ditambah');
        } catch (\Exception $e) {
            return redirect('/user')->with('error', 'Gagal menambah user: ID sudah dipakai atau password kurang dari 6 karakter');
        }
    }

    // Mengubah username dan role user.
    public function update(Request $request, $id)
    {
        DB::update(
            'UPDATE `user` SET username = ?, idrole = ? WHERE iduser = ?',
            [$request->username, $request->idrole, $id]
        );

        return redirect('/user')->with('success', 'User berhasil diubah');
    }

    // Menghapus user jika belum digunakan dalam transaksi.
    public function destroy($id)
    {
        try {
            DB::delete('DELETE FROM `user` WHERE iduser = ?', [$id]);

            return redirect('/user')->with('success', 'User berhasil dihapus');
        } catch (\Exception $e) {
            return redirect('/user')->with('error', 'User tidak bisa dihapus karena sudah dipakai transaksi');
        }
    }
}
