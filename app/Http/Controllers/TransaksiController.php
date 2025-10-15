<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index()
    {
        $role = session('role');
        $userId = session('user_id');

        if ($role === 'admin') {
            $transaksi = DB::table('transaksi')
                ->join('pengguna', 'transaksi.pengguna_id', '=', 'pengguna.id')
                ->join('paket_belajar', 'transaksi.paket_id', '=', 'paket_belajar.id')
                ->select('transaksi.*', 'pengguna.nama', 'paket_belajar.nama_paket')
                ->get();
        } else {
            $transaksi = DB::table('transaksi')
                ->join('paket_belajar', 'transaksi.paket_id', '=', 'paket_belajar.id')
                ->where('transaksi.pengguna_id', $userId)
                ->select('transaksi.*', 'paket_belajar.nama_paket')
                ->get();
        }

        return view('transaksi.index', compact('transaksi'));
    }

    public function store(Request $request)
    {
        $userId = session('user_id');
        $paketId = $request->paket_id;

        DB::table('transaksi')->insert([
            'pengguna_id' => $userId,
            'paket_id' => $paketId,
            'tanggal' => now()->toDateString(),
            'status' => 'menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('dashboard.siswa')->with('success', 'Paket berhasil dibeli!');
    }

    public function updateStatus($id)
    {
        if (session('role') !== 'admin') abort(403);

        DB::table('transaksi')->where('id', $id)->update([
            'status' => 'selesai',
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Status transaksi diperbarui.');
    }

    public function destroy($id)
    {
        if (session('role') !== 'admin') abort(403);

        DB::table('transaksi')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Transaksi dihapus.');
    }
}
