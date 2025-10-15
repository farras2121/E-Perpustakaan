<x-app-layout>
    <section class="bg-white dark:bg-gray-900 lg:pl-64">
        <!-- Header Section -->
        <div class="grid max-w-screen-xl px-4 py-8 mx-auto lg:gap-8 xl:gap-0 lg:py-16 lg:grid-cols-12">
            <!-- Image Section -->
            <div class="hidden lg:mt-0 lg:col-span-5 lg:flex">
                <img src="/image/3Siswa.png" alt="Illustration">
            </div>
            <div class="mr-auto place-self-center lg:col-span-7 ">
                <h1 class="max-w-2xl mb-4 text-4xl font-extrabold tracking-tight leading-none md:text-5xl xl:text-6xl dark:text-white">
                    Selamat Pagi, {{ Auth::user()->name }}!
                </h1>
                <p class="max-w-2xl mb-6 font-light text-gray-500 lg:mb-8 md:text-lg lg:text-xl dark:text-gray-400">
                    
                    Selamat Datang di E-Perpustakaan SMK PES🌟T   📖</p>

                    <p class="max-w-2xl mb-6 font-light text-gray-500 lg:mb-8 md:text-lg lg:text-xl dark:text-gray-400">
                    “Buku adalah jendela dunia, dan di sinilah perjalanan Anda dimulai.”
                    </p>
                
                <div class="flex space-x-4">
                    <a href="{{ route('anggota.index') }}" class="inline-flex items-center justify-center px-5 py-3 text-base font-medium text-center text-white bg-blue-500 rounded-lg hover:bg-blue-600 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800">
                        Baca Buku
                    </a>
                    <a href="{{ route('anggota.create') }}" class="inline-flex items-center justify-center px-5 py-3 text-base font-medium text-center text-white bg-yellow-500 border border-yellow-500 rounded-lg hover:bg-yellow-600 focus:ring-4 focus:ring-yellow-300 dark:focus:ring-yellow-800">
                        Pinjam Buku
                    </a>
                    
                </div>
            </div>
        </div><br><br>
        <div class="max-w-screen-xl px-4 py-8 mx-auto">
            <h1 class="mb-6 text-gray-600 dark:text-gray-400">
                    <b>-💡 Apa yang Bisa Anda Temukan?</b><br>

                    <b>Koleksi Lengkap:</b> Jelajahi berbagai genre, dari fiksi hingga referensi akademik.<br>
                    <b>Kemudahan Akses:</b> Temukan dan pinjam buku hanya dengan beberapa klik.<br>
                    <b>Aktivitas Terkini:</b> Pantau riwayat peminjaman, pengembalian, dan status koleksi Anda.<br><br>

                    <b>-📌 Fitur Unggulan</b><br>
                    <b>Rekomendasi Buku:</b> Temukan buku populer berdasarkan minat Anda.<br>
                    <b>Notifikasi Pintar:</b> Dapatkan pengingat untuk pengembalian buku tepat waktu.<br>
                    <b>Statistik Pembaca:</b> Lihat jumlah buku yang telah Anda baca dan pencapaian literasi Anda.<br><br>

                    <b>-✨ Mengapa Membaca Itu Penting?</b><br>
                    Membaca bukan hanya tentang kata-kata, tetapi tentang membuka wawasan, memperkaya ilmu, dan merangkai mimpi.<br><br>

                    <b>Mari ciptakan kebiasaan membaca, satu halaman setiap hari. Temukan, nikmati, dan bagikan semangat literasi!<br><br>
                    Selamat menjelajah dunia pengetahuan!🚀</b>

            </h1>
        </div>
        
        <!-- Info Dashboard Section -->
        <div class="max-w-screen-xl px-4 py-8 mx-auto">
            <h2 class="text-2xl font-bold mb-4 dark:text-white">Info Dashboard Buku</h2>
            <p class="mb-6 text-gray-600 dark:text-gray-400">
                Dashboard Informasi Buku: Genre Buku Yang Ada Di E-Perpustakaan.
            </p>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                <!-- Card Item -->
                <div class="p-6 text-center bg-green-100 rounded-lg dark:bg-green-900">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="50" height="50" class="mx-auto mb-4">
                        <!-- Cover -->
                        <rect x="8" y="8" width="48" height="48" fill="#4CAF50" stroke="#2E7D32" stroke-width="2" rx="4" ry="4" />
                        <!-- Spine -->
                        <rect x="8" y="8" width="8" height="48" fill="#2E7D32" />
                        <!-- Pages -->
                        <rect x="16" y="12" width="40" height="40" fill="#FAFAFA" />
                        <!-- Lines on pages -->
                        <a x1="20" y1="16" x2="52" y2="16" stroke="#BDBDBD" stroke-width="1" />
                        <a x1="20" y1="22" x2="52" y2="22" stroke="#BDBDBD" stroke-width="1" />
                        <a x1="20" y1="28" x2="52" y2="28" stroke="#BDBDBD" stroke-width="1" />
                        <a x1="20" y1="34" x2="52" y2="34" stroke="#BDBDBD" stroke-width="1" />
                        <a x1="20" y1="40" x2="52" y2="40" stroke="#BDBDBD" stroke-width="1" />
                        <!-- Bookmark -->
                        <path d="M48 12 L56 16 L48 20 Z" fill="#FFC107" />
                    </svg>
                    <h3 class="text-lg font-bold">Novel</h3>
                    <p class="text-4xl font-extrabold mt-2"></p>
                </div>
                
                <div class="p-6 text-center bg-teal-100 rounded-lg dark:bg-teal-900">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="50" height="50" class="mx-auto mb-4">
                        <!-- Cover -->
                        <rect x="12" y="8" width="40" height="48" fill="#26A69A" stroke="#00796B" stroke-width="2" rx="4" ry="4" />
                        <!-- Pages -->
                        <rect x="14" y="12" width="36" height="40" fill="#E0F2F1" />
                        <!-- Lines on pages -->
                        <a x1="18" y1="16" x2="48" y2="16" stroke="#BDBDBD" stroke-width="1" />
                        <a x1="18" y1="22" x2="48" y2="22" stroke="#BDBDBD" stroke-width="1" />
                        <a x1="18" y1="28" x2="48" y2="28" stroke="#BDBDBD" stroke-width="1" />
                        <a x1="18" y1="34" x2="48" y2="34" stroke="#BDBDBD" stroke-width="1" />
                        <a x1="18" y1="40" x2="48" y2="40" stroke="#BDBDBD" stroke-width="1" />
                        <!-- Shadow for the book cover -->
                        <rect x="10" y="10" width="40" height="48" fill="none" stroke="#004D40" stroke-width="2" />
                        <!-- Bookmark -->
                        <path points="48,12 52,20 48,20" fill="#FF5722" />
                    </svg>
                    <h3 class="text-lg font-bold">Fiksi</h3>
                    <p class="text-4xl font-extrabold mt-2"></p>
                </div>
                
                <div class="p-6 text-center bg-orange-100 rounded-lg dark:bg-orange-900">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="50" height="50" class="mx-auto mb-4">
                        <!-- Book cover -->
                        <rect x="12" y="10" width="40" height="44" fill="#FFA726" stroke="#FB8C00" stroke-width="2" rx="4" ry="4" />
                        <!-- Pages -->
                        <rect x="14" y="12" width="36" height="40" fill="#FFECB3" />
                        <!-- Book spine -->
                        <rect x="10" y="10" width="4" height="44" fill="#FFB74D" />
                        <!-- Circular return arrow -->
                        <circle cx="32" cy="30" r="10" fill="#FFF8E1" />
                        <path d="M34,22 a8,8 0 1,1 -4,0" fill="none" stroke="#FFA726" stroke-width="2" />
                        <path d="M32,20 l-3,2 l3,2" fill="#FFA726" />
                    </svg>
                    <h3 class="text-lg font-bold">Pendidikan</h3>
                    <p class="text-4xl font-extrabold mt-2"></p>
                </div>
                
                <div class="p-6 text-center bg-red-100 rounded-lg dark:bg-red-900">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="50" height="50" class="mx-auto mb-4">
                        <!-- Book -->
                        <rect x="12" y="10" width="40" height="44" fill="#FFF9C4" stroke="#FBC02D" stroke-width="2" rx="4" ry="4" />
                        <!-- Pages -->
                        <rect x="14" y="12" width="36" height="40" fill="#FFECB3" />
                        <!-- Book spine -->
                        <rect x="10" y="10" width="4" height="44" fill="#FFC107" />
                        <!-- Quill -->
                        <path d="M50 30 L56 24 C55 25 54 26 53 27 L50 30" fill="#8D6E63" />
                        <path d="M53 27 Q52 25 54 24 C56 24 54 26 53 27 Z" fill="#6D4C41" />
                        <!-- Scroll -->
                        <rect x="20" y="30" width="20" height="10" fill="#E0E0E0" rx="2" />
                        <line x1="20" y1="32" x2="40" y2="32" stroke="#9E9E9E" stroke-width="1" />
                        <line x1="20" y1="36" x2="40" y2="36" stroke="#9E9E9E" stroke-width="1" />
                        <!-- Decorative lines -->
                        <line x1="20" y1="40" x2="20" y2="42" stroke="#757575" stroke-width="2" />
                        <line x1="40" y1="40" x2="40" y2="42" stroke="#757575" stroke-width="2" />
                    </svg>
                    <h3 class="text-lg font-bold">Sejarah</h3>
                    <p class="text-4xl font-extrabold mt-2"></p>
                </div>
                

                <div class="p-6 text-center bg-blue-100 rounded-lg dark:bg-blue-900">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="50" height="50" class="mx-auto mb-4">
                        <!-- Book cover -->
                        <rect x="12" y="10" width="40" height="44" fill="#90CAF9" stroke="#1E88E5" stroke-width="2" rx="4" ry="4" />
                        <!-- Pages -->
                        <rect x="14" y="12" width="36" height="40" fill="#E3F2FD" />
                        <!-- Book spine -->
                        <rect x="10" y="10" width="4" height="44" fill="#64B5F6" />
                        <!-- Person silhouette -->
                        <circle cx="32" cy="28" r="8" fill="#1E88E5" />
                        <rect x="28" y="36" width="8" height="12" fill="#1E88E5" rx="2" />
                        <!-- Decorative lines -->
                        <line x1="20" y1="50" x2="44" y2="50" stroke="#1E88E5" stroke-width="1.5" />
                        <line x1="20" y1="53" x2="44" y2="53" stroke="#1E88E5" stroke-width="1.5" />
                    </svg>
                    <h3 class="text-lg font-bold">Biografi</h3>
                    <p class="text-4xl font-extrabold mt-2"></p>
                </div>
                
                
            </div>
        </div>
    </section>
</x-app-layout>
