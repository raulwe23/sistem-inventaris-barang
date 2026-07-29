<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Ditolak</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-900 text-white min-h-screen flex items-center justify-center px-4">

    <div class="max-w-md w-full text-center">
        <div class="w-20 h-20 bg-amber-500/10 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
            </svg>
        </div>

        <h1 class="text-2xl font-bold mb-3">Akses Belum Diizinkan</h1>

        <p class="text-slate-400 mb-8 leading-relaxed">
            {{ $exception->getMessage() ?: 'Anda belum memiliki izin untuk mengakses fitur ini. Silakan hubungi Administrator untuk meminta akses.' }}
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('dashboard') }}"
                class="w-full sm:w-auto px-5 py-2.5 bg-slate-800 rounded-lg text-sm font-medium hover:bg-slate-700 transition">
                Kembali ke Dashboard
            </a>
            @auth
                @unless(auth()->user()->isAdmin())
                    <a href="{{ route('access-requests.create') }}"
                        class="w-full sm:w-auto px-5 py-2.5 bg-blue-600 rounded-lg text-sm font-medium hover:bg-blue-700 transition">
                        Ajukan Permintaan Akses
                    </a>
                @endunless
            @endauth
        </div>
    </div>

</body>
</html>
