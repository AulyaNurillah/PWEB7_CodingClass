<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaController extends Controller
{
    public function index()
    {
        $userId = session('user_id');
        $pengguna = DB::table('pengguna')->where('id', $userId)->first();
        return view('pengguna.index', compact('pengguna'));
    }

    public function edit($id)
    {
        $pengguna = DB::table('pengguna')->where('id', $id)->first();

        if (session('role') !== 'admin' && session('user_id') != $id) {
            abort(403);
        }

        return view('pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $data = [
            'nama' => $request->nama,
            'email' => $request->email,
            'updated_at' => now(),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        DB::table('pengguna')->where('id', $id)->update($data);

        if (session('user_id') == $id) {
            session(['nama' => $data['nama'], 'email' => $data['email']]);
        }

        return redirect()->route('pengguna.index')->with('success', 'Profil diperbarui.');
    }
}
