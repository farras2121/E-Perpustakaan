<x-app-layout>
    <div class="container mx-auto py-8 lg:pl-64">
    <div class="mb-8 flex flex-col items-start justify-between space-y-4 sm:flex-row sm:space-y-0">
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white">
                    Edit Email
                </h1>
            </div>

        <div class="bg-white shadow-md rounded-lg p-6">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                    <input type="text" name="name" id="name"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                          value="{{ $user->name }}" required>
                </div>


                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="text" name="email" id="email"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        value="{{ $user->email }}" required>
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" id="password"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        value="" required>
                </div>
        
                <div class="flex justify-end space-x-4">
                    <button  type="submit" class="relative inline-flex items-center justify-center p-0.5 mb-2 me-2 overflow-hidden text-sm font-medium text-gray-900 rounded-lg group bg-gradient-to-br">
                        <a class="inline-flex items-center justify-center px-5 py-3 text-base font-medium text-center text-white bg-blue-500 rounded-lg hover:bg-blue-600 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-800">
                            Simpan
                        </a>
                    </button>

                    <a href="{{ route('users.index') }}">  
                    <button class="relative inline-flex items-center justify-center p-0.5 mb-2 me-2 overflow-hidden text-sm font-medium text-gray-900 rounded-lg group bg-gradient-to-br ">
                        <a class="inline-flex items-center justify-center px-5 py-3 text-base font-medium text-center text-white bg-yellow-500 border border-yellow-500 rounded-lg hover:bg-yellow-600 focus:ring-4 focus:ring-yellow-300 dark:focus:ring-yellow-800">
                            Batal
                        </a>
                    </button>
                    </a>

                    
                   
           
                        
                 
                    
                </div>
            </form>
        </div>
    </div>
</x-app-layout>