<x-app-layout>
    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5 lg:pl-64">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
                <div
                    class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
                    <div class="w-full md:w-1/2">

                    </div>
                </div>
                <div class="overflow-x-auto">
                                                                                   

                    
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400 table-auto">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-4 py-3">Judul Buku</th>
                                <th scope="col" class="px-4 py-3">Penulis</th>
                                <th scope="col" class="px-4 py-3">Kategori</th>
                                <th scope="col" class="px-4 py-3">Tahun Terbit</th>
                                <th scope="col" class="px-4 py-3">Jumlah Buku</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3">Deskripsi</th>
                                <th scope="col" class="px-4 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($books as $item)
                                <tr class="border-b dark:border-gray-700">
                                    <th scope="row"
                                        class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        {{ $item->Judul }}</th>
                                    <td class="px-4 py-3">{{ $item->Penulis }}</td>
                                    <td class="px-4 py-3">{{ $item->Kategori }}</td>
                                    <td class="px-4 py-3">{{ $item->Tahun_terbit }}</td>
                                    <td class="px-4 py-3">{{ $item->Jumlah_stok }}

                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="font-medium px-2 py-1 rounded-full {{ $item->status == '0' ? 'bg-red-500 text-white' : 'bg-green-500 text-white' }}">
                                            {{ $item->status == '0' ? 'Tidak Tersedia' : 'Tersedia' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $item->Deskripsi }}</td>
                                    <td class="px-4 py-3">


                                        <!-- Tombol Edit -->
                                        <a href="{{ route('books.edit', $item->id) }}"
                                            class="text-blue-500 hover:text-blue-700">
                                            Edit
                                        </a>

                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('books.destroy', $item->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 hover:text-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center px-4 py-3">Tidak ada data buku</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </section>
</x-app-layout>
