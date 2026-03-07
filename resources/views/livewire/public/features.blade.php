<div class="bg-gray-50 dark:bg-[#0B0F19] text-gray-400 dark:text-gray-300 min-h-screen font-sans overflow-x-hidden transition-colors duration-300" x-data="featuresPage">
    <script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('featuresPage', () => ({
            activeTab: 'all',
            search: '',
            mobileMenu: false,
            get searchActive() {
                return this.search.trim() !== '';
            },
            // sectionText = gabungan semua teks card dalam section (dihitung di Blade)
            sectionVisible(tab, sectionText) {
                if (this.search.trim() !== '') {
                    // Tampilkan section HANYA jika minimal 1 card-nya cocok
                    return sectionText.toLowerCase().includes(this.search.toLowerCase().trim());
                }
                return this.activeTab === 'all' || this.activeTab === tab;
            },
            cardVisible(cardText, sectionTitleText) {
                if (this.search.trim() === '') return true;
                const q = this.search.toLowerCase().trim();
                // Jika judul/tab section cocok → tampilkan SEMUA card di section ini
                if (sectionTitleText.toLowerCase().includes(q)) return true;
                // Jika tidak → hanya tampilkan card yang teks-nya sendiri cocok
                return cardText.toLowerCase().includes(q);
            }
        }));
    });
    </script>

    {{-- Skip to Content --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-[100] focus:px-6 focus:py-3 focus:bg-indigo-600 focus:text-white focus:rounded-full focus:font-bold focus:shadow-2xl">
        Skip to Content
    </a>
<style>
    .gp{background:rgba(255,255,255,.7);backdrop-filter:blur(12px);border:1px solid rgba(0,0,0,.08)}
    .dark .gp{background:rgba(17,24,39,.7);backdrop-filter:blur(12px);border:1px solid rgba(255,255,255,.08)}
    .bp{background:linear-gradient(135deg,#f59e0b22,#b4530922);border:1px solid #f59e0b44;color:#b45309}
    .dark .bp{background:linear-gradient(135deg,#f59e0b22,#b4530922);border:1px solid #f59e0b44;color:#fbbf24}
    .bs{background:rgba(99,102,241,.08);border:1px solid rgba(99,102,241,.2);color:#4f46e5}
    .dark .bs{background:rgba(99,102,241,.12);border:1px solid rgba(99,102,241,.3);color:#a5b4fc}
    .fc{transition:all .3s ease}.fc:hover{transform:translateY(-4px);border-color:rgba(0,0,0,.15)!important}
    .dark .fc:hover{border-color:rgba(255,255,255,.15)!important}
    .search-input::placeholder{color:#9ca3af}
    .dark .search-input::placeholder{color:#4b5563}
    .search-input:focus{outline:none;border-color:#6366f1;box-shadow:0 0 20px rgba(99,102,241,.1)}
    .dark .search-input:focus{box-shadow:0 0 20px rgba(99,102,241,.2)}
    .tab-scroll::-webkit-scrollbar{display:none}
</style>

{{-- Navbar --}}
<nav class="fixed top-0 w-full z-50 gp border-b border-gray-200 dark:border-white/5 transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16 md:h-20">
        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            @if($settings->site_logo)
                <img src="{{ Storage::url($settings->site_logo) }}" alt="{{ $settings->site_name }}" class="h-8 md:h-10 w-auto object-contain">
            @else
                <div class="w-8 h-8 md:w-10 md:h-10 rounded-lg md:rounded-xl bg-gradient-to-br from-primary-500 to-indigo-600 dark:from-indigo-500 dark:to-purple-600 flex items-center justify-center">
                    <svg class="w-4 h-4 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
            @endif
            <span class="font-bold text-lg md:text-xl text-gray-900 dark:text-white transition-colors">{{ $settings->site_name }}</span>
        </a>
        
        {{-- Desktop Navigation --}}
        <div class="hidden md:flex items-center gap-6">
            <a href="{{ route('home') }}" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-primary-600 dark:hover:text-white transition group flex items-center gap-1">
                <svg class="w-4 h-4 text-gray-400 group-hover:text-indigo-400 dark:group-hover:text-indigo-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Beranda
            </a>
            <a href="{{ route('home') }}#harga" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-white transition">Harga</a>
            <a href="{{ route('filament.restaurant.auth.login') }}" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-primary-600 dark:hover:text-white transition">Login Restoran</a>
            
            <div class="w-px h-5 bg-gray-200 dark:bg-gray-700 mx-2"></div>

            {{-- Theme Toggle Desktop --}}
            <button @click="theme = theme === 'light' ? 'dark' : 'light'; updateTheme()" 
                    :aria-label="theme === 'light' ? 'Ganti ke mode gelap' : 'Ganti ke mode terang'"
                    class="p-2.5 rounded-xl text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/10 transition-all flex items-center justify-center focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                <svg x-show="theme === 'light'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
                <svg x-show="theme === 'dark' || theme === 'system'" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                </svg>
            </button>

            <a href="{{ route('filament.restaurant.auth.register') }}" class="px-5 py-2.5 rounded-full bg-primary-600 hover:bg-primary-500 dark:bg-indigo-600 dark:hover:bg-indigo-500 text-white text-sm font-semibold transition shadow-sm">Mulai Gratis</a>
        </div>

        {{-- Mobile Controls --}}
        <div class="flex items-center gap-2 md:hidden">
            {{-- Theme Toggle Mobile --}}
            <button @click="theme = theme === 'light' ? 'dark' : 'light'; updateTheme()" 
                    class="p-2 rounded-xl bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-500 dark:text-gray-400">
                <svg x-show="theme === 'light'" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
                <svg x-show="theme === 'dark' || theme === 'system'" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                </svg>
            </button>
            {{-- Mobile Menu Toggle --}}
            <button @click="mobileMenu = !mobileMenu" class="p-2 rounded-xl bg-gray-100 dark:bg-white/5 text-gray-600 dark:text-gray-300 transition-colors">
                <svg x-show="!mobileMenu" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                <svg x-show="mobileMenu" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu Panel --}}
    <div x-show="mobileMenu" x-cloak x-collapse class="md:hidden border-t border-gray-200 dark:border-white/10 bg-white/95 dark:bg-[#0B0F19]/95 backdrop-blur-md">
        <div class="px-4 py-6 space-y-4">
            <a href="{{ route('home') }}" class="block text-sm font-medium text-gray-600 dark:text-gray-300">Beranda</a>
            <a href="{{ route('home') }}#harga" class="block text-sm font-medium text-gray-600 dark:text-gray-300">Harga</a>
            <a href="{{ route('filament.restaurant.auth.login') }}" class="block text-sm font-medium text-gray-600 dark:text-gray-300">Login Restoran</a>
            <div class="h-px bg-gray-100 dark:bg-gray-800"></div>
            <a href="{{ route('filament.restaurant.auth.register') }}" class="block w-full py-4 text-center rounded-xl bg-primary-600 text-white font-bold text-sm shadow-lg shadow-primary-500/20">Mulai Gratis</a>
        </div>
    </div>
</nav>

{{-- Hero --}}
<main id="main-content" class="relative pt-32 pb-10 text-center overflow-hidden">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[700px] h-[300px] bg-primary-500/10 dark:bg-indigo-600/15 blur-[120px] rounded-full pointer-events-none"></div>
    <div class="relative max-w-4xl mx-auto px-4 z-10">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm text-gray-500 hover:text-primary-600 dark:hover:text-gray-300 transition mb-6">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg> Kembali ke Beranda
        </a>
        <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 dark:text-white mb-4 tracking-tight">
            Semua Fitur <span class="bg-gradient-to-r from-primary-600 to-indigo-600 dark:from-indigo-400 dark:to-purple-400 bg-clip-text text-transparent">{{ $settings->site_name }}</span>
        </h1>
        <p class="text-lg text-gray-500 dark:text-gray-400 max-w-2xl mx-auto mb-8">Platform all-in-one manajemen restoran modern. Dari kasir hingga dapur, loyalitas pelanggan hingga laporan keuangan.</p>

        {{-- Search Bar --}}
        <div class="relative max-w-xl mx-auto">
            <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <input
                type="text"
                x-model="search"
                aria-label="Cari fitur"
                placeholder="Cari fitur... (contoh: KDS, split bill, QRIS, loyalty)"
                class="search-input w-full pl-12 pr-12 py-4 rounded-2xl bg-white dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-900 dark:text-white text-sm transition shadow-sm"
            >
            <button
                x-show="searchActive"
                @click="search = ''"
                aria-label="Hapus pencarian"
                class="absolute inset-y-0 right-4 flex items-center text-gray-400 dark:text-gray-500 hover:text-primary-600 dark:hover:text-white transition focus:outline-none"
                x-transition
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Search hint --}}
        <div class="mt-4 flex justify-center gap-3 flex-wrap text-xs text-gray-600">
            <span class="bp px-3 py-1 rounded-full font-semibold">⭐ Premium</span>
            <span class="bs px-3 py-1 rounded-full font-semibold">🔹 Standar</span>
            <span class="px-3 py-1 rounded-full bg-white/5 border border-white/10">56 Fitur Tersedia</span>
        </div>
    </main>


{{-- Tab Filter (hidden when searching) --}}
<div class="sticky top-16 z-40 bg-white/95 dark:bg-[#0B0F19]/95 backdrop-blur border-b border-gray-200 dark:border-white/5 transition-colors duration-300" x-show="!searchActive" x-transition>
    <div class="max-w-7xl mx-auto px-4 flex gap-1 overflow-x-auto py-2 tab-scroll" role="tablist" aria-label="Kategori Fitur">
        @foreach([
            ['all','Semua Fitur'],['order','🛒 Pemesanan'],['kitchen','🍳 Dapur & KDS'],['pos','💳 POS & Kasir'],
            ['kiosk','🖥️ Kiosk'],['loyalty','🎁 Loyalitas'],['finance','💰 Keuangan'],['analytics','📊 Analitik'],
            ['notif','🔔 Notifikasi'],['pwa','📱 PWA'],['support','🎫 Bantuan'],['admin','⚙️ Admin']
        ] as [$tab,$label])
        <button @click="activeTab='{{ $tab }}'" 
            role="tab"
            :aria-selected="activeTab === '{{ $tab }}'"
            :tabindex="activeTab === '{{ $tab }}' ? 0 : -1"
            :class="activeTab==='{{ $tab }}' ? 'bg-primary-600 dark:bg-indigo-600 text-white shadow-md' : 'text-gray-500 dark:text-gray-400 hover:text-primary-600 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5'"
            class="px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ $label }}</button>
        @endforeach
    </div>
</div>

{{-- Search status bar --}}
<div x-show="searchActive" x-transition class="sticky top-16 z-40 bg-primary-50 dark:bg-indigo-600/10 border-b border-primary-100 dark:border-indigo-500/20 py-2.5 px-4 text-center transition-colors duration-300">
    <p class="text-sm text-primary-700 dark:text-indigo-300" aria-live="polite">
        Menampilkan hasil untuk: <span class="font-bold text-primary-900 dark:text-white" x-text="'&quot;' + search + '&quot;'"></span>
        <button @click="search = ''" class="ml-3 text-xs text-primary-600 dark:text-indigo-400 hover:text-primary-800 dark:hover:text-white underline focus:outline-none focus:ring-1 focus:ring-indigo-500">✕ Hapus pencarian</button>
    </p>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-16">

@php
$sections = [
    ['tab' => 'order', 'icon' => '🛒', 'title' => 'Sistem Pemesanan QR', 'badge' => 'Premium', 'cards' => [
        ['QR Order Mandiri','Pelanggan scan QR di meja, pilih menu, bayar via HP tanpa antri kasir.','text-amber-400','bg-amber-500/15',['QR unik per meja','Pembayaran QRIS/E-Wallet','Notifikasi real-time ke dapur','Status pesanan live'],'Premium'],
        ['Smart Upsell & Bundle','Rekomendasi "Pasangan Terbaik" + Quick-Add Bundle di keranjang pelanggan.','text-purple-400','bg-purple-500/15',['Pasangan terbaik reciprocal','Quick-configure overlay','Bundle cart button dinamis','Bundle summary pre-checkout'],'Premium'],
        ['Catatan Per-Item','Pelanggan tambah catatan khusus tiap menu (misal: tidak pedas, tanpa bawang).','text-teal-400','bg-teal-500/15',['Muncul di KDS & struk thermal','Tampil di WhatsApp invoice','Dukungan di QR & Kiosk','Tersedia di POS kasir'],'Standar'],
        ['Stock Guard Real-time','Validasi stok sebelum & saat checkout. Mencegah order melebihi stok tersedia.','text-red-400','bg-red-500/15',['Hard-lock lockForUpdate()','Error inline + auto-dismiss','Out-of-stock visual di POS','Race condition prevention'],'Standar'],
        ['Live Order Tracking','Pelanggan pantau status pesanan real-time via link WhatsApp tanpa login.','text-blue-400','bg-blue-500/15',['Hash URL unik per order','Animated status badges','Update otomatis Reverb','Tanpa akun pelanggan'],'Standar'],
        ['Public Digital Receipt','Nota digital akses tanpa login via link WhatsApp setelah transaksi selesai.','text-green-400','bg-green-500/15',['Link unik per order','Detail item + payment','Accessible tanpa akun','Branding restoran'],'Standar'],
    ]],
    ['tab' => 'kitchen', 'icon' => '🍳', 'title' => 'Kitchen Display System (KDS)', 'badge' => 'Premium', 'cards' => [
        ['KDS Real-time WebSocket','Papan digital dapur live via Laravel Reverb tanpa refresh halaman.','text-blue-400','bg-blue-500/15',['Live update WebSocket','Kolom Incoming → Cooking → Ready','Grouping status confirmed & pending','Auto-refresh fallback'],'Premium'],
        ['Item Readiness Gating','Koki centang tiap item sebelum "Mark Ready". Mencegah pesanan setengah jadi kirim.','text-cyan-400','bg-cyan-500/15',['Checkbox per item di Cooking','Tombol terkunci sampai semua centang','Visual progress per order','Konfirmasi siap per-menu'],'Premium'],
        ['Tampilan Addon & Catatan','Semua tambahan, modifikasi, dan catatan pelanggan tampil di semua kolom KDS.','text-indigo-400','bg-indigo-500/15',['Addon display semua kolom','Catatan khusus per item','Info alergi pelanggan','Timer order terlama'],'Standar'],
        ['Waiter Call System','Pelanggan tekan tombol panggil pelayan. Staff terima notifikasi real-time.','text-orange-400','bg-orange-500/15',['Tombol panggil di menu pelanggan','Broadcast event real-time','Staff notification panel','Status pending/responded'],'Standar'],
    ]],
    ['tab' => 'pos', 'icon' => '💳', 'title' => 'POS Internal & Kasir', 'badge' => 'Standar', 'cards' => [
        ['POS Fullscreen Canggih','Tampilan kasir compact grid dengan sidebar cart, multi-payment dan manajemen pesanan.','text-green-400','bg-green-500/15',['Multi-payment: Cash, QRIS, Midtrans','Quick Order & Takeaway mode','Out-of-stock visual guard','Catatan per item'],'Standar'],
        ['Split Bill (By Amount & Item)','Bayar tagihan patungan — bagi nominal atau per item yang dipilih customer.','text-emerald-400','bg-emerald-500/15',['Split by Amount','Split by Item (Empire exclusive)','Multi-payment per order','Auto-save saat pindah mode'],'Premium'],
        ['Refund & Stock Reversal','Batal transaksi dengan pemulihan stok & poin member otomatis ke database.','text-red-400','bg-red-500/15',['Refund per-item atau total','Otomatis restore stok bahan','Point reversal member','Audit trail di Ledger harian'],'Standar'],
        ['Cash Drawer Integration','Laci kasir buka otomatis saat transaksi via printer thermal ESC/POS.','text-yellow-400','bg-yellow-500/15',['ESC/POS thermal print','Cash Drawer Log (siapa buka laci)','Bluetooth & USB printer','Struk 58mm & 80mm'],'Standar'],
        ['Auto-Close Cashier','Sistem tutup sesi kasir otomatis 1 jam setelah jam operasional berakhir.','text-orange-400','bg-orange-500/15',['Auto rekonsiliasi Closing=Expected','Banner peringatan jam operasional','Closing report otomatis','Riwayat sesi kasir'],'Standar'],
        ['Quick Launch Hub','Halaman /quick-launch — 5 launcher card: KDS, Service, POS, Kiosk, Mini Website.','text-indigo-400','bg-indigo-500/15',['Buka di tab baru','Dinamis per role & feature','Card permission-based','Akses cepat semua tool'],'Standar'],
        ['Multi-Payment & Tax Settings','Atur metode, pajak PB1, service charge, dan platform fee per restoran.','text-blue-400','bg-blue-500/15',['Toggle metode pembayaran','Sub-opsi bayar dulu vs langsung KDS','Pajak PB1 & service charge dinamis','JSON additional fees'],'Standar'],
        ['POS Anti-Lag (Offline Mode)','Transaksi tetap lancar meskipun koneksi internet terputus secara tiba-tiba.','text-emerald-400','bg-emerald-500/15',['Penyimpanan lokal IndexedDB','Sinkronisasi otomatis saat online','Validasi stok offline','Nota offline generator'],'Standar'],
        ['Queue Management System','Layar TV panggil antrean, pendaftaran di Kiosk, pendaftaran online, dan integrasi meja.','text-orange-400','bg-orange-500/15',['Panggil antrean (Text-to-Speech)','Display TV panggil real-time','Ambil antrean di Kiosk','Booking Online via Web Profile'],'Premium'],
    ]],
    ['tab' => 'kiosk', 'icon' => '🖥️', 'title' => 'Self-Service Kiosk', 'badge' => 'Premium', 'cards' => [
        ['UI Glassmorphic Full-screen','Desain premium berlapis animasi halus — setara kiosk restoran global.','text-pink-400','bg-pink-500/15',['Layar penuh landscape','Flow: Welcome → Order Type → Table → Menu → Cart → Checkout → Success','Animated progress bar countdown','Mode idle dengan branding animasi'],'Premium'],
        ['Kiosk Smart Upselling','Sistem upsell & bundle berjalan penuh di mode Kiosk dengan UI layar sentuh.','text-purple-400','bg-purple-500/15',['Rekomendasi pasangan terbaik','Quick-configure overlay','Bundle summary pre-checkout','Tracking item yang sudah di keranjang'],'Premium'],
        ['Pembayaran QRIS di Layar','Tampilkan QR Code Midtrans langsung di layar kiosk. Pelanggan scan mandiri.','text-fuchsia-400','bg-fuchsia-500/15',['QRIS dinamis per transaksi','Auto-refresh cek status bayar','Midtrans akun restoran sendiri','Fallback ke akun Dineflo'],'Premium'],
        ['Table Capacity Display','Tampilkan kapasitas & area meja saat pemilihan meja di kiosk.','text-rose-400','bg-rose-500/15',['Ikon kapasitas orang per meja','Label area Indoor/Outdoor','Status meja tersedia/terisi','Floating Action Island checkout'],'Premium'],
    ]],
    ['tab' => 'loyalty', 'icon' => '🎁', 'title' => 'Loyalitas & Marketing', 'badge' => 'Premium', 'cards' => [
        ['Member Self-Portal','Portal khusus pelanggan untuk cek poin, tier, dan gift card tanpa perlu aplikasi.','text-blue-400','bg-blue-500/15',['Login aman via WA OTP','Live tier progress bar','Riwayat transaksi digital','Klaim Gift Card otomatis'],'Premium'],
        ['Sistem Poin & Membership','Poin otomatis saat bayar. Tier Bronze/Silver/Gold dengan auto-tiering.','text-amber-400','bg-amber-500/15',['Rp 1.000 = 1 Poin (configurable)','Auto-tiering Bronze/Silver/Gold','Rollback poin jika order dibatalkan','Login pelanggan via WhatsApp OTP'],'Premium'],
        ['Redeem Poin di Transaksi','Pelanggan tukar poin langsung saat checkout di POS, QR Order, atau Kiosk.','text-yellow-400','bg-yellow-500/15',['Redeem di semua channel','Partial redemption support','History redeem pelanggan','Saldo poin real-time'],'Premium'],
        ['Dynamic Pricing & Happy Hour','Harga promo otomatis berdasarkan hari, jam, atau limit penggunaan tertentu.','text-orange-400','bg-orange-500/15',['Promo per hari & jam','Event discount triggers','Voucher kode unik mandiri','Diskon persentase atau nominal flat'],'Premium'],
        ['Voucher & Diskon Kode','Sistem voucher fleksibel dengan quota, schedule, dan permission staf yang ketat.','text-red-400','bg-red-500/15',['Voucher vs automatic mode','Quota & limit per pelanggan','Staff permission guard','Real-time badge Active/Expired/Scheduled'],'Standar'],
        ['Win-back Automation','Otomatis kirim promo ke pelanggan yang tidak berkunjung dalam 30 hari terakhir.','text-violet-400','bg-violet-500/15',['Trigger 30 hari inaktif','Email & WA otomatis','Voucher unik win-back','Tracking efektivitas kampanye'],'Premium'],
        ['Email Automation & Broadcast','Kirim ucapan ulang tahun otomatis atau pengumuman promo massal dengan tracking performa.','text-indigo-400','bg-indigo-500/15',['Otomasi: Birthday & Welcome','Manual Broadcast: Promo Massal','Target Segmentasi per Tier','Tracking OPEN & Progress Bar'],'Premium'],
        ['WhatsApp Marketing & Alerts','Broadcast promosi dan kirim link ulasan otomatis ke pelanggan via WhatsApp.','text-green-400','bg-green-500/15',['Fonnte API integration','Link ulasan otomatis','Segmentasi broadcast','Notifikasi order real-time'],'Premium'],
        ['Gift Card Digital','Buat dan kirim Gift Card ke pelanggan via WhatsApp dan Email secara otomatis.','text-rose-400','bg-rose-500/15',['Kode unik GC-XXXXX-XXXXX','Kirim notif via WA & Email (smart)','Saldo parsial & riwayat penggunaan','Bisa dipakai di POS, QR Order, Kiosk'],'Premium'],
        ['Feedback & Rating Otomatis','Kirim link rating ke WhatsApp pelanggan otomatis setelah pesanan selesai.','text-teal-400','bg-teal-500/15',['Hash URL unik per order','Form Glassmorphic public','Real-time bad review notifikasi','Public testimonials widget'],'Standar'],
    ]],
    ['tab' => 'finance', 'icon' => '💰', 'title' => 'Keuangan & Ledger', 'badge' => 'Standar', 'cards' => [
        ['Bulk Stock Converter','Kalkulator otomatis untuk hitung harga porsi dari pembelian karung/grosir.','text-cyan-400','bg-cyan-500/15',['Input Harga per Karung/Dus','Konversi otomatis ke Gram/ml','Harga modal base-unit live','Estimasi HPP per porsi'],'Standar'],
        ['Transparent Ledger','Setiap pembayaran masuk otomatis dihitung Gross, Fee Midtrans, dan Net.','text-emerald-400','bg-emerald-500/15',['QRIS fee 0.7%, VA Rp4.000, CC 2%','Fee dinamis dari Admin Settings','Tabel mutasi per order','Kredit/debit color-coded'],'Standar'],
        ['Sistem Withdraw Dana','Restoran ajukan penarikan saldo ke rekening bank kapan saja dengan transparan.','text-green-400','bg-green-500/15',['Form withdraw + riwayat lengkap','Smart balance guard anti over-withdraw','Approval + konfirmasi transfer + bukti foto','Notifikasi status withdraw real-time'],'Standar'],
        ['Expense Management (P&L)','Catat pengeluaran operasional untuk laporan laba rugi yang akurat.','text-lime-400','bg-lime-500/15',['Kategori: Sewa, Gaji, Listrik','Pembelian bahan baku','Dashboard P&L bulanan','Net Profit calculation'],'Standar'],
        ['Pajak & Biaya Tambahan','Toggle PB1, service charge, platform fee dengan kalkulasi live di checkout.','text-yellow-400','bg-yellow-500/15',['Tax enabled & persentase dinamis','Repeater biaya tambahan Fixed atau persen','Kalkulasi live di POS, QR, Kiosk','Disimpan sebagai JSON di database'],'Standar'],
        ['Admin Fee Withdraw','Platform fee Dineflo atas setiap penarikan dana (configurable, default 0 gratis).','text-amber-400','bg-amber-500/15',['Persentase dari Global Settings','Preview breakdown kalkulasi live','Kolom Admin Fee & Net Transfer','Default 0% gratis untuk restoran'],'Standar'],
        ['Invoice & Struk Thermal','Generate PDF invoice subscription & struk thermal untuk kasir secara otomatis.','text-orange-400','bg-orange-500/15',['Struk thermal 58mm & 80mm','PDF invoice subscription','Email invoice otomatis','Public receipt link pelanggan'],'Standar'],
    ]],
    ['tab' => 'analytics', 'icon' => '📊', 'title' => 'Analitik & Laporan', 'badge' => 'Premium', 'cards' => [
        ['Dashboard HQ (Franchise)','Monitor semua cabang dari satu dashboard konsolidasi multi-outlet.','text-purple-400','bg-purple-500/15',['Revenue & Orders multi-outlet','Direct branch switching','Locked state jika belum subscribe','Performance comparison per cabang'],'Premium'],
        ['Menu Engineering (BI)','Kategorisasi menu: Stars, Plowhorses, Puzzles, Dogs untuk keputusan strategis bisnis.','text-violet-400','bg-violet-500/15',['Auto-kalkulasi HPP per porsi','Kontribusi laba bersih per menu','GP percentage otomatis','Rekomendasi evaluasi menu'],'Premium'],
        ['Staff & Kitchen Analytics','Analisis performa chef, waktu masak rata-rata, dan bottleneck jam sibuk.','text-indigo-400','bg-indigo-500/15',['Average prep time per menu','Chef performance tracking','Peak hours analysis','Bottleneck detection'],'Premium'],
        ['Sales Report Lengkap','Laporan penjualan dengan filter tanggal, grafik tren, dan statistik lengkap.','text-blue-400','bg-blue-500/15',['Filter harian/mingguan/bulanan','Sales chart monthly trend','Top products & categories','Export PDF & Excel'],'Standar'],
        ['Customer Analytics','Analisis pelanggan: frekuensi kunjungan, nilai order, dan segmentasi tier.','text-cyan-400','bg-cyan-500/15',['Customer lifetime value','Order frequency analysis','Membership tier distribution','Loyalty point usage rate'],'Standar'],
        ['Food Cost & Recipe Insight','Hitung HPP otomatis per menu berdasarkan resep dan harga bahan baku terkini.','text-teal-400','bg-teal-500/15',['Recipe linking menu → ingredients','Auto-deduct raw material saat order','Food cost calculation akurat','GP percentage per menu'],'Standar'],
    ]],
    ['tab' => 'notif', 'icon' => '🔔', 'title' => 'Notifikasi & Real-time', 'badge' => 'Standar', 'cards' => [
        ['WebPush Notifications','Notifikasi push ke browser staff & owner bahkan saat tab ditutup.','text-red-400','bg-red-500/15',['Native WebPush VAPID protocol','Service Worker integration','Order baru & waiter call','Install prompt UI browser'],'Standar'],
        ['Real-time Sound Alerts','Bunyi notifikasi saat order baru masuk atau pelanggan panggil pelayan.','text-orange-400','bg-orange-500/15',['Sound alert order baru masuk','Sound alert waiter call','Konfigurasi per device','Tanpa refresh halaman'],'Standar'],
        ['Email Notifications','Email konfirmasi otomatis untuk order, subscription invoice, dan expiry reminder.','text-yellow-400','bg-yellow-500/15',['Order confirmation email','Invoice subscription PDF attachment','Expiry reminder email','SMTP configurable via Admin Settings'],'Standar'],
        ['Database In-App Notifications','Notifikasi in-app di panel restoran untuk semua event penting sistem.','text-pink-400','bg-pink-500/15',['Status withdraw berubah','Bad review 1-2 bintang','Low stock alert bahan baku','Filament Toast in-app notification'],'Standar'],
    ]],
    ['tab' => 'pwa', 'icon' => '📱', 'title' => 'Progressive Web App (PWA)', 'badge' => 'Standar', 'cards' => [
        ['Installable di Semua Device','Instal sebagai native app dari browser tanpa perlu App Store atau Play Store.','text-blue-400','bg-blue-500/15',['Manifest.json dinamis dari DB Settings','Install Prompt UI di browser','App icons 192px & 512px','Home screen shortcut iOS & Android'],'Standar'],
        ['PWA Desktop native-like','Instal as native app di PC/Laptop (Windows/Mac) untuk performa POS maksimal.','text-cyan-400','bg-cyan-500/15',['Window borderless UI','Fast launching desktop shortcut','Akses hardware (printer) lebih stabil','Performa render lebih cepat'],'Standar'],
        ['Offline Support','Halaman fallback jika koneksi internet terputus saat aplikasi digunakan.','text-indigo-400','bg-indigo-500/15',['Service Worker caching','Offline fallback page','Basic offline support','Background sync ready'],'Standar'],
        ['Dynamic PWA Branding','Logo & nama app di PWA sesuai settings admin — tanpa hardcode.','text-violet-400','bg-violet-500/15',['Manifest dari database bukan hardcode','Dynamic icon dari upload settings','App name dari site_name settings','Theme color configurable'],'Standar'],
    ]],
    ['tab' => 'admin', 'icon' => '⚙️', 'title' => 'Admin & Manajemen Sistem', 'badge' => 'Standar', 'cards' => [
        ['Multi-Tenancy Aman','Setiap restoran data-isolated. Tidak ada kebocoran data antar tenant.','text-slate-400','bg-slate-500/15',['BelongsToTenant trait','Global scope isolation','Filament Native Tenancy','Policy-based authorization'],'Standar'],
        ['Role-Based Access Control','Roles: Owner, Staff, Kitchen, Waiter, Delivery dengan permission granular.','text-gray-400','bg-gray-500/15',['Spatie Permission + Shield','Permission per fitur','Contextual feature access ikut paket owner','Staff permission guard voucher'],'Standar'],
        ['Global Settings Panel','Kelola logo, SEO, SMTP, Midtrans, fee, subscription dari satu panel admin.','text-zinc-400','bg-zinc-500/15',['Tab General, SEO, Payment, Email, Finance, System','Dynamic fee rates QRIS VA CC','Send Test Email action','Clear system cache button'],'Standar'],
        ['Subscription & Fitur Gating','Paket Starter/Essential/Premium/Empire dengan pembatasan fitur otomatis.','text-neutral-400','bg-neutral-500/15',['Feature-based access control hasFeature','canCreateRestaurant() canAddMenu()','Auto-tiering logic','Expiry warning & renewal system'],'Standar'],
        ['Admin KPI Dashboard','6 stat card platform + growth chart + subscription distribution + withdraw table.','text-stone-400','bg-stone-500/15',['Total Restoran & User aktif','Revenue MRR + growth percentage','Doughnut chart distribusi paket','Pending withdraw table widget'],'Standar'],
        ['Table Reservation & Waitlist','Booking meja online + waitlist dengan nomor antrian dan Dashboard Widget.','text-slate-300','bg-slate-400/10',['Form reservasi publik online','Konfirmasi dari dashboard admin','Waitlist queue numbers otomatis','Widget pendaftar hari ini'],'Standar'],
    ]],
    ['tab' => 'support', 'icon' => '🎫', 'title' => 'Pusat Bantuan & Support', 'badge' => 'Premium', 'cards' => [
        ['Help Center & Tiket','Pusat bantuan mandiri untuk laporan kendala teknis dan request fitur langsung dari panel restoran.','text-blue-400','bg-blue-500/15',['Form pembuatan tiket bantuan','Dukungan lampiran file (5MB)','Tracking status (Open/Resolved)','History bantuan per-restoran'],'Standar'],
        ['Priority Support & VIP Chat','Layanan hotline eksklusif via WhatsApp untuk pelanggan Empire Strategy dengan respon prioritas tinggi.','text-amber-400','bg-amber-500/15',['Floating chat widget WhatsApp','Auto-assign High Priority','Respon teknisi tercepat','Indikator badge VIP di panel'],'Premium'],
    ]],
];
@endphp

@foreach($sections as $section)
@php
    // sectionTitleText: hanya judul+tab (untuk logika "tampil semua card jika section match")
    $sectionTitleText   = strtolower($section['title'] . ' ' . $section['tab']);
    // sectionSearchText: judul+tab + semua teks card (untuk sectionVisible())
    $sectionSearchText  = $sectionTitleText . ' ' .
        collect($section['cards'])
            ->map(fn($c) => strtolower($c[0] . ' ' . $c[1] . ' ' . implode(' ', $c[4])))
            ->implode(' ');
@endphp
<section x-show="sectionVisible('{{ $section['tab'] }}', {{ Js::from($sectionSearchText) }})">
    <div class="flex items-center gap-3 mb-8">
        <div class="w-10 h-10 rounded-xl bg-white dark:bg-white/5 border border-gray-100 dark:border-white/5 shadow-sm flex items-center justify-center text-xl">{{ $section['icon'] }}</div>
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white transition-colors">{{ $section['title'] }}</h2>
        <span class="{{ $section['badge']==='Premium' ? 'bp' : 'bs' }} px-3 py-0.5 rounded-full text-xs font-semibold">{{ $section['badge'] }}</span>
    </div>
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($section['cards'] as [$title,$desc,$tc,$bg,$bullets,$badge])
        @php $searchText = strtolower($title.' '.$desc.' '.implode(' ',$bullets)); @endphp
        <div class="fc gp p-6 rounded-2xl" data-ft-card x-show="cardVisible({{ Js::from($searchText) }}, {{ Js::from($sectionTitleText) }})">
            <div class="{{ $badge==='Premium'?'bp':'bs' }} inline-block px-2.5 py-0.5 rounded-full text-xs font-semibold mb-3">{{ $badge }}</div>
            <h3 class="font-bold text-gray-900 dark:text-white text-lg mb-1.5 transition-colors">{{ $title }}</h3>
            <p class="text-gray-500 dark:text-gray-400 text-sm mb-4 leading-relaxed transition-colors">{{ $desc }}</p>
            <ul class="space-y-1.5 text-xs text-gray-400 dark:text-gray-500">
                @foreach($bullets as $b)
                <li class="flex items-center gap-2">
                    <span class="{{ $tc }} shrink-0">✓</span>
                    {{ $b }}
                </li>
                @endforeach
            </ul>
        </div>
        @endforeach
    </div>
</section>
@endforeach

    {{-- No results message --}}
    <div x-show="searchActive && $el.previousElementSibling && document.querySelectorAll('[data-ft-card]').length > 0 &&
         [...document.querySelectorAll('[data-ft-card]')].every(el => el.style.display === 'none')"
         class="text-center py-20" style="display:none;">
        <div class="text-5xl mb-4">🔍</div>
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Fitur tidak ditemukan</h3>
        <p class="text-gray-500 dark:text-gray-400 mb-6 transition-colors">Tidak ada fitur yang cocok dengan "<span class="text-primary-600 dark:text-white" x-text="search"></span>"</p>
        <button @click="search = ''" class="px-6 py-3 rounded-full bg-primary-600 hover:bg-primary-500 dark:bg-indigo-600 dark:hover:bg-indigo-500 text-white font-semibold transition shadow-lg shadow-primary-500/20">Hapus Pencarian</button>
    </div>

    {{-- CTA --}}
    <section class="gp rounded-3xl p-12 text-center relative overflow-hidden transition-all duration-300">
        <div class="absolute inset-0 bg-gradient-to-br from-primary-600/5 to-purple-600/5 dark:from-indigo-600/10 dark:to-purple-600/5 pointer-events-none"></div>
        <div class="relative z-10">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4 transition-colors">Siap Mencoba {{ $settings->site_name }}?</h2>
            <p class="text-gray-500 dark:text-gray-400 mb-8 max-w-xl mx-auto transition-colors">Daftar gratis dan rasakan sendiri bagaimana platform ini mengubah cara kerja restoran Anda.</p>
            <div class="flex justify-center gap-4 flex-wrap">
                <a href="{{ route('filament.restaurant.auth.register') }}" class="px-8 py-4 rounded-full bg-primary-600 hover:bg-primary-500 dark:bg-indigo-600 dark:hover:bg-indigo-500 text-white font-bold text-lg transition shadow-xl shadow-primary-500/20 hover:-translate-y-1 transform">🚀 Daftar Gratis Sekarang</a>
                <a href="{{ route('home') }}#harga" class="px-8 py-4 rounded-full border border-gray-200 dark:border-white/10 bg-white/50 dark:bg-white/5 hover:bg-gray-100 dark:hover:bg-white/10 text-gray-900 dark:text-white font-bold text-lg transition hover:-translate-y-1 transform">Lihat Paket Harga</a>
            </div>
        </div>
    </section>
</div>

{{-- Footer --}}
<div class="bg-white dark:bg-[#070A12] border-t border-gray-200 dark:border-white/5 py-12 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-6">
            {{-- Brand --}}
            <div class="flex items-center gap-3">
                @if($settings->site_logo)
                    <img src="{{ Storage::url($settings->site_logo) }}" alt="{{ $settings->site_name }}" class="h-8 w-auto object-contain">
                @else
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-indigo-600 dark:from-indigo-500 dark:to-purple-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                @endif
                <div>
                    <span class="font-bold text-gray-900 dark:text-white transition-colors">{{ $settings->site_name }}</span>
                    @if($settings->site_description)
                        <p class="text-xs text-gray-500 dark:text-gray-500 max-w-xs transition-colors">{{ $settings->site_description }}</p>
                    @endif
                </div>
            </div>

            {{-- Links --}}
            <nav class="flex flex-wrap gap-x-8 gap-y-2 text-sm text-gray-500 dark:text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-primary-600 dark:hover:text-gray-300 transition">Beranda</a>
                <a href="{{ route('home') }}#fitur" class="hover:text-primary-600 dark:hover:text-gray-300 transition">Fitur</a>
                <a href="{{ route('home') }}#harga" class="hover:text-primary-600 dark:hover:text-gray-300 transition">Harga</a>
                <a href="{{ route('filament.restaurant.auth.login') }}" class="hover:text-primary-600 dark:hover:text-gray-300 transition">Login Restoran</a>
                @if($settings->support_email)
                    <a href="mailto:{{ $settings->support_email }}" class="hover:text-primary-600 dark:hover:text-gray-300 transition">{{ $settings->support_email }}</a>
                @endif
            </nav>
        </div>
    </div>
</div>
</div>
