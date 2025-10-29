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
        if (!$paket)
        {
            return redirect()->route('paket.index')->with('error', 'Paket tidak ditemukan.');
        }

        cookie()->queue('view_last_paket', $paket->nama_paket, 60);

        return view('paket.show', compact('paket'));
    }

    public function addToCart($id)
    {
        $paket = DB::table('paket_belajar')->where('id', $id)->first();

        if (!$paket)
        {
            return redirect()->route('paket.index')->with('error', 'Paket tidak ditemukan.');
        }

        $cart = session('cart', []);

        $cart[$id] = [
            'id' => $paket->id,
            'nama_paket' => $paket->nama_paket,
            'harga' => $paket->harga,
        ];

        session(['cart' => $cart]);


        return redirect()->route('paket.cart')->with('success', 'Paket "' . $paket->nama_paket . '" ditambahkan ke keranjang!');
    }

    public function viewCart()
    {
        $cart = session('cart', []);
        $total = array_sum(array_column($cart, 'harga'));

        return view('paket.cart', compact('cart', 'total'));
    }

    public function clearCart()
    {
        session()->forget('cart');
        return back()->with('success', 'Keranjang berhasil dikosongkan!');
    }

}
