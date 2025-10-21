<x-app-layout>

    <div class="py-12 bg-gradient-to-br from-gray-50 via-purple-50/30 to-pink-50/50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-700 min-h-screen transition-all duration-500">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/95 dark:bg-gray-800/95 overflow-hidden shadow-2xl sm:rounded-2xl border border-gray-200/50 dark:border-gray-700/50 backdrop-blur-sm transition-all duration-300 hover:shadow-3xl">
                <div class="py-12 bg-gray-50 dark:bg-gray-900 px-8 py-6 backdrop-blur-sm border-b border-white/20">
                    <h3 class="text-2xl font-bold text-white flex items-center">
                        <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit Buku
                    </h3>
                    <p class="text-purple-100 mt-2">Perbarui informasi buku "{{ $buku->nama_buku }}"</p>
                </div>
                <div class="p-8 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('bukus.update', $buku) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="nama_buku" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    📖 Nama Buku <span class="text-red-500">*</span>
                                </label>
                                <input id="nama_buku" class="block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 rounded-xl shadow-sm focus:border-purple-500 focus:ring-purple-500 transition-colors duration-200" type="text" name="nama_buku" value="{{ old('nama_buku', $buku->nama_buku) }}" required autofocus autocomplete="nama_buku" placeholder="Masukkan nama buku">
                                <x-input-error :messages="$errors->get('nama_buku')" class="mt-2 text-red-600" />
                            </div>

                            <div class="space-y-2">
                                <label for="kategori" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    🏷️ Kategori <span class="text-red-500">*</span>
                                </label>
                                <select id="kategori" name="kategori" class="block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 rounded-xl shadow-sm focus:border-purple-500 focus:ring-purple-500 transition-colors duration-200" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="Fiction" {{ old('kategori', $buku->kategori) == 'Fiction' ? 'selected' : '' }}>📚 Fiction</option>
                                    <option value="Non-Fiction" {{ old('kategori', $buku->kategori) == 'Non-Fiction' ? 'selected' : '' }}>📖 Non-Fiction</option>
                                    <option value="Science" {{ old('kategori', $buku->kategori) == 'Science' ? 'selected' : '' }}>🔬 Science</option>
                                    <option value="History" {{ old('kategori', $buku->kategori) == 'History' ? 'selected' : '' }}>🏛️ History</option>
                                    <option value="Biography" {{ old('kategori', $buku->kategori) == 'Biography' ? 'selected' : '' }}>👤 Biography</option>
                                    <option value="Philosophy" {{ old('kategori', $buku->kategori) == 'Philosophy' ? 'selected' : '' }}>🤔 Philosophy</option>
                                    <option value="Other" {{ old('kategori', $buku->kategori) == 'Other' ? 'selected' : '' }}>📂 Other</option>
                                </select>
                                <x-input-error :messages="$errors->get('kategori')" class="mt-2 text-red-600" />
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label for="gambar_buku" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                🖼️ Gambar Buku
                            </label>
                            <div class="relative">
                                <input type="file" name="gambar_buku" id="gambar_buku"
                                        class="block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 rounded-xl shadow-sm focus:border-purple-500 focus:ring-purple-500 transition-colors duration-200 file:mr-4 file:py-3 file:px-4 file:rounded-l-xl file:border-0 file:text-sm file:font-semibold file:bg-purple-500 file:text-white hover:file:bg-purple-600"
                                        accept="image/*">
                                <div class="absolute right-3 top-3 text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Format yang didukung: PNG, JPG, GIF. Ukuran maksimal: 2MB</p>
                            @if($buku->gambar_buku)
                                <div class="mt-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">🖼️ Gambar Saat Ini:</p>
                                    <img src="{{ asset($buku->gambar_buku) }}" alt="Current Image" class="w-24 h-24 object-cover rounded-lg shadow-md">
                                </div>
                            @endif
                            <x-input-error :messages="$errors->get('gambar_buku')" class="mt-2 text-red-600" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="jumlah_buku" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    🔢 Jumlah Buku <span class="text-red-500">*</span>
                                </label>
                                <input id="jumlah_buku" class="block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 rounded-xl shadow-sm focus:border-purple-500 focus:ring-purple-500 transition-colors duration-200" type="number" name="jumlah_buku" value="{{ old('jumlah_buku', $buku->jumlah_buku) }}" required autocomplete="jumlah_buku" min="1" placeholder="0">
                                <x-input-error :messages="$errors->get('jumlah_buku')" class="mt-2 text-red-600" />
                            </div>

                            <div class="space-y-2">
                                <label for="deskripsi_buku" class="block text-sm font-semibold text-gray-700 dark:text-gray-300">
                                    📝 Deskripsi Buku
                                </label>
                                <textarea id="deskripsi_buku" class="block w-full px-4 py-3 border-2 border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100 rounded-xl shadow-sm focus:border-purple-500 focus:ring-purple-500 transition-colors duration-200 resize-none" name="deskripsi_buku" rows="3" placeholder="Masukkan deskripsi buku">{{ old('deskripsi_buku', $buku->deskripsi_buku) }}</textarea>
                                <x-input-error :messages="$errors->get('deskripsi_buku')" class="mt-2 text-red-600" />
                            </div>
                        </div>

                        <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('bukus.show', $buku) }}" class="inline-flex items-center px-6 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-xl transition-colors duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Batal
                            </a>

                            <button type="submit" class="inline-flex items-center px-8 py-3 bg-purple-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:-translate-y-0.5">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Update Buku
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
