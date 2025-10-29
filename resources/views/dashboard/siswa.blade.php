@extends('layouts.app')
@section('content')

<div class="space-y-6">

    @if(session('success'))
    <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
        {{ session('success') }}
    </div>
    @endif

    <div class="bg-gradient-to-r from-blue-400 to-blue-600 text-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold">Halo🙌, {{ $nama }}!</h1>
        <p class="mt-2">Selamat datang di CodingClass! Belajar online jadi mudah dan menyenangkan. Pilih paket belajar, ikuti materi, dan tingkatkan skill kamu setiap hari.</p>

        @if($paketlast)
        <div class="bg-yellow-100 text-yellow-800 p-2 rounded mb-4 mt-4">
            Terakhir kamu melihat paket: <strong>{{ $paketlast }}</strong>
        </div>
        @endif

    </div>

    <div>
        <h2 class="text-xl font-semibold mb-4">Rekomendasi Paket</h2>
        <div class="grid md:grid-cols-3 gap-4">
            @foreach($paketRekomendasi as $paket)
                <div class="bg-white shadow rounded-lg p-4 hover:shadow-lg transition">
                    <h3 class="font-bold text-lg mb-2">{{ $paket->nama_paket }}</h3>
                    <p class="text-gray-600 text-sm">{{ $paket->deskripsi ?? 'Belajar skill baru setiap hari!' }}</p>
                    <a href="{{ route('paket.show', $paket->id) }}" class="inline-block mt-3 px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Lihat Paket</a>
                </div>
            @endforeach
        </div>

        <div class="mt-4 text-center">
            <a href="{{ route('paket.index') }}" class="inline-block px-6 py-2 bg-blue-600 text-white font-semibold rounded shadow hover:bg-blue-700 transition">Read More</a>
        </div>
    </div>

    <div>
        <h2 class="text-xl font-semibold mb-4">Aktivitas Pembelian Terbaru</h2>
        <ul class="bg-white shadow rounded-lg p-4 divide-y divide-gray-200">
            @forelse($transaksiTerbaru as $t)
                <li class="py-2 flex justify-between">
                    <span>{{ $t->nama_paket }}</span>
                    <span class="text-sm text-gray-500">{{ ucfirst($t->status) }} - {{ $t->tanggal }}</span>
                </li>
            @empty
                <li class="py-2 text-gray-500 text-center">Belum ada aktivitas pembelian.</li>
            @endforelse
        </ul>
    </div>

    <div class="bg-yellow-100 p-4 rounded shadow">
        <h4 class="font-semibold mb-2">Tips Hari Ini</h4>
        <p class="text-gray-700">Belajar rutin 30 menit setiap hari lebih efektif daripada belajar lama tapi jarang.</p>
    </div>

    <div>
        <h2 class="text-xl font-semibold mb-4">Testimonial Pengguna</h2>
        <div class="grid md:grid-cols-3 gap-4">
            <div class="bg-white shadow rounded-lg p-4 hover:shadow-lg transition">
                <p class="text-gray-700 mb-2">"Materi sangat mudah dipahami dan lengkap!"</p>
                <p class="font-semibold text-sm text-gray-500">- Rina, Siswa</p>
            </div>
            <div class="bg-white shadow rounded-lg p-4 hover:shadow-lg transition">
                <p class="text-gray-700 mb-2">"Belajar online jadi lebih menyenangkan dan interaktif."</p>
                <p class="font-semibold text-sm text-gray-500">- Andi, Siswa</p>
            </div>
            <div class="bg-white shadow rounded-lg p-4 hover:shadow-lg transition">
                <p class="text-gray-700 mb-2">"Platformnya rapi dan mudah digunakan."</p>
                <p class="font-semibold text-sm text-gray-500">- Maya, Siswa</p>
            </div>
        </div>
    </div>
</div>

@endsection
