@extends('layouts.app')
@section('content')

<h1 class="text-2xl font-bold mb-4">Edit Paket</h1>

<form action="{{ route('paket.update', $paket->id) }}" method="POST" class="bg-white p-6 rounded shadow w-full max-w-lg">
    @csrf @method('PUT')

    <div class="mb-3">
        <label class="block font-medium mb-1">Nama Paket</label>
        <input type="text" name="nama_paket" value="{{ $paket->nama_paket }}" class="border rounded w-full p-2" required>
    </div>

    <div class="mb-3">
        <label class="block font-medium mb-1">Deskripsi</label>
        <textarea name="deskripsi" class="border rounded w-full p-2" required>{{ $paket->deskripsi }}</textarea>
    </div>

    <div class="mb-4">
        <label class="block font-medium mb-1">Harga (Rp)</label>
        <input type="number" name="harga" value="{{ $paket->harga }}" class="border rounded w-full p-2" required>
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
    <a href="{{ route('paket.index') }}" class="ml-2 text-gray-600 hover:underline">Batal</a>
</form>

@endsection
