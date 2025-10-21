<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'BookBorrow') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-amber-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100">
    <div class="min-h-screen flex flex-col">

        <!-- Navbar -->
        <header class="bg-white/90 dark:bg-gray-800/90 backdrop-blur-md border-b border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
                <h1 class="text-2xl font-bold text-amber-700 dark:text-amber-400 flex items-center gap-2">
                    📚 {{ config('app.name', 'BookBorrow') }}
                </h1>
                <nav class="space-x-6 text-sm font-medium">
                    <a href="/" class="hover:text-amber-700 dark:hover:text-amber-400 transition">Beranda</a>
                    <a href="{{ route('login') }}" class="hover:text-amber-700 dark:hover:text-amber-400 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-amber-700 text-white px-4 py-2 rounded-lg hover:bg-amber-800 transition">
                        Daftar
                    </a>
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="flex-grow flex items-center justify-center text-center px-6 py-20 bg-gradient-to-br from-amber-100 via-amber-50 to-yellow-50 dark:from-gray-800 dark:to-gray-900">
            <div class="max-w-3xl">
                <h2 class="text-4xl md:text-5xl font-extrabold mb-4 leading-tight">
                    Pinjam <span class="text-amber-700 dark:text-amber-400">Buku</span> Favorit Anda Kapan Saja
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-300 mb-8">
                    Platform peminjaman buku digital untuk perpustakaan modern.
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ route('login') }}"
                       class="bg-amber-700 text-white px-6 py-3 rounded-xl font-semibold hover:bg-amber-800 transition">
                        Mulai
                    </a>
                    <a href="{{ route('register') }}"
                       class="border border-amber-700 text-amber-700 dark:border-amber-400 dark:text-amber-400 px-6 py-3 rounded-xl font-semibold hover:bg-amber-700 hover:text-white dark:hover:bg-amber-400 dark:hover:text-gray-900 transition">
                        Bergabung Sekarang
                    </a>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-16 bg-white dark:bg-gray-800">
            <div class="max-w-6xl mx-auto px-6 grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
                <div class="p-6 rounded-2xl shadow hover:shadow-lg transition bg-amber-50 dark:bg-gray-900">
                    <h3 class="text-xl font-semibold mb-2 text-amber-800 dark:text-amber-400">Jelajahi Koleksi</h3>
                    <p class="text-gray-600 dark:text-gray-300">Jelajahi berbagai genre dan judul yang tersedia di katalog perpustakaan digital kami.</p>
                </div>
                <div class="p-6 rounded-2xl shadow hover:shadow-lg transition bg-amber-50 dark:bg-gray-900">
                    <h3 class="text-xl font-semibold mb-2 text-amber-800 dark:text-amber-400">Peminjaman Mudah</h3>
                    <p class="text-gray-600 dark:text-gray-300">Pesan dan pinjam buku secara online dengan beberapa klik — tidak perlu antri!</p>
                </div>
                <div class="p-6 rounded-2xl shadow hover:shadow-lg transition bg-amber-50 dark:bg-gray-900">
                    <h3 class="text-xl font-semibold mb-2 text-amber-800 dark:text-amber-400">Lacak Peminjaman Anda</h3>
                    <p class="text-gray-600 dark:text-gray-300">Lacak tanggal jatuh tempo, riwayat peminjaman, dan ketersediaan buku di satu tempat.</p>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-amber-100 dark:bg-gray-900 border-t border-gray-200 dark:border-gray-700 py-6 text-center text-sm text-gray-700 dark:text-gray-400">
            <p>
                &copy; {{ date('Y') }} {{ config('app.name', 'BookBorrow') }} —
                Dibuat dengan <span class="text-red-500">❤</span> untuk pecinta buku.
            </p>
        </footer>
    </div>
</body>
</html>
