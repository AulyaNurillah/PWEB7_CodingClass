<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function admin()
    {
        $nama = session('nama');

        $totalPaket = DB::table('transaksi')->count();
        $selesai = DB::table('transaksi')->where('status', 'selesai')->count();
        $menunggu = DB::table('transaksi')->where('status', 'menunggu')->count();

        $penggunaAktif = DB::table('pengguna')->where('role', 'siswa')->count();

        return view('dashboard.admin', compact('nama','totalPaket','selesai','menunggu','penggunaAktif'));
    }

    public function siswa()
    {
        $userId = session('user_id');
        $nama = session('nama');

        $paketRekomendasi = DB::table('paket_belajar')
            ->orderBy('created_at','desc')
            ->limit(3)
            ->get();

        $transaksiTerbaru = DB::table('transaksi')
            ->join('paket_belajar', 'transaksi.paket_id', '=', 'paket_belajar.id')
            ->join('pengguna', 'transaksi.pengguna_id', '=', 'pengguna.id')
            ->where('transaksi.pengguna_id', $userId)
            ->select('transaksi.*','paket_belajar.nama_paket','pengguna.nama')
            ->orderBy('transaksi.created_at','desc')
            ->limit(5)
            ->get();

        return view('dashboard.siswa', compact('nama','paketRekomendasi','transaksiTerbaru'));
    }

    public function index()
    {
        $role = session('role');

        if ($role === 'admin') {
            return redirect()->route('dashboard.admin');
        } else {
            return redirect()->route('dashboard.siswa');
        }
    }
}
