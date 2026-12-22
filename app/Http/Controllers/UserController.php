<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    // Menampilkan daftar user melalui VIEW v_user.
    public function index()
    {
        $user = DB::select(
            "SELECT
                id_user,
                username AS username_user,
                id_role,
                nama_role
             FROM v_user
             ORDER BY id_user"
        );

        // Mengambil daftar role melalui VIEW v_role.
        $role = DB::select(
            "SELECT
                id_role,
                nama_role
             FROM v_role
             ORDER BY id_role"
        );

        return view('user.index', compact('user', 'role'));
    }

    // Menambahkan user baru.
    public function store(Request $request)
    {
        try {
            DB::insert(
                'INSERT INTO `user`
                    (iduser, username, password, idrole)
                 VALUES (?, ?, ?, ?)',
                [
                    $request->iduser,
                    $request->username,
                    $request->password,
                    $request->idrole
                ]
            );

            return redirect('/user')
                ->with('success', 'User berhasil ditambah');

        } catch (\Exception $e) {
            return redirect('/user')
                ->with('error', 'Gagal menambah user: ID sudah dipakai atau data tidak valid');
        }
    }

    // Mengubah username dan role user.
    public function update(Request $request, $id)
    {
        DB::update(
            'UPDATE `user`
             SET username = ?, idrole = ?
             WHERE iduser = ?',
            [
                $request->username,
                $request->idrole,
                $id
            ]
        );

        return redirect('/user')
            ->with('success', 'User berhasil diubah');
    }

    // Menghapus user.
    public function destroy($id)
    {
        try {
            DB::delete(
                'DELETE FROM `user` WHERE iduser = ?',
                [$id]
            );

            return redirect('/user')
                ->with('success', 'User berhasil dihapus');

        } catch (\Exception $e) {
            return redirect('/user')
                ->with('error', 'User tidak bisa dihapus karena sudah dipakai transaksi');
        }
    }
}
