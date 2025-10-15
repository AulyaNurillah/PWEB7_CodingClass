@extends('layouts.app')
@section('content')

<h1 class="text-2xl font-bold mb-4">Profil Pengguna</h1>

<div class="bg-white p-6 rounded shadow w-full max-w-lg">
    <p class="mb-2"><strong>Nama:</strong> {{ session('nama') }}</p>
    <p class="mb-2"><strong>Email:</strong> {{ session('email') }}</p>
    <p class="mb-4"><strong>Role:</strong> {{ ucfirst(session('role')) }}</p>

    <a href="{{ route('pengguna.edit', session('user_id')) }}" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">Edit Profil</a>
</div>

@endsection
