<x-app-layout>
  <div class="bg-gradient-to-br from-gray-50 to-white min-h-screen">

    <!-- Hero Section -->
    <div class="relative w-full h-64 sm:h-80 md:h-96 overflow-hidden">
      <img src="{{ asset('img/hero2.jpg') }}" 
           alt="Buku adalah jendela dunia" 
           class="w-full h-full object-cover brightness-50">

      <div class="absolute inset-0 flex flex-col items-center justify-center text-center text-white">
        <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold drop-shadow-lg">
          Buku adalah Jendela Dunia 
        </h1>
        <p class="mt-2 text-sm sm:text-base md:text-lg opacity-90">
          Temukan pengetahuan, petualangan, dan inspirasi di setiap halaman ✨
        </p>
      </div>
    </div>

    <!-- Tentang Literasi -->
    <section class="max-w-5xl mx-auto text-center px-6 py-16">
      <h2 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-6">
        Pentingnya Literasi di Kehidupan Kita 📖
      </h2>
      <p class="text-gray-600 leading-relaxed text-base sm:text-lg">
        Literasi bukan hanya tentang membaca dan menulis, tetapi tentang memahami dunia di sekitar kita. 
        Dengan membaca, kita membuka jendela menuju pengetahuan yang luas dan beragam. Buku mengajarkan kita 
        untuk berpikir kritis, berempati terhadap sesama, dan membangun mimpi yang lebih besar.  
      </p>
      <p class="mt-4 text-gray-600 leading-relaxed text-base sm:text-lg">
        Di era digital ini, literasi juga berarti mampu memilah informasi, memahami nilai dari setiap cerita, 
        dan menggunakan ilmu yang kita baca untuk menciptakan perubahan positif. Mari jadikan membaca sebagai 
        kebiasaan sehari-hari — karena satu halaman bisa mengubah cara kita memandang dunia ✨
      </p>
    </section>

    <!-- Daftar Buku -->
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-12">
      <div class="text-center mb-10">
        @if (Auth::check())
          <h2 class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent text-3xl font-bold">
            Hai, {{ Auth::user()->name }}! Selamat membaca
          </h2>
        @else
          <h2 class="inline-block bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent text-3xl font-bold">
             Daftar Buku yang Kami Sediakan
          </h2>
          <p class="mt-2 text-gray-600 text-sm">Temukan buku favoritmu di sini</p>
        @endif
      </div>

      <!-- Grid Buku -->
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
        @foreach($bukus as $item)
          <div class="bg-white rounded-2xl shadow-md hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 border border-gray-100 overflow-hidden">
            
            <!-- Gambar Buku -->
            @if($item->gambar_buku)
              <div class="relative overflow-hidden h-48">
                <img src="{{ asset('storage/' . $item->gambar_buku) }}" 
                     alt="{{ $item->nama_buku }}" 
                     class="w-full h-full object-cover transition-transform duration-300 hover:scale-110 rounded-t-2xl">
              </div>
            @else
              <div class="h-48 flex items-center justify-center bg-gradient-to-br from-gray-200 to-gray-300 text-gray-500 rounded-t-2xl">
                📦 No Image
              </div>
            @endif

            <!-- Detail Buku -->
            <div class="p-5 flex flex-col h-full">
              <h3 class="font-semibold text-lg text-gray-800 truncate mb-1">{{ $item->nama_buku }}</h3>
              <p class="text-gray-500 text-sm mb-2">{{ \Illuminate\Support\Str::limit($item->deskripsi_buku ?? $item->deskripsi, 60) }}</p>
              <p class="text-blue-600 text-sm font-medium mb-1">Kategori: {{ $item->kategori }}</p>
              <p class="text-green-600 text-sm font-semibold mb-3">Jumlah: {{ $item->jumlah_buku }}</p>

              <!-- Tombol Detail -->
              <a href="{{ route('show', $item->id) }}" 
                 class="inline-block text-center bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-2 px-5 rounded-full shadow-md transition-all duration-300">
                Lihat Detail
              </a>
            </div>
          </div>
        @endforeach
      </div>
    </div>

  </div>
</x-app-layout>
