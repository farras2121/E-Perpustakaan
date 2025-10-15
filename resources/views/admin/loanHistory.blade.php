<x-app-layout>
    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5 lg:pl-64">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            <!-- Container Utama -->
            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <!-- Header Tabel -->
                        <thead class="text-xs text-white uppercase bg-blue-500 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-4 py-3">Judul</th>
                                <th scope="col" class="px-4 py-3">Tanggal Pinjam</th>
                                <th scope="col" class="px-4 py-3">Tanggal Kembali</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <!-- Isi Tabel -->
                        <tbody>
                            @forelse ($pinjamBukus as $item)
                                <tr class="border-b dark:border-gray-700">
                                    <!-- Judul Buku -->
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ $item->book->Judul }}
                                    </th>
                                    <!-- Tanggal Pinjam -->
                                    <td class="px-4 py-3">{{ $item->tanggal_pinjam }}</td>
                                    <!-- Tanggal Kembali -->
                                    <td class="px-4 py-3">{{ $item->tanggal_kembali }}</td>
                                    <!-- Status -->
                                    <td class="px-4 py-3">{{ $item->status }}</td>
                                    <!-- Aksi -->
                                    <td class="px-4 py-3 flex items-center justify-end space-x-2">
                                        <!-- Form Perpanjang -->
                                        <form action="{{ route('pinjam.perpanjang', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <div class="flex items-center space-x-2">
                                                <input type="date" name="tanggal_kembali"
                                                    class="text-sm px-2 py-1 rounded border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring focus:ring-blue-300"
                                                    required>
                                                    <button class="relative inline-flex items-center justify-center p-0.5 mb-2 me-2 overflow-hidden text-sm font-medium text-gray-900 rounded-lg group bg-gradient-to-br from-purple-600 to-blue-500 group-hover:from-purple-600 group-hover:to-blue-500 hover:text-white dark:text-white focus:ring-4 focus:outline-none focus:ring-blue-300 dark:focus:ring-blue-800">
                                                        <span class="relative px-5 py-2.5 transition-all ease-in duration-75 bg-white dark:bg-gray-900 rounded-md group-hover:bg-opacity-0">
                                                        Perpanjang
                                                        </span>
                                                        </button>
                                            </div>
                                        </form>
                                        <!-- Form Kembalikan Paksa -->
                                        <form action="{{ route('pinjam.kembalikanPaksa', $item->id) }}" method="POST">
                                            @csrf
                                            @method('POST')
                                            <button class="relative inline-flex items-center justify-center p-0.5 mb-2 me-2 overflow-hidden text-sm font-medium text-gray-900 rounded-lg group bg-gradient-to-br from-pink-500 to-orange-400 group-hover:from-pink-500 group-hover:to-orange-400 hover:text-white dark:text-white focus:ring-4 focus:outline-none focus:ring-pink-200 dark:focus:ring-pink-800">
                                                <span class="relative px-5 py-2.5 transition-all ease-in duration-75 bg-white dark:bg-gray-900 rounded-md group-hover:bg-opacity-0">
                                                Kembalikan
                                                </span>
                                                </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <!-- Jika Tidak Ada Data -->
                                <tr>
                                    <td colspan="5" class="px-4 py-3 text-center text-gray-500 dark:text-gray-400">
                                        Tidak ada data peminjaman
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
