<x-app-layout>
    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12 lg:pl-64">

            
            <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
            <div class=" m-5 flex flex-col items-start justify-between space-y-4 sm:flex-row sm:space-y-0">
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">
                    LIST PINJAM BUKU</h1>
            </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-4 py-3">Judul Buku</th>
                                <th scope="col" class="px-4 py-3">Penulis</th>
                                <th scope="col" class="px-4 py-3">Tanggal Pinjam</th>
                                <th scope="col" class="px-4 py-3">Tanggal Kembali</th>
                                <th scope="col" class="px-4 py-3">Pengingat Pengembalian</th>
                                <th scope="col" class="px-4 py-3">Status</th>
                                <th scope="col" class="px-4 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($loans as $loan)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <td class="px-4 py-3">{{ $loan->book->Judul }}</td>
                                    <td class="px-4 py-3">{{ $loan->book->Penulis }}</td>
                                    <td class="px-4 py-3">{{ $loan->tanggal_pinjam }}</td>
                                    <td class="px-4 py-3">{{ $loan->tanggal_kembali }}</td>
                                        <td class="px-4 py-3 ">
                                        @php
                                            $today = \Carbon\Carbon::now();
                                            $tanggal_kembali = \Carbon\Carbon::parse($loan->tanggal_kembali);
                                            $days_left = $today->diffInDays($tanggal_kembali, false);
                                        @endphp

                                        @if ($days_left > 0)
                                            {{ floor($days_left) }} hari
                                        @elseif ($days_left === 0)
                                            Hari ini
                                        @else
                                            {{ floor(abs($days_left)) }} hari
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">{{ $loan->status }}</td>
                                    <td class="px-4 py-3">
                                        @if ($loan->status === 'borrowed')
                                            <form action="{{ route('anggota.kembalikan', $loan->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                    <button class="relative inline-flex items-center justify-center p-0.5 mb-2 me-2 overflow-hidden text-sm font-medium text-gray-900 rounded-lg group bg-gradient-to-br from-cyan-500 to-blue-500 group-hover:from-cyan-500 group-hover:to-blue-500 hover:text-white dark:text-white focus:ring-4 focus:outline-none focus:ring-cyan-200 dark:focus:ring-cyan-800">
                                        <span class="relative px-5 py-2.5 transition-all ease-in duration-75 bg-white dark:bg-gray-900 rounded-md group-hover:bg-opacity-0">
                                             Kembalikan
                                            </span>
                                    </button>
                                            </form>
                                        @endif
                                    </td>

                                </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>