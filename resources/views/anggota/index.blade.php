<x-app-layout>
    <section class="lg:pl-64 px-6 py-8 lg:ml-10">
        <!-- Judul Halaman -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                Lemari Buku
            </h1>
            <p class="text-gray-600 dark:text-gray-400">
                Jelajahi koleksi buku kami dan pinjam sekarang!
            </p>
        </div>

        <!-- Kontainer Utama Buku -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Looping Buku -->
            @foreach ($books as $buku)
            <div class="max-w-sm p-6 bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-lg transition-shadow dark:bg-gray-800 dark:border-gray-700 ">
                <!-- Judul Buku -->
                <a href="#" class="block">
                    <h5 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">
                        Judul: {{ $buku->Judul }}
                    </h5>
                </a>
                <!-- Informasi Buku -->
                <p class="mb-3 text-gray-700 dark:text-gray-400">
                    <span class="font-medium">Penulis:</span> {{ $buku->Penulis }}
                </p>
               
                    <span
                        class="font-medium px-2 py-1 rounded-full {{ $buku->status == 1 ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                        {{ $buku->status == 1 ? 'Tersedia' : 'Tidak Tersedia' }}
                    </span>
                    <br><br>
                    <span class="font-medium">Stok:</span> {{ $buku->Jumlah_stok }}

                <p class="mb-3 mt-5 text-gray-700 dark:text-gray-400">
                    @if ($buku->status == '1' && $buku->Jumlah_stok > 0)
                        <button type="button" data-modal-target="modal-{{ $buku->id }}" data-modal-toggle="modal-{{ $buku->id }}" class="inline-flex items-center rounded-lg bg-primary-700 px-5 py-2.5 text-sm font-medium text-white hover:bg-primary-800 focus:outline-none focus:ring-4 focus:ring-primary-300 dark:bg-primary-700 dark:focus:ring-primary-800">
                        Pinjam Buku
                        </button>
                    @endif
                    
                </p>
                
  
                          <!-- Main modal -->
                          <div id="modal-{{ $buku->id }}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                              <div class="relative p-4 w-full max-w-md max-h-full">
                                  <!-- Modal content -->
                                  <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
                                      <!-- Modal header -->
                                      <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600">
                                          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                              Create New Product
                                          </h3>
                                          <button type="button"
                                          class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                          data-modal-toggle="modal-{{ $buku->id }}">
                                          <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                              xmlns="http://www.w3.org/2000/svg">
                                              <path fill-rule="evenodd"
                                                  d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                  clip-rule="evenodd"></path>
                                          </svg>
                                          <span class="sr-only">Close modal</span>
                                      </button>>
                                      </div>
                                      <!-- Modal body -->
                                      <form class="p-10" action="{{ route('anggota.store') }}" method="POST"
                                          multype="multipart/form-data">
                                          @csrf
                                          <input type="hidden" name="book_id" value="{{ $buku->id }}">
                                          <div class="grid gap-4 mb-4 grid-cols-2">
                                              <div class="col-span-2">
                                                  <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Anggota</label>
                                                  <input type="text" value="{{ auth()->user()->name }}" readonly name="nama" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Nama Anggota" required="">
                                              </div>
                                              <div class="col-span-2 sm:col-span-1">
                                                  <label for="price" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Judul</label>
                                                  <input type="teks" value="{{ $buku->Judul }}" name="judul" id="price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Judul Buku" required="">
                                              </div>
                                              <div class="col-span-2 sm:col-span-1">
                                                <label for="price" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Penulis</label>
                                                <input type="teks" value="{{ $buku->Penulis }}" name="penulis" id="price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Penulis Buku" required="">
                                            </div>
                                            <div class="col-span-2">
                                                <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kategori</label>
                                                <input type="text" value="{{ $buku->Kategori }}" readonly name="kategori" id="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="Kategori" required="">
                                            </div>
                                            <div class="col-span-2 sm:col-span-1">
                                                <label for="price" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal Pinjam</label>
                                                <input type="date" name="tanggal_pinjam" id="price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="$2999" required="">
                                            </div>
                                            <div class="col-span-2 sm:col-span-1">
                                                <label for="price" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal Kembali</label>
                                                <input type="date" name="tanggal_kembali" id="price" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500" placeholder="$2999" required="">
                                            </div>
                                           
                                              
                                          </div>
                                          <button type="submit" class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                                                                     <svg class="me-1 -ms-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M10 5a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0v-3H6a1 1 0 110-2h3V6a1 1 0 011-1z" clip-rule="evenodd"></path></svg>
                                              Tambah Buku
                                          </button>

                                          
                                      </form>
                                  </div>
                              </div>
                          </div>
                </a>
            </div>
            @endforeach
        </div>
    </section>
</x-app-layout>
