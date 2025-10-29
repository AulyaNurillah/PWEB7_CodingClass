@extends('layouts.app')
@section('content')

<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Daftar Paket Belajar</h1>
    <div class="space-x-2">
        <a href="{{ route('paket.cart') }}" class="bg-green-600 text-white px-3 py-2 rounded hover:bg-green-700">Lihat Keranjang</a>
        @if(session('role') === 'admin')
            <a href="{{ route('paket.create') }}" class="bg-blue-600 text-white px-3 py-2 rounded hover:bg-blue-700">+ Tambah Paket</a>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-2 rounded mb-4">{{ session('success') }}</div>
@endif

<table class="w-full bg-white shadow rounded">
  <thead class="bg-blue-50 text-left">
    <tr>
        <th class="p-3">#</th>
        <th class="p-3">Nama Paket</th>
        <th class="p-3">Deskripsi</th>
        <th class="p-3">Harga</th>
        <th class="p-3">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse($paket as $p)
    <tr class="border-t">
        <td class="p-3">{{ $loop->iteration }}</td>
        <td class="p-3">{{ $p->nama_paket }}</td>
        <td class="p-3">{{ $p->deskripsi }}</td>
        <td class="p-3">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
        <td class="p-3 space-x-2">
            <a href="{{ route('paket.show', $p->id) }}" class="text-blue-600 hover:underline">Lihat</a>

            <a href="{{ route('paket.addToCart', $p->id) }}" class="text-green-600 hover:underline">Tambah ke Keranjang</a>

            @if(session('role') === 'admin')
                <a href="{{ route('paket.edit', $p->id) }}" class="text-yellow-600 hover:underline">Edit</a>
                <form action="{{ route('paket.destroy', $p->id) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin hapus paket ini?')" class="text-red-600 hover:underline">Hapus</button>
                </form>
            @endif
        </td>
    </tr>
    @empty
    <tr><td colspan="5" class="text-center p-3 text-gray-500">Belum ada paket tersedia.</td></tr>
    @endforelse
  </tbody>
</table>

@endsection
