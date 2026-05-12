<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>ABOUT</title>  
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
</head>
<body class="bg-gray-900">
    <div class="flex flex-col min-h-screen bg-gray-900">
    <header class="bg-gray-900 z-50">
      <nav aria-label="Global" class="flex items-center justify-between p-6 lg:px-8">      
        <div class="flex lg:hidden">
          <button type="button" command="show-modal" commandfor="mobile-menu" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-200">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" class="size-6">
              <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </button>
        </div>
        <div class="hidden lg:flex lg:gap-x-12">
          <a href=" /home" class="text-sm/6 font-semibold text-white">HOME</a>
          <a href="{{ url('/about') }}" class="text-sm/6 font-semibold text-white border-b-2 border-indigo-500">ABOUT</a>
          <a href="{{ url('/blog') }}" class="text-sm/6 font-semibold text-white">BLOG</a>
          <a href="{{ url('/contact') }}" class="text-sm/6 font-semibold text-white">CONTACT</a>
        </div>      
      </nav>
    </header>
    <main class="grow flex items-center justify-center py-12">
      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-x-8 gap-y-16 lg:grid-cols-3">
          
          <div class="max-w-xl">
            <h2 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">Struktur Anggota Kelompok</h2>
            <p class="mt-6 text-lg/8 text-gray-400">
              Kami adalah tim mahasiswa Informatika yang berdedikasi untuk mengeksplorasi teknologi web modern.
            </p>
          </div>

          <ul role="list" class="grid gap-x-8 gap-y-12 sm:grid-cols-2 xl:col-span-2">
            <li class="flex items-center gap-x-6">
              <img src="{{ asset('img/rona.png') }}" alt="" class="size-16 rounded-full ring-1 ring-white/10" />
              <div>
                <h3 class="text-base/7 font-semibold text-white">Rona Ziyadatun Nabila</h3>
                <p class="text-sm/6 font-semibold text-indigo-400">Frontend-Ketua</p>
              </div>
            </li>
            <li class="flex items-center gap-x-6">
              <img src="{{ asset('img/hentik.jpg') }}" alt="" class="size-16 rounded-full ring-1 ring-white/10" />
              <div>
                <h3 class="text-base/7 font-semibold text-white">Hentik Setyorini</h3>
                <p class="text-sm/6 font-semibold text-indigo-400">Backend-Anggota</p>
              </div>
            </li>
            <li class="flex items-center gap-x-6">
              <img src="{{ asset('img/audy.jpeg') }}" alt="" class="size-16 rounded-full ring-1 ring-white/10" />
              <div>
                <h3 class="text-base/7 font-semibold text-white">Audiya Putri Ramadhani</h3>
                <p class="text-sm/6 font-semibold text-indigo-400">Frontend-Anggota</p>
              </div>
            </li>
            <li class="flex items-center gap-x-6">
              <img src="{{ asset('img/lala.png') }}" alt="" class="size-16 rounded-full ring-1 ring-white/10" />
              <div>
                <h3 class="text-base/7 font-semibold text-white">Aniela Sahda Nur Aini</h3>
                <p class="text-sm/6 font-semibold text-indigo-400">Backend-Anggota</p>
              </div>
            </li>
          </ul>

        </div>
      </div>
    </main>
<footer class="bg-gray-900 border-t border-white/10">
    <div class="mx-auto max-w-7xl px-6 py-12 md:flex md:items-center md:justify-between lg:px-8">      
      <div class="mt-8 md:order-1 md:mt-0">
        <p class="text-center text-sm/6 text-gray-400">
          &copy; 2026 Kelompok II - Pemrograman Web Lanjutan.
        </p>
        <p class="mt-1 text-center text-xs text-gray-500 md:text-left">
          Dibuat oleh: Hentik, Aniela, Audiya, Rona
        </p>
      </div>
    </div>
  </footer>  

  </div>
</body>
</html>