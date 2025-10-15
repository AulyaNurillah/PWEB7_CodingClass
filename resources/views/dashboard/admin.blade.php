@extends('layouts.app')
@section('content')

<div class="space-y-6">

    <div class="bg-gradient-to-r from-green-400 to-green-600 text-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold">Halo🙌, Admin {{ $nama }}!</h1>
        <p class="mt-1">Ini adalah ringkasan transaksi dan paket di platform.</p>
    </div>

    <div class="grid md:grid-cols-4 gap-4 mt-4">
        <div class="bg-white shadow rounded-lg p-6 text-center hover:shadow-lg transition">
            <p class="text-gray-500">Total Transaksi</p>
            <p class="text-2xl font-bold mt-2">{{ $totalPaket }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-6 text-center hover:shadow-lg transition">
            <p class="text-gray-500">Transaksi Selesai</p>
            <p class="text-2xl font-bold mt-2 text-green-500">{{ $selesai }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-6 text-center hover:shadow-lg transition">
            <p class="text-gray-500">Transaksi Menunggu</p>
            <p class="text-2xl font-bold mt-2 text-yellow-500">{{ $menunggu }}</p>
        </div>
        <div class="bg-white shadow rounded-lg p-6 text-center hover:shadow-lg transition">
            <p class="text-gray-500">Pengguna Aktif</p>
            <p class="text-2xl font-bold mt-2 text-blue-500">{{ $penggunaAktif }}</p>
        </div>
    </div>

</div>

@endsection
