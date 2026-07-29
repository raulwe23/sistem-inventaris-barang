<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Inventaris Barang</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-900 text-white min-h-screen flex flex-col">

    <nav class="flex items-center justify-between px-8 py-6 max-w-7xl mx-auto w-full">
        <div class="flex items-center gap-2">
            <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center font-bold">I</div>
            <span class="font-semibold text-lg">Inventaris</span>
        </div>
        <div class="flex items-center gap-4">
            @auth
                <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-blue-600 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="text-sm font-medium text-slate-300 hover:text-white transition">
                    Login
                </a>
                <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                    Register
                </a>
            @endauth
        </div>
    </nav>

    <div class="flex-1 flex items-center justify-center px-8">
        <div class="max-w-2xl text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Sistem Inventaris Barang
            </h1>
            <p class="text-slate-400 text-lg mb-8">
                Kelola data barang, kategori, dan transaksi keluar-masuk stok dengan mudah dan cepat.
            </p>
            @guest
                <a href="{{ route('register') }}" class="inline-block px-6 py-3 bg-blue-600 rounded-lg font-medium hover:bg-blue-700 transition">
                    Mulai Sekarang
                </a>
            @endguest
        </div>
    </div>

    <footer class="text-center text-slate-500 text-sm py-6">
        &copy; {{ date('Y') }} Sistem Inventaris Barang.
    </footer>

</body>
</html>
