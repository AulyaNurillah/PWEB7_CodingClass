<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodingClass</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">
    <nav class="bg-blue-600 text-white px-6 py-3 flex justify-between items-center shadow">
        <div class="font-bold text-xl">CodingClass</div>
        <div class="space-x-4">
        <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
        <a href="{{ route('paket.index') }}" class="hover:underline">Paket</a>
        <a href="{{ route('transaksi.index') }}" class="hover:underline">Transaksi</a>
        <a href="{{ route('pengguna.index') }}" class="hover:underline">Profil</a>
        @if(session()->has('user_id'))
            <a href="{{ route('logout') }}" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600">Logout</a>
        @else
            <a href="{{ route('login') }}" class="bg-blue-500 px-3 py-1 rounded hover:bg-blue-600">Login</a>
        @endif
        </div>
    </nav>

    <main class="flex-grow container mx-auto p-6">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-gray-200 text-center py-3 text-sm">
        &copy; {{ date('Y') }} CodingClass — Ayo Belajar Bersama!.
    </footer>
</body>
</html>
