@extends('layouts.app')
@section('content')

<h1 class="text-2xl font-bold mb-4">Daftar Transaksi</h1>

@if(session('success'))
  <div class="bg-green-100 text-green-700 p-2 rounded mb-4">{{ session('success') }}</div>
@endif

<table class="w-full bg-white shadow rounded">
  <thead class="bg-blue-50 text-left">
    <tr>
      <th class="p-3">#</th>
      <th class="p-3">Nama Siswa</th>
      <th class="p-3">Paket</th>
      <th class="p-3">Tanggal</th>
      <th class="p-3">Status</th>
    </tr>
  </thead>
  <tbody>
    @forelse($transaksi as $t)
      <tr class="border-t">
        <td class="p-3">{{ $loop->iteration }}</td>
        <td class="p-3">{{ $t->nama ?? 'N/A' }}</td>
        <td class="p-3">{{ $t->nama_paket ?? 'N/A' }}</td>
        <td class="p-3">{{ $t->tanggal }}</td>
        <td class="p-3">{{ ucfirst($t->status) }}</td>
      </tr>
    @empty
      <tr>
        <td colspan="5" class="text-center p-3 text-gray-500">Belum ada transaksi.</td>
      </tr>
    @endforelse
  </tbody>
</table>

@endsection
