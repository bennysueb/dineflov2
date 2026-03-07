<div class="bg-white dark:bg-[#0B0F19] text-gray-600 dark:text-gray-300 min-h-screen font-sans selection:bg-indigo-500 selection:text-white overflow-x-hidden transition-colors duration-300" x-data="{ mobileMenu: false }">
    {{-- Skip to Content for Keyboard Users --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[100] focus:px-6 focus:py-3 focus:bg-indigo-600 focus:text-white focus:rounded-full focus:font-bold focus:shadow-2xl">
        Skip to Content
    </a>
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 10px 40px -10px rgba(0, 0, 0, 0.05);
        }
        .dark .glass-panel {
            background: rgba(17, 24, 39, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
        }
        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(90deg, #6366f1, #a855f7);
        }
        .dark .text-gradient {
            background-image: linear-gradient(90deg, #818cf8, #c084fc);
        }
        .text-gradient-gold {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-image: linear-gradient(90deg, #D97706, #EA580C);
        }
        .dark .text-gradient-gold {
            background-image: linear-gradient(90deg, #F59E0B, #F15A25);
        }
    </style>

    <!-- 1. Navbar -->
    <nav class="fixed top-0 w-full z-50 glass-panel border-b-0 border-gray-200 dark:border-white/10 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-3 cursor-pointer" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
                    @if($settings->site_logo)
                        <img src="{{ Storage::url($settings->site_logo) }}" alt="{{ $settings->site_name }}" class="h-10 w-auto object-contain">
                    @else
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                    @endif
                    <span class="font-bold text-2xl tracking-tight text-gradient-gold">{{ $settings->site_name }}</span>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#fitur" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-white transition">Fitur</a>
                    <a href="#solusi" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-white transition">Solusi</a>
                    <a href="#komparasi" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-white transition">Komparasi</a>
                    <a href="#harga" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-white transition">Harga</a>
                    <div class="w-px h-5 bg-gray-200 dark:bg-gray-700"></div>
                    
                    {{-- Theme Toggle --}}
                    <button @click="theme = theme === 'light' ? 'dark' : 'light'; updateTheme()" 
                            :aria-label="theme === 'light' ? 'Ganti ke mode gelap' : 'Ganti ke mode terang'"
                            class="p-2 rounded-xl bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-500 dark:text-gray-400 hover:bg-white dark:hover:bg-white/10 transition-all focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <svg x-show="theme === 'light'" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <svg x-show="theme === 'dark' || theme === 'system'" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                        </svg>
                    </button>

                    <a href="{{ route('filament.restaurant.auth.login') }}" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-white transition">Login Restoran</a>
                    <a href="{{ route('frontend.restaurants.index') }}" class="px-5 py-2.5 rounded-full bg-primary-50 dark:bg-white/10 hover:bg-primary-100 dark:hover:bg-white/20 border border-primary-100 dark:border-white/10 text-primary-700 dark:text-white text-sm font-bold transition shadow-sm backdrop-blur-sm">
                        Cari Resto
                    </a>
                </div>

                {{-- Mobile Menu Button & Theme Toggle --}}
                <div class="flex items-center gap-2 md:hidden">
                    <button @click="theme = theme === 'light' ? 'dark' : 'light'; updateTheme()" 
                            class="p-2 rounded-xl bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-500 dark:text-gray-400">
                        <svg x-show="theme === 'light'" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                        </svg>
                        <svg x-show="theme === 'dark' || theme === 'system'" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                        </svg>
                    </button>
                    <button @click="mobileMenu = !mobileMenu" class="p-2 rounded-xl bg-gray-100 dark:bg-white/5 text-gray-600 dark:text-gray-300">
                        <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                        <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu Panel --}}
        <div x-show="mobileMenu" x-cloak x-collapse class="md:hidden border-t border-gray-200 dark:border-white/10 bg-white/95 dark:bg-[#0B0F19]/95 backdrop-blur-md">
            <div class="px-4 py-6 space-y-4">
                <a @click="mobileMenu = false" href="#fitur" class="block text-sm font-medium text-gray-600 dark:text-gray-300">Fitur</a>
                <a @click="mobileMenu = false" href="#solusi" class="block text-sm font-medium text-gray-600 dark:text-gray-300">Solusi</a>
                <a @click="mobileMenu = false" href="#komparasi" class="block text-sm font-medium text-gray-600 dark:text-gray-300">Komparasi</a>
                <a @click="mobileMenu = false" href="#harga" class="block text-sm font-medium text-gray-600 dark:text-gray-300">Harga</a>
                <div class="h-px bg-gray-200 dark:bg-gray-800"></div>
                <a href="{{ route('filament.restaurant.auth.login') }}" class="block text-sm font-medium text-gray-600 dark:text-gray-300">Login Restoran</a>
                <a href="{{ route('frontend.restaurants.index') }}" class="block w-full py-3 text-center rounded-xl bg-primary-600 text-white font-bold text-sm shadow-lg shadow-primary-500/20">Cari Restoran</a>
            </div>
        </div>
    </nav>

    <!-- 2. Hero Section -->
    <main id="main-content" class="relative pt-24 sm:pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden flex flex-col items-center md:justify-center md:min-h-[90vh]">
        <!-- Background Glows -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[800px] h-[500px] bg-primary-500/10 dark:bg-indigo-600/20 blur-[120px] rounded-full pointer-events-none"></div>
        <div class="absolute top-1/3 right-0 w-[400px] h-[400px] bg-purple-500/10 dark:bg-purple-600/20 blur-[100px] rounded-full pointer-events-none"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel mb-8 border-indigo-500/30 text-indigo-300 text-xs sm:text-sm font-medium shadow-[0_0_15px_rgba(99,102,241,0.2)] max-w-[95%] text-center">
                <span class="flex h-2 w-2 relative shrink-0">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                </span>
                <span class="truncate sm:whitespace-normal">Platform SaaS Manajemen Restoran Modern</span>
            </div>
            
            <h1 class="text-2xl sm:text-4xl md:text-5xl lg:text-7xl font-extrabold text-gray-900 dark:text-white tracking-tight mb-6 sm:mb-8 leading-tight max-w-5xl mx-auto px-2 break-words">
                Kelola Restoran <span class="text-gradient inline-block sm:inline">Lebih Cerdas</span>,<br class="hidden md:block"/> 
                Raih Profit <span class="text-gradient-gold inline-block sm:inline">Lebih Maksimal.</span>
            </h1>
            
            <p class="text-base sm:text-lg md:text-xl text-gray-400 max-w-3xl mx-auto mb-8 sm:mb-10 leading-relaxed font-light px-2">
                Tinggalkan cara manual yang lambat. Dineflo menyatukan Pemesanan QR, Kasir (POS), Kitchen Display (KDS), Laporan Keuangan, & Loyalitas Pelanggan dalam satu platform premium.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center w-full max-w-sm mx-auto sm:max-w-none">
                <a href="#harga" class="w-full sm:w-auto px-6 sm:px-8 py-4 rounded-full bg-primary-600 hover:bg-primary-500 text-white font-bold text-base sm:text-lg transition shadow-xl shadow-primary-500/20 transform hover:-translate-y-1">
                    🚀 Mulai Gratis Sekarang
                </a>
                <a href="#solusi" class="w-full sm:w-auto px-6 sm:px-8 py-4 rounded-full bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 border border-gray-200 dark:border-gray-700 text-gray-900 dark:text-white font-bold text-base sm:text-lg transition shadow-lg transform hover:-translate-y-1">
                    Lihat Cara Kerjanya
                </a>
            </div>

            <div class="mt-16 sm:mt-20 glass-panel p-2 rounded-2xl mx-auto w-full max-w-5xl shadow-2xl ring-1 ring-white/10" x-data="{ activeImg: 1 }" x-init="setInterval(() => { activeImg === 1 ? activeImg = 2 : activeImg = 1 }, 4000)">
                <div class="relative aspect-[16/9] w-full rounded-xl overflow-hidden bg-gray-900 border border-white/5 shadow-inner">
                    <!-- Placeholder UI Mockup (If images aren't available, we use styled divs) -->
                    <div class="absolute inset-0 flex items-center justify-center text-gray-600 font-mono text-sm bg-[#111827]">
                        <div class="absolute top-0 w-full h-12 border-b border-gray-800 flex items-center px-4 gap-2 bg-[#1F2937]">
                            <div class="w-3 h-3 rounded-full bg-red-500/80"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-500/80"></div>
                            <div class="w-3 h-3 rounded-full bg-green-500/80"></div>
                        </div>
                <div class="pt-12 w-full h-full flex transition-opacity duration-1000" x-show="activeImg === 1">
                    <div class="w-48 lg:w-64 border-r border-gray-800 bg-[#1A2235] p-6 hidden md:block">
                        <div class="w-full h-8 bg-gray-800 rounded mb-6"></div>
                        <div class="space-y-4"><div class="w-3/4 h-4 bg-indigo-500/20 rounded"></div><div class="w-1/2 h-4 bg-gray-800 rounded"></div><div class="w-2/3 h-4 bg-gray-800 rounded"></div></div>
                    </div>
                    <div class="flex-1 p-3 sm:p-8 grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-6">
                        <div class="col-span-2 sm:col-span-3 h-16 sm:h-32 bg-gradient-to-r from-indigo-900/40 to-purple-900/40 rounded-xl sm:rounded-2xl border border-indigo-500/20"></div>
                        <div class="col-span-2 sm:col-span-2 h-24 sm:h-64 bg-gray-800/50 rounded-xl sm:rounded-2xl"></div>
                        <div class="col-span-1 h-24 sm:h-64 bg-gray-800/50 rounded-xl sm:rounded-2xl hidden sm:block"></div>
                    </div>
                </div>
                <div class="absolute inset-0 pt-12 w-full h-full flex transition-opacity duration-1000" x-show="activeImg === 2" style="display:none;">
                    <div class="flex-1 p-3 sm:p-8 grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-4 bg-[#0F172A]">
                        <div class="col-span-2 sm:col-span-4 h-12 sm:h-16 bg-gray-800/30 rounded-lg sm:rounded-xl mb-2 sm:mb-4"></div>
                        <div class="h-20 sm:h-40 bg-gray-800/50 rounded-lg sm:rounded-xl"></div>
                        <div class="h-20 sm:h-40 bg-gray-800/50 rounded-lg sm:rounded-xl"></div>
                        <div class="h-20 sm:h-40 bg-gray-800/50 rounded-lg sm:rounded-xl hidden sm:block"></div>
                        <div class="h-20 sm:h-40 bg-gray-800/50 rounded-lg sm:rounded-xl hidden sm:block"></div>
                    </div>
                </div>
                <span class="absolute bottom-2 right-2 sm:bottom-4 sm:right-4 text-[8px] sm:text-xs font-semibold text-gray-500 tracking-widest uppercase">Premium Dashboard Preview</span>
                    </div>
                </div>
            </div>
            
            <div class="mt-12 flex md:justify-center justify-start items-center gap-6 sm:gap-12 opacity-60 grayscale hover:grayscale-0 transition duration-500 overflow-x-auto pb-4 no-scrollbar w-full px-4">
                <div class="text-center font-bold tracking-widest text-gray-400 dark:text-white/80 whitespace-nowrap text-xs sm:text-sm shrink-0">FILAMENT V3</div>
                <div class="text-center font-bold tracking-widest text-gray-400 dark:text-white/80 whitespace-nowrap text-xs sm:text-sm shrink-0">LIVEWIRE 3</div>
                <div class="text-center font-bold tracking-widest text-gray-400 dark:text-white/80 whitespace-nowrap text-xs sm:text-sm shrink-0">MIDTRANS</div>
                <div class="text-center font-bold tracking-widest text-gray-400 dark:text-white/80 whitespace-nowrap text-xs sm:text-sm shrink-0">LARAVEL REVERB</div>
            </div>
        </div>
    </main>

    <!-- 3. Problem vs Solution -->
    <div id="solusi" class="py-24 bg-gray-50 dark:bg-[#0a0e17] relative transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-sm font-bold text-primary-500 dark:text-indigo-400 tracking-widest uppercase mb-2">Mengapa Dineflo?</h2>
                <h3 class="text-3xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">Ubah Masalah Menjadi <span class="text-gradient">Efisiensi</span></h3>
                <p class="text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Masalah klasik restoran manual bikin pelanggan lari dan profit bocor. Ini cara Dineflo menyelesaikannya.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Point 1 -->
                <div class="glass-panel p-8 rounded-2xl hover:-translate-y-2 transition duration-300">
                    <div class="mb-6 flex justify-between items-start">
                        <div>
                            <span class="text-xs font-bold text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-400/10 px-3 py-1 rounded-full border border-red-200 dark:border-red-500/20">Cara Lama</span>
                            <h4 class="text-xl font-bold text-gray-800 dark:text-gray-300 mt-4 mb-2">Pelanggan Menunggu Lama</h4>
                            <p class="text-sm text-gray-500">Pelanggan harus melambaikan tangan, menunggu menu fisik, antre di kasir, membuang waktu 10-15 menit.</p>
                        </div>
                    </div>
                    <div class="w-full h-px bg-gradient-to-r from-transparent via-gray-200 dark:via-gray-700 to-transparent my-6"></div>
                    <div>
                        <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-400/10 px-3 py-1 rounded-full border border-emerald-200 dark:border-emerald-500/20">Solusi Dineflo</span>
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mt-4 mb-2 flex items-center gap-2">
                            <svg class="h-5 w-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> 
                            QR Order Mandiri
                        </h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Scan QR di meja, pesan, dan langsung bayar via HP pelanggan (QRIS). Pesanan otomatis sampai ke dapur. Detik bukan menit.</p>
                    </div>
                </div>

                <!-- Point 2 -->
                <div class="glass-panel p-8 rounded-2xl hover:-translate-y-2 transition duration-300 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-500/5 to-transparent"></div>
                    <div class="relative z-10 mb-6 flex justify-between items-start">
                        <div>
                            <span class="text-xs font-bold text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-400/10 px-3 py-1 rounded-full border border-red-200 dark:border-red-500/20">Cara Lama</span>
                            <h4 class="text-xl font-bold text-gray-800 dark:text-gray-300 mt-4 mb-2">Kertas Order Hilang & Sulit Terbaca</h4>
                            <p class="text-sm text-gray-500">Tulisan pelayan tak terbaca, kertas pesanan hilang di dapur, pesanan salah buat, profit terbuang sia-sia.</p>
                        </div>
                    </div>
                    <div class="w-full h-px bg-gradient-to-r from-transparent via-gray-200 dark:via-gray-700 to-transparent my-6"></div>
                    <div class="relative z-10">
                        <span class="text-xs font-bold text-primary-600 dark:text-indigo-400 bg-primary-50 dark:bg-indigo-400/10 px-3 py-1 rounded-full border border-primary-200 dark:border-indigo-500/20">Solusi Dineflo</span>
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mt-4 mb-2 flex items-center gap-2">
                            <svg class="h-5 w-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Kitchen Display System
                        </h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Papan digital di dapur. Koki melihat antrean pesanan real-time. Ada marker untuk pesanan menunggu lama & keterangan alergi pelanggan (Addons).</p>
                    </div>
                </div>

                <!-- Point 3 -->
                <div class="glass-panel p-8 rounded-2xl hover:-translate-y-2 transition duration-300">
                    <div class="mb-6 flex justify-between items-start">
                        <div>
                            <span class="text-xs font-bold text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-400/10 px-3 py-1 rounded-full border border-red-200 dark:border-red-500/20">Cara Lama</span>
                            <h4 class="text-xl font-bold text-gray-800 dark:text-gray-300 mt-4 mb-2">Kebocoran Keuangan</h4>
                            <p class="text-sm text-gray-500">Sulit melacak potongan fee QRIS, uang laci hilang, menghitung profit bersih tiap hari memakan waktu berjam-jam.</p>
                        </div>
                    </div>
                    <div class="w-full h-px bg-gradient-to-r from-transparent via-gray-200 dark:via-gray-700 to-transparent my-6"></div>
                    <div>
                        <span class="text-xs font-bold text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-400/10 px-3 py-1 rounded-full border border-amber-200 dark:border-amber-500/20">Solusi Dineflo</span>
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white mt-4 mb-2 flex items-center gap-2">
                            <svg class="h-5 w-5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Transparent Ledger & Dashboard
                        </h4>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Ledger otomatis menghitung Net & Fee Midtrans terpisah. Fitur "Cash Drawer Log" mencatat siapa yang buka laci kasir tunai. Rekonsiliasi otomatis.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Fitur Utama -->
    <div id="fitur" class="py-24 relative overflow-hidden transition-colors duration-300">
        <div class="absolute top-1/2 left-0 w-full h-[600px] bg-primary-500/5 dark:bg-blue-600/10 blur-[150px] -skew-y-12"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">Fitur Kelas <span class="bg-gradient-to-r from-primary-600 to-indigo-600 dark:from-blue-400 dark:to-indigo-500 text-transparent bg-clip-text">Enterprise.</span> Harga UKM.</h2>
                <p class="text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Kami mendemokratisasi teknologi restoran mahal agar bisa dijangkau oleh semua pebisnis kuliner.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Fitur 1 -->
                <div class="glass-panel p-6 rounded-2xl group cursor-pointer hover:bg-white dark:hover:bg-white/5 transition-all">
                    <div class="w-12 h-12 bg-blue-500/10 dark:bg-blue-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-200 mb-2">POS Internal Canggih</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Sistem kasir ringkas dengan Split Bill (by Amount & by Item), Multi-Payment, dan sinkronisasi real-time laci uang (ESC/POS).</p>
                </div>

                <!-- Fitur 2 -->
                <div class="glass-panel p-6 rounded-2xl group cursor-pointer hover:bg-white dark:hover:bg-white/5 transition-all">
                    <div class="w-12 h-12 bg-pink-500/10 dark:bg-pink-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-pink-600 dark:text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-200 mb-2">Self-Service Kiosk</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Ubah tablet jadi mesin kiosk berlayar penuh dengan animasi Glassmorphic. Pelanggan bisa memesan dan bayar sendiri layaknya restoran cepat saji global.</p>
                </div>

                <!-- Fitur 3 -->
                <div class="glass-panel p-6 rounded-2xl group cursor-pointer hover:bg-white dark:hover:bg-white/5 transition-all">
                    <div class="w-12 h-12 bg-purple-500/10 dark:bg-purple-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-200 mb-2">Smart Upselling</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Algoritma rekomendasi "Pasangan Terbaik" di Keranjang. Fitur bundling interaktif di dalam Popup untuk otomatis tingkatkan nilai pesanan konsumen.</p>
                </div>

                <!-- Fitur 4 -->
                <div class="glass-panel p-6 rounded-2xl group cursor-pointer hover:bg-white dark:hover:bg-white/5 transition-all">
                    <div class="w-12 h-12 bg-emerald-500/10 dark:bg-emerald-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-gray-200 mb-2">Loyalty & Poin</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Kumpulkan database pelanggan (WhatsApp Marketing), berikan poin belanja, dan dorong retensi tinggi secara otomatis berbasis Tier (Bronze/Silver/Gold).</p>
                </div>
            </div>
            
            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                 <div class="glass-panel p-6 rounded-2xl flex items-center gap-4">
                     <div class="w-10 h-10 rounded-full bg-indigo-500/20 flex items-center justify-center shrink-0">
                         <svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                     </div>
                     <div>
                        <h4 class="font-bold text-gray-900 dark:text-gray-200">Manajemen Stok Resep</h4>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Stok bahan baku otomatis berkurang saat menu dipesan.</p>
                     </div>
                 </div>
                 
                 <div class="glass-panel p-6 rounded-2xl flex items-center gap-4">
                     <div class="w-10 h-10 rounded-full bg-orange-500/20 flex items-center justify-center shrink-0">
                         <svg class="w-5 h-5 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                     </div>
                     <div>
                        <h4 class="font-bold text-gray-900 dark:text-gray-200">Happy Hour & Voucher</h4>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Atur harga promo otomatis & voucher kode mandiri.</p>
                     </div>
                 </div>
                 
                 <div class="glass-panel p-6 rounded-2xl flex items-center gap-4">
                     <div class="w-10 h-10 rounded-full bg-teal-500/20 flex items-center justify-center shrink-0">
                         <svg class="w-5 h-5 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                     </div>
                      <div>
                        <h4 class="font-bold text-gray-900 dark:text-gray-200">WhatsApp Marketing</h4>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Kirim otomatis resi & kampanye promo ke pelanggan.</p>
                      </div>
                 </div>

                 <div class="glass-panel p-6 rounded-2xl flex items-center gap-4 border-orange-500/20 shadow-[0_0_15px_rgba(249,115,22,0.1)]">
                     <div class="w-10 h-10 rounded-full bg-orange-500/20 flex items-center justify-center shrink-0">
                         <svg class="w-5 h-5 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                     </div>
                      <div>
                        <h4 class="font-bold text-gray-900 dark:text-gray-200">Queue & Display TV</h4>
                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">Layar antrean real-time & ambil nomor di Kiosk.</p>
                      </div>
                 </div>
            </div>

            <!-- CTA Lihat Semua Fitur -->
            <div class="mt-12 text-center">
                <a href="{{ route('features') }}" class="inline-flex items-center gap-2 px-8 py-4 rounded-full border border-primary-500/40 bg-primary-500/10 dark:bg-indigo-500/10 hover:bg-primary-500/20 dark:hover:bg-indigo-500/20 text-primary-600 dark:text-indigo-300 hover:text-primary-700 dark:hover:text-white font-semibold transition-all duration-300 shadow-sm hover:shadow-primary-500/20 group">
                    <span>Lihat Semua Fitur Lengkap</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>

    <!-- 5. Komparasi -->
    <div id="komparasi" class="py-24 bg-gray-50 dark:bg-[#0a0e17] relative border-t border-b border-gray-200 dark:border-white/5 transition-colors duration-300">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Mengapa Pindah ke Dineflo?</h2>
                <p class="text-gray-500 dark:text-gray-400">Bandingkan dengan aplikasi kasir konvensional atau sistem manual yang digunakan di pasaran saat ini.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm whitespace-nowrap">
                    <thead>
                        <tr>
                            <th class="p-4 font-semibold text-gray-600 dark:text-gray-400 bg-white dark:bg-[#0F172A] rounded-tl-xl border-b border-gray-200 dark:border-gray-800">Fitur & Kemampuan</th>
                            <th class="p-4 font-bold text-primary-600 dark:text-indigo-400 bg-primary-50 dark:bg-indigo-900/20 border-b border-primary-200 dark:border-indigo-500/20 text-center text-lg">Dineflo (Super App)</th>
                            <th class="p-4 font-semibold text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800 text-center">Aplikasi POS Biasa</th>
                            <th class="p-4 font-semibold text-gray-600 dark:text-gray-400 bg-gray-100 dark:bg-gray-900 rounded-tr-xl border-b border-gray-200 dark:border-gray-800 text-center">Mencatat Manual</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                        <tr>
                            <td class="p-4 bg-white dark:bg-[#0F172A] text-gray-700 dark:text-gray-300">Self-QR Ordering (Pelanggan Mandiri)</td>
                            <td class="p-4 bg-primary-50/30 dark:bg-indigo-900/10 text-center"><span class="text-emerald-600 dark:text-emerald-400 font-bold">Terintegrasi Bawaan</span></td>
                            <td class="p-4 bg-gray-50 dark:bg-gray-900 text-center text-gray-500">Bayar Plugin Mahal</td>
                            <td class="p-4 bg-gray-50 dark:bg-gray-900 text-center text-red-500 dark:text-red-400">Tidak Ada</td>
                        </tr>
                        <tr>
                            <td class="p-4 bg-white dark:bg-[#0F172A] text-gray-700 dark:text-gray-300">Kitchen Display System (KDS) Realtime</td>
                            <td class="p-4 bg-primary-50/30 dark:bg-indigo-900/10 text-center"><span class="text-emerald-600 dark:text-emerald-400 font-bold">Ya (WebSocket/Live)</span></td>
                            <td class="p-4 bg-gray-50 dark:bg-gray-900 text-center text-gray-500">Hanya Cetak Kertas/Thermal</td>
                            <td class="p-4 bg-gray-50 dark:bg-gray-900 text-center text-red-500 dark:text-red-400">Order Nyasar</td>
                        </tr>
                        <tr>
                            <td class="p-4 bg-white dark:bg-[#0F172A] text-gray-700 dark:text-gray-300">Sistem Loyalitas Poin Otomatis (WA Auth)</td>
                            <td class="p-4 bg-primary-50/30 dark:bg-indigo-900/10 text-center"><span class="text-emerald-600 dark:text-emerald-400 font-bold">Smart (Auto Tiering)</span></td>
                            <td class="p-4 bg-gray-50 dark:bg-gray-900 text-center text-gray-500">Pakai Kartu/Terpisah</td>
                            <td class="p-4 bg-gray-50 dark:bg-gray-900 text-center text-red-500 dark:text-red-400">Hanya Ingatan Kasir</td>
                        </tr>
                        <tr>
                            <td class="p-4 bg-white dark:bg-[#0F172A] text-gray-700 dark:text-gray-300">Smart Upselling (Bundle Recommendation)</td>
                            <td class="p-4 bg-primary-50/30 dark:bg-indigo-900/10 text-center"><span class="text-emerald-600 dark:text-emerald-400 font-bold">AI Based Relational</span></td>
                            <td class="p-4 bg-gray-50 dark:bg-gray-900 text-center text-red-500 dark:text-red-400">Tidak Ada</td>
                            <td class="p-4 bg-gray-50 dark:bg-gray-900 text-center text-red-500 dark:text-red-400">Lupa Tawarin</td>
                        </tr>
                        <tr>
                            <td class="p-4 bg-white dark:bg-[#0F172A] text-gray-700 dark:text-gray-300 rounded-bl-xl border-transparent">Penarikan Dana / Tarik Saldo Penjualan</td>
                            <td class="p-4 bg-primary-50/30 dark:bg-indigo-900/20 text-center border-transparent"><span class="text-emerald-600 dark:text-emerald-400 font-bold">Transparan (Gross/Net/Fee view)</span></td>
                            <td class="p-4 bg-gray-50 dark:bg-gray-900 text-center text-gray-500 border-transparent">Tergantung Provider Luar</td>
                            <td class="p-4 bg-gray-50 dark:bg-gray-900 rounded-br-xl text-center text-red-500 dark:text-red-400 border-transparent">Hitung Recahan Laci</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 6. Harga -->
    <div id="harga" class="py-24 relative overflow-hidden transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold text-gray-900 dark:text-white mb-4">Investasi Berkelas, Berintegritas.</h2>
                <p class="text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Pilih paket yang sesuai untuk mengembangkan restoran Anda. Tidak ada komisi per pesanan tersembunyi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($plans as $plan)
                    @php $isPopular = $plan->is_highlighted; @endphp
                    <div class="glass-panel p-8 rounded-2xl flex flex-col relative {{ $isPopular ? 'border-indigo-500/50 shadow-[0_0_30px_rgba(99,102,241,0.2)] transform lg:-translate-y-4' : '' }}">
                        @if($isPopular)
                            <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-gradient-to-r from-indigo-500 to-purple-500 text-white text-xs font-bold px-4 py-1 rounded-full shadow-lg">
                                PALING LARIS
                            </div>
                        @endif

                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">{{ $plan->name }}</h3>
                        @if($plan->description)
                            <p class="text-sm text-gray-600 dark:text-gray-400 italic border-l-2 border-primary-500/40 pl-3 mb-5 leading-snug">{{ $plan->description }}</p>
                        @else
                            <div class="mb-5"></div>
                        @endif
                        
                        <div class="mb-6">
                            @if($plan->price == 0)
                                <span class="text-4xl font-extrabold text-gray-900 dark:text-white">Gratis</span>
                            @else
                                <span class="text-2xl font-bold text-amber-600 dark:text-amber-400">Rp</span>
                                <span class="text-3xl font-extrabold text-amber-600 dark:text-amber-400">{{ number_format($plan->price, 0, ',', '.') }}</span>
                                <span class="text-gray-600 dark:text-gray-400 text-sm">/ {{ ($plan->billing_period ?? 'monthly') == 'monthly' ? 'bulan' : 'tahun' }}</span>
                            @endif
                        </div>

                        <div class="mb-8 flex-1 space-y-4">
                            @php 
                                $limits = is_string($plan->limits) ? json_decode($plan->limits, true) : $plan->limits;
                                $maxBranch = $limits['max_restaurants'] ?? 1;
                                $maxMenu = $limits['max_menus'] ?? 10;
                            @endphp
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-primary-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm text-gray-600 dark:text-gray-300">
                                    {{ ($maxBranch == 9999 || $maxBranch == -1) ? 'Cabang Tidak Terbatas' : $maxBranch . ' Cabang Resto' }}
                                </span>
                            </div>
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-primary-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="text-sm text-gray-600 dark:text-gray-300">
                                    {{ ($maxMenu == 9999 || $maxMenu == -1) ? 'Menu Tidak Terbatas' : $maxMenu . ' Menu Item' }}
                                </span>
                            </div>

                            @php $features = is_string($plan->features) ? json_decode($plan->features, true) : $plan->features; @endphp
                            @if(is_array($features))
                                @foreach(array_slice($features, 0, 10) as $feature)
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-primary-600 dark:text-indigo-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span class="text-sm text-gray-600 dark:text-gray-300">{{ $feature }}</span>
                                </div>
                                @endforeach
                            @endif
                        </div>

                        <a href="{{ route('filament.restaurant.auth.login') }}" class="w-full text-center py-3 px-4 rounded-xl font-bold transition {{ $isPopular ? 'bg-primary-600 hover:bg-primary-500 text-white shadow-lg' : 'bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-900 dark:text-white border border-gray-200 dark:border-gray-700 shadow-sm' }}">
                            Pilih Paket
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 7. Testimonial (dari Database) -->
    @if($testimonials->count() > 0)
    <div class="py-24 bg-gray-50 dark:bg-[#0a0e17] relative transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Dipercaya oleh Restoran Terbaik</h2>
                <p class="text-gray-500 dark:text-gray-400">Apa kata mereka yang sudah merasakan langsung perbedaannya dengan Dineflo.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($testimonials as $testi)
                <div class="glass-panel p-6 rounded-2xl flex flex-col justify-between">
                    <div>
                        <div class="flex gap-1 mb-4">
                            @for($i=1; $i<=5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $testi->rating ? 'text-amber-400' : 'text-gray-300 dark:text-gray-700' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            @endfor
                        </div>
                        <p class="text-gray-600 dark:text-gray-300 text-sm italic mb-6">"{{ $testi->comment ?: 'Pelayanan luar biasa dan sistem sangat cepat.' }}"</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gray-100 to-gray-200 dark:from-gray-700 dark:to-gray-800 flex items-center justify-center border border-gray-200 dark:border-gray-600">
                            <span class="text-gray-900 dark:text-white font-bold text-xs">{{ substr($testi->restaurant->name, 0, 1) }}</span>
                        </div>
                        <div>
                            <h5 class="text-gray-900 dark:text-white font-bold text-sm">{{ $testi->restaurant->name }}</h5>
                            <p class="text-xs text-gray-500">Order #{{ $testi->order->order_number ?? 'DNC-' }}</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- 8. FAQ -->
    <div class="py-24 relative max-w-3xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ open: null }">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">Pertanyaan Umum (FAQ)</h2>
        </div>

        <div class="space-y-4">
            <!-- FAQ 1 -->
            <div class="glass-panel rounded-xl overflow-hidden border border-gray-200 dark:border-white/5">
                <button @click="open === 1 ? open = null : open = 1" 
                        :aria-expanded="open === 1"
                        aria-controls="faq-content-1"
                        class="w-full px-6 py-4 flex justify-between items-center bg-white dark:bg-[#111827] hover:bg-gray-50 dark:hover:bg-gray-900 transition focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
                    <span class="font-bold text-gray-800 dark:text-gray-200 text-left">Bagaimana cara pelanggan memesan dan membayar?</span>
                    <svg class="w-5 h-5 text-gray-400 transform transition" :class="{'rotate-180': open === 1}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 1" id="faq-content-1" x-collapse x-cloak>
                    <div class="px-6 pb-4 pt-2 text-sm text-gray-600 dark:text-gray-400 bg-white dark:bg-[#111827]">
                        Cukup sediakan Standing QR atau Sticker QR Dineflo di setiap meja. Pelanggan scan menggunakan HP, pilih menu, tambahkan catatan (misal: pedas), lalu bayar langsung via QRIS, ShopeePay, OVO, Dana, atau Virtual Account. Setelah bayar sukses, pesanan otomatis terkirim ke KDS (Kitchen Display System). Sangat cepat dan modern!
                    </div>
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="glass-panel rounded-xl overflow-hidden border border-gray-200 dark:border-white/5">
                <button @click="open === 2 ? open = null : open = 2" 
                        :aria-expanded="open === 2"
                        aria-controls="faq-content-2"
                        class="w-full px-6 py-4 flex justify-between items-center bg-white dark:bg-[#111827] hover:bg-gray-50 dark:hover:bg-gray-900 transition focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
                    <span class="font-bold text-gray-800 dark:text-gray-200 text-left">Ke rekening mana uang hasil penjualan masuk?</span>
                    <svg class="w-5 h-5 text-gray-400 transform transition" :class="{'rotate-180': open === 2}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 2" id="faq-content-2" x-collapse x-cloak>
                    <div class="px-6 pb-4 pt-2 text-sm text-gray-600 dark:text-gray-400 bg-white dark:bg-[#111827]">
                        Jika menggunakan "Akun Dineflo Default", dana transaksi online (QRIS/E-Wallet) akan masuk ke ledger virtual restoran Anda. Anda bisa request "Tarik Dana / Withdraw" kapan saja dari dashboard langsung ke rekening Bank Anda. Jika Anda ingin uang masuk langsung ke rekening setiap detik tanpa ditarik manual, Anda bisa mensetting kredensial API Midtrans pribadi Anda di menu Settings!
                    </div>
                </div>
            </div>
            
            <!-- FAQ 3 -->
            <div class="glass-panel rounded-xl overflow-hidden border border-gray-200 dark:border-white/5">
                <button @click="open === 3 ? open = null : open = 3" 
                        :aria-expanded="open === 3"
                        aria-controls="faq-content-3"
                        class="w-full px-6 py-4 flex justify-between items-center bg-white dark:bg-[#111827] hover:bg-gray-50 dark:hover:bg-gray-900 transition focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
                    <span class="font-bold text-gray-800 dark:text-gray-200 text-left">Apakah butuh instalasi mahal seperti sistem restoran jadul?</span>
                    <svg class="w-5 h-5 text-gray-400 transform transition" :class="{'rotate-180': open === 3}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 3" id="faq-content-3" x-collapse x-cloak>
                    <div class="px-6 pb-4 pt-2 text-sm text-gray-600 dark:text-gray-400 bg-white dark:bg-[#111827]">
                        Tidak! Dineflo 100% Cloud-based (SaaS). Anda daftar, atur menu, cetak QR code meja sendiri, dan langsung bisa terima pesanan di hari yang sama. Tanpa biaya instalasi teknisi yang mahal.
                    </div>
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="glass-panel rounded-xl overflow-hidden border border-gray-200 dark:border-white/5">
                <button @click="open === 4 ? open = null : open = 4" 
                        :aria-expanded="open === 4"
                        aria-controls="faq-content-4"
                        class="w-full px-6 py-4 flex justify-between items-center bg-white dark:bg-[#111827] hover:bg-gray-50 dark:hover:bg-gray-900 transition focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500">
                    <span class="font-bold text-gray-800 dark:text-gray-200 text-left">Apa keunggulan Dineflo dibandingkan solusi manajemen restoran lainnya?</span>
                    <svg class="w-5 h-5 text-gray-400 transform transition" :class="{'rotate-180': open === 4}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === 4" id="faq-content-4" x-collapse x-cloak>
                    <div class="px-6 pb-5 pt-3 text-sm text-gray-600 dark:text-gray-400 bg-white dark:bg-[#111827] space-y-3">
                        <p>Dineflo hadir dengan <span class="text-gray-900 dark:text-white font-medium">Investasi Berkelas, Berintegritas</span>. Berbeda dengan platform yang menerapkan biaya potongan besar, Dineflo memberikan kebebasan penuh bagi Anda untuk memilih paket yang sesuai guna mengembangkan restoran. Tanpa komisi per pesanan, tanpa biaya tersembunyi. Fokus kami adalah mendukung pertumbuhan bisnis Anda secara transparan. Beberapa keunggulan Utama dibandingkan solusi manajemen restoran lainnya:</p>
                        <ul class="space-y-2.5 mt-2">
                            <li class="flex items-start gap-2.5">
                                <span class="text-primary-600 dark:text-indigo-400 mt-0.5 shrink-0">✦</span>
                                <span><span class="text-gray-900 dark:text-gray-200 font-medium">Tanpa komisi per transaksi.</span> Banyak platform POS mengenakan fee per order atau persentase dari penjualan. Dineflo hanya biaya langganan flat — semakin ramai restoran Anda, semakin hemat.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-primary-600 dark:text-indigo-400 mt-0.5 shrink-0">✦</span>
                                <span><span class="text-gray-900 dark:text-gray-200 font-medium">QR Order + KDS + Kiosk dalam satu platform.</span> Kebanyakan kompetitor memisahkan modul-modul ini ke paket berbeda atau aplikasi terpisah. Di Dineflo, semuanya terintegrasi native.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-primary-600 dark:text-indigo-400 mt-0.5 shrink-0">✦</span>
                                <span><span class="text-gray-900 dark:text-gray-200 font-medium">Loyalitas & Upselling built-in.</span> Fitur "Pasangan Terbaik" dan Dynamic Pricing (Happy Hour otomatis) jarang ditemukan di aplikasi kasir lokal lain pada harga yang sama.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-primary-600 dark:text-indigo-400 mt-0.5 shrink-0">✦</span>
                                <span><span class="text-gray-900 dark:text-gray-200 font-medium">Bawa akun payment gateway sendiri.</span> Banyak platform agregator mengunci Anda ke ekosistem mereka. Dineflo membebaskan Anda — gunakan QRIS Midtrans milik restoran sendiri, tanpa ketergantungan pihak ketiga.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="text-primary-600 dark:text-indigo-400 mt-0.5 shrink-0">✦</span>
                                <span><span class="text-gray-900 dark:text-gray-200 font-medium">Dashboard HQ untuk franchise.</span> Memantau performa semua cabang dari satu layar — fitur yang biasanya hanya ada di solusi enterprise berharga puluhan juta rupiah per tahun.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 9. CTA Footer -->
    <div class="py-24 relative overflow-hidden bg-primary-50 dark:bg-indigo-900/20 border-t border-primary-100 dark:border-indigo-500/20 transition-colors duration-300">
        <div class="absolute inset-0 bg-gradient-to-r from-primary-600/5 to-purple-600/5 dark:from-indigo-600/10 dark:to-purple-600/10 mix-blend-overlay"></div>
        <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 dark:text-white mb-6">Siap Mengubah Wajah Restoran Anda?</h2>
            <p class="text-lg text-primary-700 dark:text-indigo-200 mb-10 max-w-2xl mx-auto opacity-80">Bergabunglah dengan ratusan pengusaha kuliner cerdas yang telah bertransisi ke era digital bersama {{ $settings->site_name }}.</p>
            <a href="{{ route('filament.restaurant.auth.register') }}" class="inline-block px-10 py-5 rounded-full bg-primary-600 hover:bg-primary-500 text-white font-bold text-xl transition shadow-xl shadow-primary-500/20 transform hover:-translate-y-1">
                Daftar Sekarang (Mulai Gratis)
            </a>
        </div>
    </div>

    <!-- 10. Landing Footer -->
    <div class="bg-white dark:bg-[#070A12] border-t border-gray-200 dark:border-white/5 py-12 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-6">
                <!-- Brand -->
                <div class="flex items-center gap-3">
                    @if($settings->site_logo)
                        <img src="{{ Storage::url($settings->site_logo) }}" alt="{{ $settings->site_name }}" class="h-8 w-auto object-contain">
                    @else
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-indigo-600 dark:from-indigo-500 dark:to-purple-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                    @endif
                    <div>
                        <span class="font-bold text-gray-900 dark:text-white">{{ $settings->site_name }}</span>
                        @if($settings->site_description)
                            <p class="text-xs text-gray-500 dark:text-gray-500 max-w-xs">{{ $settings->site_description }}</p>
                        @endif
                    </div>
                </div>

                <!-- Links -->
                <nav class="flex flex-wrap gap-x-8 gap-y-2 text-sm text-gray-500 dark:text-gray-500">
                    <a href="#fitur" class="hover:text-primary-600 dark:hover:text-gray-300 transition">Fitur</a>
                    <a href="#solusi" class="hover:text-primary-600 dark:hover:text-gray-300 transition">Solusi</a>
                    <a href="#harga" class="hover:text-primary-600 dark:hover:text-gray-300 transition">Harga</a>
                    <a href="{{ route('filament.restaurant.auth.login') }}" class="hover:text-primary-600 dark:hover:text-gray-300 transition">Login Restoran</a>
                    @if($settings->support_email)
                        <a href="mailto:{{ $settings->support_email }}" class="hover:text-primary-600 dark:hover:text-gray-300 transition">{{ $settings->support_email }}</a>
                    @endif
                </nav>
            </div>
        </div>
    </div>
