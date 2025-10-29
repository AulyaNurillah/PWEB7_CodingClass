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

    // implemntasi session ada di fitur ini
    public function siswa()
    {
        $userId = session('user_id');
        $nama = session('nama');

        if (!session()->has('dashboard_counter'))
        {
            session(['dashboard_counter' => 1]);
        }
        else
        {
            session(['dashboard_counter' => session('dashboard_counter') + 1]);
        }

        $counter = session('dashboard_counter');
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

        $paketlast = request()->cookie('view_last_paket');

        return view('dashboard.siswa', compact('nama','paketRekomendasi','transaksiTerbaru', 'paketlast'));
    }

    public function index()
    {
        $role = session('role');

        if ($role === 'admin') {
            return redirect()->route('dashboard.admin');
        } elseif ($role === 'siswa') {
            return redirect()->route('dashboard.siswa');
        } else {
            return redirect()->route('dashboard.guest');
        }
    }

    public function guest()
    {
        $nama = 'Pengunjung';
        $paketRekomendasi = DB::table('paket_belajar')->orderBy('created_at','desc')->limit(3)->get();

        return view('dashboard.guest', compact('nama', 'paketRekomendasi'));
    }
}
