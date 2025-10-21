<x-app-layout>
   

    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen transition-all duration-500">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/95 dark:bg-gray-800/95 overflow-hidden shadow-xl sm:rounded-xl border border-gray-200/50 dark:border-gray-700/50 backdrop-blur-sm transition-all duration-300 hover:shadow-2xl">
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold mb-2 text-gray-800 dark:text-gray-200">Selamat datang di Sistem Peminjaman Buku</h3>
                        <p class="text-gray-600 dark:text-gray-400 text-lg">Kelola peminjaman buku dengan mudah melalui sistem ini.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8" style="grid-auto-rows: 1fr;">
                        <div class="bg-gradient-to-r from-blue-500/80 to-blue-600/80 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 backdrop-blur-sm border border-white/20 min-h-[200px] flex flex-col">
                            <div class="flex items-center mb-3">
                                <div class="bg-white bg-opacity-20 p-2 rounded-lg mr-3">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <h4 class="font-bold text-white text-lg">Pinjam Buku</h4>
                            </div>
                            <p class="text-blue-100 text-sm mb-4 flex-grow">Ajukan peminjaman buku baru</p>
                            <a href="{{ route('pinjam.create') }}" class="inline-block bg-white text-blue-600 font-semibold py-2 px-4 rounded-lg hover:bg-blue-50 transition-colors duration-200">
                                Pinjam Sekarang →
                            </a>
                        </div>

                        <div class="bg-gradient-to-r from-green-500/80 to-green-600/80 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 backdrop-blur-sm border border-white/20 min-h-[200px] flex flex-col">
                            <div class="flex items-center mb-3">
                                <div class="bg-white bg-opacity-20 p-2 rounded-lg mr-3">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                                    </svg>
                                </div>
                                <h4 class="font-bold text-white text-lg">Daftar Peminjaman</h4>
                            </div>
                            <p class="text-green-100 text-sm mb-4 flex-grow">Lihat semua peminjaman Anda</p>
                            <a href="{{ route('pinjam.index') }}" class="inline-block bg-white text-green-600 font-semibold py-2 px-4 rounded-lg hover:bg-green-50 transition-colors duration-200">
                                Lihat Daftar →
                            </a>
                        </div>

                        @if(auth()->user()->role === 'admin')
                        <div class="bg-gradient-to-r from-purple-500/80 to-purple-600/80 p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 backdrop-blur-sm border border-white/20 min-h-[200px] flex flex-col">
                            <div class="flex items-center mb-3">
                                <div class="bg-white bg-opacity-20 p-2 rounded-lg mr-3">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                </div>
                                <h4 class="font-bold text-white text-lg">Kelola Buku</h4>
                            </div>
                            <p class="text-purple-100 text-sm mb-4 flex-grow">Admin: Tambah/Edit buku</p>
                            <a href="{{ route('bukus.index') }}" class="inline-block bg-white text-purple-600 font-semibold py-2 px-4 rounded-lg hover:bg-purple-50 transition-colors duration-200">
                                Kelola Buku →
                            </a>
                        </div>
                        @endif
                    </div>

                    <!-- Available Books -->
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-8">
                        @php
                            $availableBooks = \App\Models\Buku::all();
                        @endphp
                        <div class="flex items-center justify-between mb-6">
                            <h4 class="text-xl font-bold text-gray-800 dark:text-gray-200">Buku Tersedia</h4>
                            <span class="bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-3 py-1 rounded-full text-sm font-medium">
                                {{ $availableBooks->count() }} Buku
                            </span>
                        </div>

                        @if($availableBooks->count() > 0)
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                @foreach($availableBooks as $book)
                                    <div class="bg-white/90 dark:bg-gray-700/90 rounded-xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-200/50 dark:border-gray-600/50 backdrop-blur-sm">
                                        @if($book->gambar_buku)
                                            <div class="mb-4 relative overflow-hidden rounded-lg">
                                                <img src="{{ asset($book->gambar_buku) }}" alt="{{ $book->nama_buku }}" class="w-full h-40 object-cover rounded-lg transition-transform duration-300 hover:scale-105">
                                                <div class="absolute top-2 right-2 bg-blue-500 text-white px-2 py-1 rounded-full text-xs font-semibold">
                                                    {{ $book->kategori }}
                                                </div>
                                            </div>
                                        @else
                                            <div class="mb-4 bg-gray-200 dark:bg-gray-600 h-40 rounded-lg flex items-center justify-center">
                                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                                </svg>
                                            </div>
                                        @endif

                                        <div class="mb-4">
                                            <h5 class="font-bold text-xl text-gray-900 dark:text-gray-100 mb-1">{{ $book->nama_buku }}</h5>
                                            @if(!$book->gambar_buku)
                                                <span class="inline-block bg-gray-100 dark:bg-gray-600 text-gray-800 dark:text-gray-300 px-2 py-1 rounded-full text-xs font-medium">
                                                    {{ $book->kategori }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mb-4">
                                            <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">{{ Str::limit($book->deskripsi_buku, 120) }}</p>
                                        </div>

                                        <div class="flex justify-between items-center mb-4">
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 text-green-500 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                <span class="text-sm font-semibold text-green-600 dark:text-green-400">
                                                    Stok: {{ $book->jumlah_buku }}
                                                </span>
                                            </div>
                                        </div>

                                        <a href="{{ route('pinjam.create') }}?book={{ $book->nama_buku }}"
                                            class="w-full bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition-all duration-200 inline-block text-center shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                                            📖 Pinjam Buku Ini
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <p class="text-gray-500 dark:text-gray-400 mb-4">Belum ada buku yang tersedia.</p>
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('bukus.create') }}" class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                                        Tambah Buku Baru
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>

                    @if(auth()->user()->role === 'admin')
                    <!-- Recent Borrowings -->
                    <div class="border-t border-gray-200 dark:border-gray-700 pt-8 mt-8">
                        @php
                            $recentPinjams = \App\Models\Pinjam::latest()->take(3)->get();
                        @endphp
                        <div class="flex items-center justify-between mb-6">
                            <h4 class="text-xl font-bold text-gray-800 dark:text-gray-200">Peminjaman Terbaru</h4>
                            <span class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-3 py-1 rounded-full text-sm font-medium">
                                {{ $recentPinjams->count() }} Peminjaman
                            </span>
                        </div>

                        @if($recentPinjams->count() > 0)
                            <div class="space-y-4">
                                @foreach($recentPinjams as $pinjam)
                                    <div class="bg-white/90 dark:bg-gray-700/90 rounded-xl p-6 shadow-md hover:shadow-lg transition-all duration-300 border border-gray-200/50 dark:border-gray-600/50 backdrop-blur-sm">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <div class="flex items-center mb-2">
                                                    <h5 class="font-bold text-lg text-gray-900 dark:text-gray-100 mr-3">{{ $pinjam->nama_buku }}</h5>
                                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                                        @if($pinjam->status === 'diproses') bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200
                                                        @elseif($pinjam->status === 'dipinjam') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                                        @else bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 @endif">
                                                        {{ ucfirst($pinjam->status) }}
                                                    </span>
                                                </div>
                                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-sm text-gray-600 dark:text-gray-400">
                                                    <div class="flex items-center">
                                                        <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                        </svg>
                                                        <span>{{ $pinjam->nama_peminjam }}</span>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                        <span>{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('d/m/Y') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <a href="{{ route('pinjam.show', $pinjam) }}" class="inline-flex items-center px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-md hover:shadow-lg">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                                    </svg>
                                                    Lihat Detail
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('pinjam.index') }}" class="text-blue-500 hover:text-blue-700 text-sm font-medium">
                                    Lihat Semua Peminjaman →
                                </a>
                            </div>
                        @else
                            <p class="text-gray-500 dark:text-gray-400">Belum ada peminjaman yang tercatat.</p>
                        @endif
                    </div>
                    @endif

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-8 mt-8">
                        <div class="bg-gradient-to-r from-gray-50/80 to-gray-100/80 dark:from-gray-700/80 dark:to-gray-600/80 rounded-xl p-6 backdrop-blur-sm border border-white/20">
                            <h4 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-200 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Informasi Akun
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bg-white/90 dark:bg-gray-800/90 p-4 rounded-lg shadow-sm backdrop-blur-sm border border-white/20">
                                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Nama</div>
                                    <div class="font-semibold text-gray-900 dark:text-gray-100">{{ auth()->user()->name }}</div>
                                </div>
                                <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm">
                                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Email</div>
                                    <div class="font-semibold text-gray-900 dark:text-gray-100">{{ auth()->user()->email }}</div>
                                </div>
                                <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm">
                                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">Role</div>
                                    <div class="font-semibold text-gray-900 dark:text-gray-100">
                                        <span class="px-2 py-1 rounded-full text-xs font-medium
                                            @if(auth()->user()->role === 'admin') bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200
                                            @else bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 @endif">
                                            {{ ucfirst(auth()->user()->role) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
