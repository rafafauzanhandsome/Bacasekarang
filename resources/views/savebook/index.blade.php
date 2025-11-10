<x-app-layout>
    <div class="py-12 bg-gradient-to-br from-gray-50 to-white min-h-screen">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-2xl p-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-6">Buku yang Kamu Simpan</h1>

                @if($savebooks->isEmpty())
                    <p class="text-gray-500">Kamu belum menyimpan buku apa pun.</p>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($savebooks as $save)
                            <div class="border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                                <img src="{{ asset('storage/' . $save->buku->gambar_buku) }}" alt="{{ $save->buku->nama_buku }}"
                                    class="h-48 w-full object-cover">

                                <div class="p-4">
                                    <h2 class="font-semibold text-gray-800 mb-1">{{ $save->buku->nama_buku }}</h2>
                                    <p class="text-sm text-gray-500 mb-3">{{ $save->buku->kategori }}</p>
                                    <form action="{{ route('savebook.store', $save->id) }}" method="POST">
                                        @csrf
                                        <button type="">buku saya</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>