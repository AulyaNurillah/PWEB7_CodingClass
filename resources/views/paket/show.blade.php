@extends('layouts.app')
@section('content')

<div class="max-w-2xl mx-auto space-y-6">

    <div class="bg-white shadow rounded-lg p-6">
        @if($paket)
            <h1 class="text-2xl font-bold mb-2">{{ $paket->nama_paket }}</h1>
            <p class="text-gray-700 mb-4">{{ $paket->deskripsi }}</p>
            <p class="font-semibold text-lg mb-4">Harga: Rp {{ number_format($paket->harga, 0, ',', '.') }}</p>

            <form action="{{ route('transaksi.store') }}" method="POST">
                @csrf
                <input type="hidden" name="paket_id" value="{{ $paket->id }}">
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 transition">Beli Paket</button>
            </form>
        @else
            <p class="text-red-600">Paket tidak ditemukan.</p>
        @endif

        <a href="{{ route('dashboard.siswa') }}" class="inline-block mt-4 text-blue-500 hover:underline">&larr; Kembali ke Dashboard</a>
    </div>

</div>

@endsection
