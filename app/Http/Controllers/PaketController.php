<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaketController extends Controller
{
    public function index() {
        $paket = DB::table('paket_belajar')->get();
        return view('paket.index', compact('paket'));
    }

    public function create() {
        if (session('role') !== 'admin') abort(403);
        return view('paket.create');
    }

    public function store(Request $request) {
        if (session('role') !== 'admin') abort(403);
        DB::table('paket_belajar')->insert([
            'nama_paket' => $request->nama_paket,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect()->route('paket.index')->with('success', 'Paket ditambahkan.');
    }

    public function edit($id) {
        if (session('role') !== 'admin') abort(403);
        $paket = DB::table('paket_belajar')->where('id', $id)->first();
        return view('paket.edit', compact('paket'));
    }

    public function update(Request $request, $id) {
        if (session('role') !== 'admin') abort(403);
        DB::table('paket_belajar')->where('id', $id)->update([
            'nama_paket' => $request->nama_paket,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'updated_at' => now(),
        ]);
        return redirect()->route('paket.index')->with('success', 'Paket diperbarui.');
    }

    public function destroy($id) {
        if (session('role') !== 'admin') abort(403);
        DB::table('paket_belajar')->where('id', $id)->delete();
        return redirect()->route('paket.index')->with('success', 'Paket dihapus.');
    }

    public function show($id)
    {
        $paket = DB::table('paket_belajar')->where('id', $id)->first();
        if (!$paket) abort(404);

        return view('paket.show', compact('paket'));
    }
}
