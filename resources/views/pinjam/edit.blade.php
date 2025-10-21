<x-app-layout>

    <div class="py-12 bg-gradient-to-br from-gray-50 via-green-50/30 to-teal-50/50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-700 min-h-screen transition-all duration-500">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/95 dark:bg-gray-800/95 overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-200/50 dark:border-gray-700/50 backdrop-blur-sm transition-all duration-300 hover:shadow-3xl">
                <div class="py-12 bg-gray-50 dark:bg-gray-900 px-8 py-6 backdrop-blur-sm border-b border-white/20">
                    <h3 class="text-2xl font-bold text-white flex items-center">
                        <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit Peminjaman
                    </h3>
                    <p class="text-green-100 mt-2">Perbarui informasi peminjaman buku</p>
                </div>

                <div class="p-8 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('pinjam.update', $pinjam) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- ✅ Only show editable fields for non-admins --}}
                        @if(auth()->user()->role !== 'admin')
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="nama_peminjam" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        👤 Nama Peminjam <span class="text-red-500">*</span>
                                    </label>
                                    <input id="nama_peminjam"
                                           class="block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 transition-colors duration-200"
                                           type="text"
                                           name="nama_peminjam"
                                           value="{{ old('nama_peminjam', $pinjam->nama_peminjam) }}"
                                           required autofocus autocomplete="nama_peminjam"
                                           placeholder="Masukkan nama lengkap">
                                    <x-input-error :messages="$errors->get('nama_peminjam')" class="mt-2 text-red-600" />
                                </div>

                                <div class="space-y-2">
                                    <label for="buku_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        📚 Pilih Buku <span class="text-red-500">*</span>
                                    </label>
                                    <select id="buku_id" name="buku_id"
                                            class="block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 transition-colors duration-200"
                                            required>
                                        <option value="">Pilih Buku</option>
                                        @foreach(\App\Models\Buku::all() as $buku)
                                            <option value="{{ $buku->id }}" {{ old('buku_id', $pinjam->buku_id) == $buku->id ? 'selected' : '' }}>
                                                📖 {{ $buku->nama_buku }} (Stok: {{ $buku->jumlah_buku }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('buku_id')" class="mt-2 text-red-600" />
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="space-y-2">
                                    <label for="jumlah_buku" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        🔢 Jumlah Buku <span class="text-red-500">*</span>
                                    </label>
                                    <input id="jumlah_buku"
                                           class="block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 transition-colors duration-200"
                                           type="number" name="jumlah_buku"
                                           value="{{ old('jumlah_buku', $pinjam->jumlah_buku) }}"
                                           required min="1" placeholder="1">
                                    <x-input-error :messages="$errors->get('jumlah_buku')" class="mt-2 text-red-600" />
                                </div>

                                <div class="space-y-2">
                                    <label for="tanggal_pinjam" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        📅 Tanggal Pinjam <span class="text-red-500">*</span>
                                    </label>
                                    <input id="tanggal_pinjam"
                                           class="block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 transition-colors duration-200"
                                           type="date" name="tanggal_pinjam"
                                           value="{{ old('tanggal_pinjam', \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('Y-m-d')) }}"
                                           required>
                                    <x-input-error :messages="$errors->get('tanggal_pinjam')" class="mt-2 text-red-600" />
                                </div>

                                <div class="space-y-2">
                                    <label for="tanggal_kembali" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                        📅 Tanggal Kembali <span class="text-red-500">*</span>
                                    </label>
                                    <input id="tanggal_kembali"
                                           class="block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 transition-colors duration-200"
                                           type="date" name="tanggal_kembali"
                                           value="{{ old('tanggal_kembali', \Carbon\Carbon::parse($pinjam->tanggal_kembali)->format('Y-m-d')) }}"
                                           required>
                                    <x-input-error :messages="$errors->get('tanggal_kembali')" class="mt-2 text-red-600" />
                                </div>
                            </div>
                        @endif

                        {{-- ✅ Admins can only change status --}}
                        @if(auth()->user()->role === 'admin')
                            <div class="space-y-2">
                                <label for="status" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    📊 Status Peminjaman <span class="text-red-500">*</span>
                                </label>
                                <select id="status" name="status"
                                        class="block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 rounded-xl shadow-sm focus:border-green-500 focus:ring-green-500 transition-colors duration-200"
                                        required>
                                    <option value="diproses" {{ old('status', $pinjam->status) == 'diproses' ? 'selected' : '' }}>⏳ Diproses</option>
                                    <option value="dipinjam" {{ old('status', $pinjam->status) == 'dipinjam' ? 'selected' : '' }}>📖 Dipinjam</option>
                                    <option value="dikembalikan" {{ old('status', $pinjam->status) == 'dikembalikan' ? 'selected' : '' }}>✅ Dikembalikan</option>
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2 text-red-600" />
                            </div>
                        @endif

                        <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('pinjam.show', $pinjam) }}"
                               class="inline-flex items-center px-6 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl transition-colors duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Batal
                            </a>

                            <button type="submit"
                                    class="inline-flex items-center px-8 py-3 bg-green-500 to-teal-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Update Peminjaman
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
