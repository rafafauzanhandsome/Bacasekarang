<x-app-layout>
    <div class="py-12 bg-gradient-to-br from-gray-50 to-white min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 p-8">
                <!-- Tombol Kembali -->
                <a href="{{ url()->previous() }}"
                    class="inline-block mb-6 text-sm text-blue-600 hover:text-indigo-600 font-medium">
                    ← Kembali ke daftar buku
                </a>

                <div class="flex flex-col md:flex-row gap-8">
                    <!-- Gambar Buku -->
                    <div class="flex-shrink-0 md:w-1/3">
                        @if($buku->gambar_buku)
                            <img src="{{ asset('storage/' . $buku->gambar_buku) }}" alt="{{ $buku->nama_buku }}"
                                class="rounded-xl shadow-md w-full h-auto object-cover">
                        @else
                            <div
                                class="h-64 flex items-center justify-center bg-gradient-to-br from-gray-200 to-gray-300 text-gray-500 rounded-xl">
                                📦 No Image
                            </div>
                        @endif
                    </div>

                    <!-- Detail Buku -->
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $buku->nama_buku }}</h1>
                        <p class="text-sm text-gray-500 mb-4">Kategori: <span
                                class="text-blue-600 font-medium">{{ $buku->kategori }}</span></p>
                        <p class="text-gray-700 leading-relaxed mb-6">
                            {{ $buku->deskripsi_buku ?? $buku->deskripsi ?? 'Tidak ada deskripsi buku.' }}
                        </p>

                        <p class="text-green-600 font-semibold mb-4">
                            Jumlah Buku: {{ $buku->jumlah_buku }}
                        </p>

                        @if(Auth::check())
                            <form action="{{ route('savebook.store', $buku->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-2 px-6 rounded-full shadow-md transition-all duration-300">
                                    💾 Simpan Buku
                                </button>
                            </form>
                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>