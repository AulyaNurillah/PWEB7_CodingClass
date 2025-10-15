@extends('layouts.app')
@section('content')

<h1 class="text-2xl font-bold mb-4">Edit Profil</h1>

<form action="{{ route('pengguna.update', $pengguna->id) }}" method="POST" class="bg-white p-6 rounded shadow w-full max-w-lg">
    @csrf @method('PUT')

    <div class="mb-3">
        <label class="block font-medium mb-1">Nama</label>
        <input type="text" name="nama" value="{{ $pengguna->nama }}" class="border rounded w-full p-2" required>
    </div>

    <div class="mb-3">
        <label class="block font-medium mb-1">Email</label>
        <input type="email" name="email" value="{{ $pengguna->email }}" class="border rounded w-full p-2" required>
    </div>

    <div class="mb-4">
        <label class="block font-medium mb-1">Password Baru (opsional)</label>
        <input type="password" name="password" class="border rounded w-full p-2">
    </div>

    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
    <a href="{{ route('pengguna.index') }}" class="ml-2 text-gray-600 hover:underline">Batal</a>
</form>

@endsection
