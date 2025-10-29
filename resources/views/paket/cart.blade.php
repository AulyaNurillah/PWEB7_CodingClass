@extends('layouts.app')
@section('content')

<h1 class="text-2xl font-bold mb-4">Keranjang Belanja</h1>

@if(session('success'))
<div class="bg-green-100 text-green-700 p-2 rounded mb-4">{{ session('success') }}</div>
@endif

@if(empty($cart))
<p class="text-gray-500">Keranjang masih kosong.</p>
@else
<table class="w-full bg-white shadow rounded mb-4">
  <thead>
    <tr class="bg-blue-50">
      <th class="p-2">Nama Paket</th>
      <th class="p-2">Harga</th>
    </tr>
  </thead>
  <tbody>
    @foreach($cart as $item)
    <tr class="border-t">
      <td class="p-2">{{ $item['nama_paket'] }}</td>
      <td class="p-2">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
    </tr>
    @endforeach
  </tbody>
</table>

<p class="font-semibold">Total: Rp {{ number_format($total, 0, ',', '.') }}</p>
<a href="{{ route('paket.clearCart') }}" class="text-red-600 hover:underline mt-4 inline-block">Kosongkan Keranjang</a>
@endif

@endsection
