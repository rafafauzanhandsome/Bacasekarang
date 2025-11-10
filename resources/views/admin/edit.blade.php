<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 text-gray-100 py-10 px-6">
        
        <!-- Header -->
        <div class="max-w-3xl mx-auto mb-8">
            <div class="bg-gradient-to-r from-indigo-700 to-blue-600 p-6 rounded-2xl shadow-lg">
                <h1 class="text-3xl font-bold">Edit Buku </h1>
                <p class="text-gray-200 mt-2 text-sm">Perbarui data buku kamu di sini, ya tamvan</p>
            </div>
        </div>

        <!-- Form Edit Buku -->
        <div class="max-w-3xl mx-auto bg-gray-800/80 backdrop-blur-md p-8 rounded-2xl shadow-lg border border-gray-700">
            <form action="{{ route('admin.buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Nomor -->
                <div>
                    <label class="block text-gray-300 font-semibold mb-2">Nomor Buku</label>
                    <input type="text" name="nomor" value="{{ old('nomor', $buku->nomor) }}" 
                        class="w-full bg-gray-900 border border-gray-700 text-gray-100 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    @error('nomor') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Nama Buku -->
                <div>
                    <label class="block text-gray-300 font-semibold mb-2">Nama Buku</label>
                    <input type="text" name="nama_buku" value="{{ old('nama_buku', $buku->nama_buku) }}" 
                        class="w-full bg-gray-900 border border-gray-700 text-gray-100 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    @error('nama_buku') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Kategori -->
                <div>
                    <label class="block text-gray-300 font-semibold mb-2">Kategori</label>
                    <input type="text" name="kategori" value="{{ old('kategori', $buku->kategori) }}" 
                        class="w-full bg-gray-900 border border-gray-700 text-gray-100 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    @error('kategori') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Jumlah Buku -->
                <div>
                    <label class="block text-gray-300 font-semibold mb-2">Jumlah Buku</label>
                    <input type="number" name="jumlah_buku" value="{{ old('jumlah_buku', $buku->jumlah_buku) }}" 
                        class="w-full bg-gray-900 border border-gray-700 text-gray-100 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    @error('jumlah_buku') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Deskripsi Buku -->
                <div>
                    <label class="block text-gray-300 font-semibold mb-2">Deskripsi Buku</label>
                    <textarea name="deskripsi_buku" rows="4" 
                        class="w-full bg-gray-900 border border-gray-700 text-gray-100 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('deskripsi_buku', $buku->deskripsi_buku) }}</textarea>
                    @error('deskripsi_buku') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Gambar Buku -->
                <div>
                    <label class="block text-gray-300 font-semibold mb-2">Gambar Buku</label>
                    @if($buku->gambar_buku)
                        <div class="mb-3">
                            <img src="{{ asset('storage/'.$buku->gambar_buku) }}" 
                                 class="w-24 h-24 object-cover rounded-lg border border-gray-700 shadow-sm">
                        </div>
                    @endif
                    <input type="file" name="gambar_buku" 
                        class="w-full text-gray-100 bg-gray-900 border border-gray-700 rounded-lg px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                    @error('gambar_buku') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Tombol Simpan -->
                <div class="flex justify-between items-center">
                    <a href="{{ route('admin.buku.index') }}" 
                       class="bg-gray-700 hover:bg-gray-600 transition-all duration-300 text-white px-6 py-3 rounded-lg font-semibold shadow">
                        ← Kembali
                    </a>
                    <button type="submit" 
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 px-6 py-3 rounded-lg text-white font-semibold shadow-lg">
                        💾 Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
