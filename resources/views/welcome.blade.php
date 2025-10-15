<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>E-Perpustakaan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-50 to-blue-100 min-h-screen flex items-center justify-center">

  <div class="bg-white shadow-2xl rounded-3xl p-12 max-w-6xl w-full flex flex-col md:flex-row items-center space-y-12 md:space-y-0 md:space-x-16 transform hover:scale-105 transition-transform duration-500">
    
    <!-- Bagian Kiri: Gambar -->
    <div class="relative w-full md:w-1/2 flex justify-center">
      <img src="/image/3Siswa.png" alt="Ilustrasi Siswa" class="rounded-full relative z-10 shadow-md w-48 h-48 md:w-56 md:h-56 object-cover">
      
    </div>
    
    <!-- Bagian Kanan: Teks -->
    <div class="w-full md:w-1/2 text-center md:text-left">
      <h1 class="text-4xl md:text-5xl font-extrabold text-blue-600 leading-tight">
        Selamat Datang Di <br> 
        <span class="text-yellow-500">E-Perpustakaan</span>
      </h1>
      <p class="text-xl text-blue-600 mt-4"><b>SMK Pesat IT XPRO</b></p>
      <div class="mt-6 flex justify-center md:justify-start">
        <a href="{{ route('login') }}"
           class="inline-block bg-gradient-to-r from-blue-600 to-yellow-500 text-white px-8 py-3 text-lg font-medium rounded-full shadow-lg 
                  hover:from-yellow-500 hover:to-blue-600 transform hover:-translate-y-1 transition-all duration-300 ease-in-out">
          Login
        </a>
      </div>
      
    </div>

  </div>

</body>
</html>
