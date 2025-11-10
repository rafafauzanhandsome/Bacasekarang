<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 text-gray-100 py-10 px-6">

        <!-- Header -->
        <div class="max-w-4xl mx-auto mb-8">
            <div class="bg-gradient-to-r from-indigo-700 to-blue-600 p-6 rounded-2xl shadow-lg">
                <h1 class="text-2xl font-bold">Tambah Buku Baru 📚</h1>
                <p class="text-gray-200 mt-2 text-sm">Isi data buku dengan lengkap ya ✨</p>
            </div>
        </div>

        <!-- Form -->
        <div class="max-w-4xl mx-auto bg-gray-800/80 backdrop-blur-md p-8 rounded-2xl shadow-lg border border-gray-700">
            <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm mb-2">Nomor Buku</label>
                        <input type="text" name="nomor" value="{{ old('nomor') }}" 
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>

                    <div>
                        <label class="block text-sm mb-2">Nama Buku</label>
                        <input type="text" name="nama_buku" value="{{ old('nama_buku') }}" 
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>

                    <div>
                        <label class="block text-sm mb-2">Kategori</label>
                        <input type="text" name="kategori" value="{{ old('kategori') }}" 
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>

                    <div>
                        <label class="block text-sm mb-2">Jumlah Buku</label>
                        <input type="number" name="jumlah_buku" value="{{ old('jumlah_buku') }}" min="0"
                            class="w-full rounded-lg bg-gray-700 border-gray-600 text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm mb-2">Deskripsi Buku</label>
                    <textarea name="deskripsi_buku" rows="4" 
                        class="w-full rounded-lg bg-gray-700 border-gray-600 text-gray-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">{{ old('deskripsi_buku') }}</textarea>
                </div>

                <div class="mt-6">
                    <label class="block text-sm mb-2">Gambar Buku</label>
                    <input type="file" name="gambar_buku" 
                        class="w-full text-gray-300 bg-gray-800 border border-gray-700 rounded-lg file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700">
                </div>

                <div class="mt-8 flex justify-between">
                    <a href="{{ route('admin.buku.index') }}" 
                        class="bg-gray-600 hover:bg-gray-700 text-white py-3 px-6 rounded-lg transition-all duration-300 shadow-md">
                        ← Kembali
                    </a>
                    <button type="submit" 
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-3 px-8 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300">
                        Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
