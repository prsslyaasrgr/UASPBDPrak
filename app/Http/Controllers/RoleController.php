<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    // Menampilkan daftar role.
    public function index()
    {
        $role = DB::select(
            "SELECT idrole AS id_role, nama_role
             FROM role
             ORDER BY idrole"
        );

        return view('role.index', compact('role'));
    }

    // Menambahkan role baru.
    public function store(Request $request)
    {
        try {
            DB::insert(
                'INSERT INTO role (idrole, nama_role) VALUES (?, ?)',
                [$request->idrole, $request->nama_role]
            );

            return redirect('/role')->with('success', 'Role berhasil ditambah');
        } catch (\Exception $e) {
            return redirect('/role')->with('error', 'Gagal menambah role: ID mungkin sudah dipakai');
        }
    }

    // Mengubah nama role berdasarkan ID.
    public function update(Request $request, $id)
    {
        DB::update(
            'UPDATE role SET nama_role = ? WHERE idrole = ?',
            [$request->nama_role, $id]
        );

        return redirect('/role')->with('success', 'Role berhasil diubah');
    }

    // Menghapus role jika belum digunakan oleh user.
    public function destroy($id)
    {
        try {
            DB::delete('DELETE FROM role WHERE idrole = ?', [$id]);

            return redirect('/role')->with('success', 'Role berhasil dihapus');
        } catch (\Exception $e) {
            return redirect('/role')->with('error', 'Role tidak bisa dihapus karena masih dipakai user');
        }
    }
}
