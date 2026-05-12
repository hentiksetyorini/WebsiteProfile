<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Tailwind Version</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-900">
    <div class="py-24 sm:py-32">
        <header class="absolute inset-x-0 top-0 z-50">
            <!-- Navbar tetap di kiri atas menggunakan justify-between dan padding standar -->
            <nav aria-label="Global" class="flex items-center justify-between p-6 lg:px-8">      
                <div class="flex lg:hidden">
                    <button type="button" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-200">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-6">
                            <path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <!-- Menu Desktop tetap di kiri -->
                <div class="hidden lg:flex lg:gap-x-12">
                    <a href="{{ url('/home') }}" class="text-sm/6 font-semibold text-white hover:text-indigo-400 transition">HOME</a>
                    <a href="{{ url('/about') }}" class="text-sm/6 font-semibold text-white hover:text-indigo-400 transition">ABOUT</a>
                    <a href="{{ url('/blog') }}" class="text-sm/6 font-semibold text-white hover:text-indigo-400 transition">BLOG</a>
                    <a href="{{ url('/contact') }}" class="text-sm/6 font-semibold text-white border-b-2 border-indigo-500 pb-1">CONTACT</a>
                </div>      
            </nav>
        </header>

        <main class="relative isolate px-6 pt-32 lg:px-8">
            <div class="mx-auto max-w-7xl">            
                <!-- JARAK DITAMBAHKAN DI SINI (mb-16) -->
                <div class="max-w-2xl mb-16">
                    <h2 class="text-4xl font-bold tracking-tight text-white sm:text-6xl">Get in touch</h2>
                    <p class="mt-6 text-lg leading-8 text-gray-400">
                        Punya pertanyaan atau ingin berkolaborasi? Tim kami siap membantu Anda mengembangkan solusi teknologi web yang modern. 
                    </p>
                </div>

                <!-- Grid Kartu Kontak -->
                <div class="grid grid-cols-1 gap-x-8 gap-y-12 lg:grid-cols-2">                
                    <div class="rounded-2xl bg-white/5 p-8 ring-1 ring-white/10 hover:bg-white/10 transition">
                        <h3 class="text-base font-semibold leading-7 text-white">Hentik Setyorini</h3>
                        <dl class="mt-3 space-y-1 text-sm leading-6 text-gray-400">
                            <div>
                                <a class="font-semibold text-indigo-400 hover:text-indigo-300" href="mailto:hentiksetyorini@gmail.com">
                                    hentiksetyorini@gmail.com
                                </a>
                            </div>
                            <dd>+6281515041021</dd>
                            <div class="mt-2 pt-2 border-t border-white/5">
                                <a href="#" class="flex items-center gap-x-2 text-gray-300 hover:text-white transition">
                                    <span class="text-indigo-400 font-bold">in</span> linkedin.com/in/hentik-dev
                                </a>
                            </div>
                        </dl>
                    </div>                    
                    
                    <div class="rounded-2xl bg-white/5 p-8 ring-1 ring-white/10 hover:bg-white/10 transition">
                        <h3 class="text-base font-semibold leading-7 text-white">Rona Ziyadatun Nabila</h3>
                        <dl class="mt-3 space-y-1 text-sm leading-6 text-gray-400">
                            <div>
                                <a class="font-semibold text-indigo-400 hover:text-indigo-300" href="mailto:ronazyaaa__@gmail.com">
                                    ronazyaaa__@gmail.com
                                </a>
                            </div>
                            <dd>+628655959203</dd>
                            <div class="mt-2 pt-2 border-t border-white/5">
                                <a href="#" class="flex items-center gap-x-2 text-gray-300 hover:text-white transition">
                                    <span class="text-indigo-400 font-bold">in</span> linkedin.com/in/ronaaazya-dev
                                </a>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-2xl bg-white/5 p-8 ring-1 ring-white/10 hover:bg-white/10 transition">
                        <h3 class="text-base font-semibold leading-7 text-white">Aniela Sahda Nur Aini</h3>
                        <dl class="mt-3 space-y-1 text-sm leading-6 text-gray-400">
                            <div>
                                <a class="font-semibold text-indigo-400 hover:text-indigo-300" href="mailto:anielasahdanuraini@gmail.com">
                                    anielasahdanuraini@gmail.com
                                </a>
                            </div>
                            <dd>+62895330207621</dd>
                            <div class="mt-2 pt-2 border-t border-white/5">
                                <a href="#" class="flex items-center gap-x-2 text-gray-300 hover:text-white transition">
                                    <span class="text-indigo-400 font-bold">in</span> linkedin.com/in/anielasahda-dev
                                </a>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-2xl bg-white/5 p-8 ring-1 ring-white/10 hover:bg-white/10 transition">
                        <h3 class="text-base font-semibold leading-7 text-white">Audiya Putri Ramadhani</h3>
                        <dl class="mt-3 space-y-1 text-sm leading-6 text-gray-400">
                            <div>
                                <a class="font-semibold text-indigo-400 hover:text-indigo-300" href="mailto:audiyapr@gmail.com">
                                    audiyapr@gmail.com
                                </a>
                            </div>
                            <dd>+6285708273233</dd>
                            <div class="mt-2 pt-2 border-t border-white/5">
                                <a href="#" class="flex items-center gap-x-2 text-gray-300 hover:text-white transition">
                                    <span class="text-indigo-400 font-bold">in</span> linkedin.com/in/audiyaa-dev
                                </a>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <footer class="bg-gray-900 border-t border-white/10">
        <div class="mx-auto max-w-7xl px-6 py-12 md:flex md:items-center md:justify-between lg:px-8">      
            <div class="md:order-1">
                <p class="text-center text-sm/6 text-gray-400 md:text-left">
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