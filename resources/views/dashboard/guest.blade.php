@extends('layouts.app')

@section('content')

<div class="bg-blue-100 p-6 rounded-lg shadow mb-6 text-center">
    <h1 class="text-2xl font-bold text-blue-800">Selamat Datang di CodingClass!</h1>
    <p class="text-gray-700 mt-2">Hai {{ $nama }} 👋 Yuk lihat paket belajar terbaru kami di bawah ini.</p>
</div>

{{-- Rekomendasi Paket --}}
<h2 class="text-xl font-semibold mb-4">Rekomendasi Paket Belajar</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($paketRekomendasi as $paket)
        <div class="bg-white shadow-lg rounded-xl p-5 transition hover:shadow-xl">
            <h3 class="text-lg font-bold mb-2">{{ $paket->nama_paket }}</h3>
            <p class="text-gray-600 mb-3">{{ Str::limit($paket->deskripsi, 80) }}</p>
            <p class="text-blue-600 font-semibold mb-4">Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>

            {{-- <a href="{{ route('paket.addToCart', $paket->id) }}"
               class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">
               Tambah ke Keranjang
            </a> --}}
        </div>
    @endforeach
</div>

{{-- Tombol Lihat Keranjang --}}
{{-- <div class="text-center mt-8">
    <a href="{{ route('paket.cart') }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition">
        Lihat Keranjang
    </a>
</div> --}}

{{-- Tips Belajar --}}
<div class="bg-yellow-100 text-yellow-800 p-4 rounded-lg mt-10 text-center shadow">
    <strong>Tips Hari Ini:</strong> Belajar rutin 30 menit setiap hari lebih efektif daripada belajar lama tapi jarang.
</div>

@endsection
