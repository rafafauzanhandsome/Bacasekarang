<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-gray-900 via-gray-800 to-gray-900 text-gray-100 py-10 px-6">

        <!-- Header -->
        <div class="max-w-6xl mx-auto mb-8">
            <div class="bg-gradient-to-r from-indigo-700 to-blue-600 p-6 rounded-2xl shadow-lg">
                @if (Auth::check())
                    <h1 class="text-3xl font-bold">Hai, {{ Auth::user()->name }} 👋</h1>
                @else
                    <h1 class="text-3xl font-bold">Hai, Pengunjung 👋</h1>
                @endif

                <p class="text-gray-200 mt-2 text-sm">Selamat datang di halaman kelola buku perpustakaan sekolah </p>
            </div>
        </div>

        <!-- Tombol Tambah Buku -->
        <div
            class="max-w-6xl mx-auto mb-8 flex flex-col md:flex-row justify-between items-center bg-gray-800/80 backdrop-blur-md p-5 rounded-xl shadow-md border border-gray-700">
            <div>
                <h2 class="text-lg font-semibold">Kelola Buku</h2>
                <p class="text-gray-400 text-sm">Tambah atau kelola daftar buku dengan mudah ✨</p>
            </div>
            <a href="{{ route('admin.buku.create') }}"
                class="mt-4 md:mt-0 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 py-3 px-6 rounded-lg text-white font-semibold shadow-lg hover:shadow-xl">
                + Tambah Buku
            </a>
        </div>

        <!-- Daftar Buku -->
        <div class="max-w-6xl mx-auto overflow-hidden rounded-xl shadow-lg border border-gray-700">
            <table class="w-full border-collapse bg-gray-800/70 backdrop-blur-md">
                <thead class="bg-gray-700/80 text-gray-300 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="py-3 px-5 text-left">No</th>
                        <th class="py-3 px-5 text-left">Nomor Buku</th>
                        <th class="py-3 px-5 text-left">Nama Buku</th>
                        <th class="py-3 px-5 text-left">Kategori</th>
                        <th class="py-3 px-5 text-left">Jumlah</th>
                        <th class="py-3 px-5 text-left">Deskripsi</th>
                        <th class="py-3 px-5 text-left">Gambar</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($buku as $b)
                        <tr class="border-b border-gray-700 hover:bg-gray-700/60 transition duration-200">
                            <td class="py-4 px-5">{{ $loop->iteration }}</td>
                            <td class="py-4 px-5 text-gray-300">{{ $b->nomor }}</td>
                            <td class="py-4 px-5 font-semibold text-gray-100">{{ $b->nama_buku }}</td>
                            <td class="py-4 px-5 text-gray-300">{{ $b->kategori }}</td>
                            <td class="py-4 px-5 text-gray-300">{{ $b->jumlah_buku }}</td>
                            <td class="py-4 px-5 text-gray-400 text-sm">{{ $b->deskripsi_buku ?? '-' }}</td>
                            <td class="py-4 px-5">
                                @if($b->gambar_buku)
                                    <img src="{{ asset('storage/' . $b->gambar_buku) }}"
                                        class="w-16 h-16 object-cover rounded-lg shadow-sm border border-gray-600">
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right relative">
                                <button id="dropdown-button-{{ $b->id }}"
                                    class="p-2 rounded-full hover:bg-gray-600 focus:ring-2 focus:ring-indigo-400 transition">
                                    ⋮
                                </button>

                                <!-- Dropdown -->
                                <div id="dropdown-menu-{{ $b->id }}"
                                    class="absolute right-0 mt-2 w-36 bg-gray-800 border border-gray-700 rounded-lg shadow-lg hidden z-10">
                                    <a href="{{ route('admin.buku.edit', $b->id) }}"
                                        class="block w-full text-left px-4 py-2 text-sm text-gray-200 hover:bg-gray-700 transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.buku.destroy', $b->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin mau hapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="block w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-gray-700 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-gray-400">
                                Belum ada data buku 😢
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('click', function (event) {
            const allMenus = document.querySelectorAll('[id^="dropdown-menu-"]');
            const allButtons = document.querySelectorAll('[id^="dropdown-button-"]');

            let clickedMenu = null;

            allButtons.forEach((btn, i) => {
                const menu = allMenus[i];
                if (btn.contains(event.target)) {
                    menu.classList.toggle('hidden');
                    clickedMenu = menu;
                }
            });

            allMenus.forEach(menu => {
                if (menu !== clickedMenu) {
                    menu.classList.add('hidden');
                }
            });
        });
    </script>
</x-app-layout>