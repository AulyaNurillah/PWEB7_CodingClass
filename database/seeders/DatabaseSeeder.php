<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Pengguna;

class DatabaseSeeder extends Seeder {
    public function run() {
        Pengguna::create([
            'nama'=>'Admin CodingClass',
            'email'=>'admin@codingclass.com',
            'password'=>Hash::make('admin123'),
            'role'=>'admin'
        ]);
        Pengguna::create([
            'nama'=>'Siswa Contoh',
            'email'=>'siswa@codingclass.com',
            'password'=>Hash::make('siswa123'),
            'role'=>'siswa'
        ]);

        DB::table('paket_belajar')->insert([
            ['nama_paket'=>'Belajar PHP Dasar','deskripsi'=>'Dasar PHP & sintaks','harga'=>150000,'created_at'=>now(),'updated_at'=>now()],
            ['nama_paket'=>'Laravel Fundamental','deskripsi'=>'Membangun aplikasi web dengan Laravel','harga'=>250000,'created_at'=>now(),'updated_at'=>now()],
            ['nama_paket'=>'Belajar JavaScript','deskripsi'=>'Dasar JavaScript untuk interaktif website','harga'=>150000,'created_at'=>now(),'updated_at'=>now()],
            ['nama_paket'=>'Belajar React JS','deskripsi'=>'Membuat UI modern dengan React','harga'=>200000,'created_at'=>now(),'updated_at'=>now()],
            ['nama_paket'=>'Belajar HTML & CSS','deskripsi'=>'Membuat tampilan website dasar','harga'=>100000,'created_at'=>now(),'updated_at'=>now()],
            ['nama_paket'=>'Belajar SQL & Database','deskripsi'=>'Belajar database dan query dasar','harga'=>150000,'created_at'=>now(),'updated_at'=>now()],
            ['nama_paket'=>'Belajar Git & Version Control','deskripsi'=>'Manajemen versi project dengan Git','harga'=>100000,'created_at'=>now(),'updated_at'=>now()],
            ['nama_paket'=>'Belajar Vue JS','deskripsi'=>'Framework front-end populer','harga'=>200000,'created_at'=>now(),'updated_at'=>now()],
        ]);

    }
}
