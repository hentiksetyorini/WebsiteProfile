<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
   @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
</head>
<body>
  <div class="bg-gray-900 py-24 sm:py-32">
  <header class="absolute inset-x-0 top-0 z-50">
    <nav aria-label="Global" class="flex items-center justify-between p-6 lg:px-8">      
      <div class="flex lg:hidden">
        <button type="button" command="show-modal" commandfor="mobile-menu" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-200">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </button>
      </div>
      <div class="hidden lg:flex lg:gap-x-12">
        <a href="{{ url('/home') }}"class="text-sm/6 font-semibold text-white">HOME</a>
        <a href="{{ url('/about') }}" class="text-sm/6 font-semibold text-white">ABOUT</a>
        <a href="{{ url('/blog') }}" class="text-sm/6 font-semibold text-white">BLOG</a>
        <a href="{{ url('/contact') }}"class="text-sm/6 font-semibold text-white">CONTACT</a>
      </div>      
    </nav>
    <el-dialog>
      <dialog id="mobile-menu" class="backdrop:bg-transparent lg:hidden">
        <div tabindex="0" class="fixed inset-0 focus:outline-none">
          <el-dialog-panel class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto bg-gray-900 p-6 sm:max-w-sm sm:ring-1 sm:ring-gray-100/10">
            
            <div class="mt-6 flow-root">
              <div class="-my-6 divide-y divide-white/10">
                <div class="space-y-2 py-6">
                  <a href="{{ url('/home') }}" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">HOME</a>
                  <a href="{{ url('/about') }}" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">ABOUT</a>
                  <a href="{{ url('/blog') }}" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">BLOG</a>
                  <a href="{{ url('/contact') }}" class="-mx-3 block rounded-lg px-3 py-2 text-base/7 font-semibold text-white hover:bg-white/5">CONTACT</a>
                </div>
              </div>
            </div>
          </el-dialog-panel>
        </div>
      </dialog>
    </el-dialog>
  </header>
     <div class="bg-gray-900 py-24 sm:py-32">
  <div class="mx-auto max-w-7xl px-6 lg:px-8">
    
    <div class="mx-auto max-w-2xl lg:mx-0">
      <h2 class="text-4xl font-semibold tracking-tight text-white sm:text-5xl">From the blog</h2>
      <p class="mt-2 text-lg/8 text-gray-300">Wawasan seputar pengembangan teknologi web dari tim kami.</p>
    </div>

    <div class="mx-auto mt-10 grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 border-t border-gray-700 pt-10 sm:mt-16 sm:pt-16 lg:mx-0 lg:max-w-none lg:grid-cols-3">
      
      <article class="flex max-w-xl flex-col items-start justify-between">
        <div class="flex items-center gap-x-4 text-xs">
          <time datetime="2025-05-03" class="text-gray-400">{{ $artikels[0]['tanggal'] }}</time>
          <span class="relative z-10 rounded-full bg-gray-800/60 px-3 py-1.5 font-medium text-indigo-400">Backend</span>
        </div>
        <div class="group relative grow">
          <h3 class="mt-3 text-lg/6 font-semibold text-white group-hover:text-gray-300 transition">
            <a href="{{ url('/blog/article1') }}">
              <span class="absolute inset-0"></span>
              {{ $artikels[0]['judul'] }}
            </a>
          </h3>
          <p class="mt-5 line-clamp-3 text-sm/6 text-gray-400">{{ $artikels[0]['isi'] }}</p>
        </div>
        <div class="relative mt-8 flex items-center gap-x-4">
          <img src="/img/lala.png" alt="" class="size-10 rounded-full bg-gray-800" />
          <div class="text-sm/6">
            <p class="font-semibold text-white">
              {{ $artikels[0]['penulis'] }}
            </p>
            <p class="text-gray-400">Back-end Developer</p>
          </div>
        </div>
      </article>

      <article class="flex max-w-xl flex-col items-start justify-between">
        <div class="flex items-center gap-x-4 text-xs">
          <time datetime="2025-05-03" class="text-gray-400">{{ $artikels[1]['tanggal'] }}</time>
          <span class="relative z-10 rounded-full bg-gray-800/60 px-3 py-1.5 font-medium text-emerald-400">Framework</span>
        </div>
        <div class="group relative grow">
          <h3 class="mt-3 text-lg/6 font-semibold text-white group-hover:text-gray-300 transition">
            <a href="{{ url('/blog/article2') }}">
              <span class="absolute inset-0"></span>
              {{ $artikels[1]['judul'] }}
            </a>
          </h3>
          <p class="mt-5 line-clamp-3 text-sm/6 text-gray-400">{{ $artikels[1]['isi'] }}</p>
        </div>
        <div class="relative mt-8 flex items-center gap-x-4">
          <img src="/img/lala.png" alt="" class="size-10 rounded-full bg-gray-800" />
          <div class="text-sm/6">
            <p class="font-semibold text-white">
              {{ $artikels[1]['penulis'] }}
            </p>
            <p class="text-gray-400">Student at UNISBA</p>
          </div>
        </div>
      </article>

      <article class="flex max-w-xl flex-col items-start justify-between">
        <div class="flex items-center gap-x-4 text-xs">
          <time datetime="2025-05-03" class="text-gray-400">{{ $artikels[2]['tanggal'] }}</time>
          <span class="relative z-10 rounded-full bg-gray-800/60 px-3 py-1.5 font-medium text-pink-400">Modern CSS</span>
        </div>
        <div class="group relative grow">
          <h3 class="mt-3 text-lg/6 font-semibold text-white group-hover:text-gray-300 transition">
            <a href="{{ url('/blog/article3') }}">
              <span class="absolute inset-0"></span>
              {{ $artikels[2]['judul'] }}
            </a>
          </h3>
          <p class="mt-5 line-clamp-3 text-sm/6 text-gray-400">{{ $artikels[2]['isi'] ?? 'Klik untuk membaca selengkapnya...'}}</p>
        </div>
        <div class="relative mt-8 flex items-center gap-x-4">
          <img src="/img/lala.png" alt="" class="size-10 rounded-full bg-gray-800" />
          <div class="text-sm/6">
            <p class="font-semibold text-white">
              {{ $artikels[2]['penulis'] }}
            </p>
            <p class="text-gray-400">UI/UX Designer</p>
          </div>
        </div>
      </article>

    </div>
  </div>
</div>
  </div>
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
</body>
</html>