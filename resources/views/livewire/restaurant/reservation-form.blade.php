<div class="min-h-screen bg-gray-50 dark:bg-gray-950 transition-colors duration-300 pb-20">
    {{-- Top Cover Image --}}
    <div class="relative w-full h-64 sm:h-80 bg-gray-900 overflow-hidden shrink-0">
        @if($restaurant->cover_image)
            <img src="{{ Storage::url($restaurant->cover_image) }}" class="w-full h-full object-cover opacity-60" alt="Cover {{ $restaurant->name }}">
        @else
            <div class="absolute inset-0 bg-gradient-to-br from-gray-800 to-black opacity-90"></div>
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-gray-50 dark:from-gray-950 via-transparent to-transparent"></div>
        
        {{-- Top Bar --}}
        <div class="absolute top-6 left-4 right-4 sm:left-8 sm:right-8 flex items-center justify-between z-20">
            {{-- Back Button --}}
            <a href="{{ route('frontend.restaurants.show', $restaurant->slug) }}" class="bg-white/20 dark:bg-gray-800/40 backdrop-blur-md p-2 rounded-full text-white hover:bg-white hover:text-black dark:hover:bg-gray-700 transition flex items-center justify-center h-10 w-10 border border-white/20 dark:border-white/10 shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
            </a>

            {{-- Theme Toggle --}}
            <button @click="theme = theme === 'light' ? 'dark' : 'light'; updateTheme()" 
                    class="p-2.5 rounded-full bg-white/20 dark:bg-gray-800/40 backdrop-blur-md text-white hover:bg-white hover:text-black dark:hover:bg-gray-700 transition flex items-center justify-center h-10 w-10 border border-white/20 dark:border-white/10 shadow-sm">
                <svg x-show="theme === 'light'" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                </svg>
                <svg x-show="theme === 'dark' || theme === 'system'" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z" />
                </svg>
            </button>
        </div>

        <div class="absolute bottom-16 left-0 right-0 text-center px-4">
            <h1 class="text-3xl sm:text-4xl font-black text-white tracking-tight drop-shadow-md">Reservasi Meja</h1>
            <p class="text-gray-200 mt-2 font-medium">{{ $restaurant->name }}</p>
        </div>
    </div>

    {{-- Main Content Space --}}
    <div class="max-w-xl mx-auto px-4 sm:px-8 relative -mt-10 sm:-mt-12 z-10 flex flex-col">
        
        <div class="bg-white dark:bg-gray-900 rounded-[2rem] p-6 sm:p-8 shadow-xl dark:shadow-none border border-gray-100 dark:border-white/5 mb-8 w-full transition-colors">
            @if($success)
                <div class="text-center py-10 px-2 sm:px-4">
                    <div class="w-24 h-24 bg-green-50 dark:bg-green-900/20 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6 border-8 border-green-100/50 dark:border-green-900/10">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black text-gray-900 dark:text-white mb-3 tracking-tight leading-tight">Permintaan Terkirim!</h2>
                    <p class="text-gray-600 dark:text-gray-400 text-[15px] leading-relaxed mb-6 max-w-sm mx-auto">
                        Terima kasih, tim kami telah menerima permintaan reservasi Anda. Anda dapat memantau status reservasi & nomor meja melalui tautan di bawah ini:
                    </p>

                    @if($lastReservation)
                    <div class="bg-gray-50/80 dark:bg-white/5 backdrop-blur-sm border border-gray-100 dark:border-white/10 rounded-2xl p-5 mb-8 max-w-sm mx-auto">
                        <p class="text-[10px] font-black text-gray-400 dark:text-gray-500 uppercase tracking-widest mb-2 text-left">Tautan Pelacakan</p>
                        <div class="flex items-center gap-2 bg-white dark:bg-gray-800 p-3 rounded-xl border border-gray-200 dark:border-white/10 shadow-sm">
                            <span class="text-primary-600 dark:text-primary-400 truncate text-sm font-bold flex-grow text-left">
                                {{ route('reservations.track', $lastReservation->tracking_hash) }}
                            </span>
                            <button type="button" onclick="navigator.clipboard.writeText('{{ route('reservations.track', $lastReservation->tracking_hash) }}'); alert('Link disalin!')" class="bg-gray-100 dark:bg-gray-700 p-2 rounded-lg hover:bg-black dark:hover:bg-white hover:text-white dark:hover:text-black transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"></path></svg>
                            </button>
                        </div>
                        <p class="text-[11px] text-gray-500 dark:text-gray-400 mt-3 font-medium italic text-left">Link ini juga akan dikirimkan melalui {{ $restaurant->wa_is_active ? 'WhatsApp/' : '' }}Email Anda.</p>
                    </div>
                    @endif

                    <div class="flex flex-col sm:flex-row gap-3 items-center justify-center">
                        <a href="{{ route('reservations.track', $lastReservation?->tracking_hash ?? '#') }}" class="w-full sm:w-auto px-8 py-4 text-sm font-bold rounded-xl text-white bg-primary-600 hover:bg-primary-700 transition-all active:scale-95 shadow-lg">
                            Lihat Status Reservasi
                        </a>
                        <a href="{{ route('frontend.restaurants.show', $restaurant->slug) }}" class="w-full sm:w-auto px-8 py-4 text-sm font-bold rounded-xl text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-white/5 hover:bg-gray-200 dark:hover:bg-white/10 transition-all active:scale-95">
                            Kembali ke Profil
                        </a>
                    </div>
                </div>
            @else
                <div class="mb-8 text-center sm:text-left">
                    <h3 class="text-2xl font-black text-gray-900 dark:text-white mb-2">Detail Duduk</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 font-medium mb-6">Amankan kursi Anda sekarang.</p>

                    {{-- Jam Operasional Info --}}
                    @if($restaurant->opening_hours)
                        <div class="bg-primary-50/50 dark:bg-primary-900/10 rounded-2xl p-4 border border-primary-100/50 dark:border-primary-900/20 transition-colors">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="flex h-2 w-2 rounded-full bg-primary-500"></span>
                                <h4 class="text-xs font-bold text-primary-900 dark:text-primary-400 uppercase tracking-widest">Jam Operasional</h4>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2">
                                @php
                                    $daysMap = [
                                        'monday' => 'Senin',
                                        'tuesday' => 'Selasa',
                                        'wednesday' => 'Rabu',
                                        'thursday' => 'Kamis',
                                        'friday' => 'Jumat',
                                        'saturday' => 'Sabtu',
                                        'sunday' => 'Minggu',
                                    ];
                                @endphp
                                @foreach($restaurant->opening_hours as $hours)
                                    <div class="flex justify-between items-center text-[13px]">
                                        <span class="font-bold text-gray-600 dark:text-gray-400 uppercase tracking-tight text-[11px]">{{ $daysMap[$hours['day']] ?? ucfirst($hours['day']) }}</span>
                                        @if($hours['is_closed'] ?? false)
                                            <span class="text-red-500 dark:text-red-400 font-black italic">TUTUP</span>
                                        @else
                                            <span class="font-black text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($hours['open'])->format('H:i') }} - {{ \Carbon\Carbon::parse($hours['close'])->format('H:i') }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <form wire:submit.prevent="submit" class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        
                        <!-- Name -->
                        <div class="space-y-2 sm:col-span-2">
                            <label for="name" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                            <input wire:model="name" type="text" id="name" class="w-full bg-gray-50/70 dark:bg-white/5 p-4 rounded-xl border border-gray-200 dark:border-white/10 focus:bg-white dark:focus:bg-gray-800 focus:border-black dark:focus:border-primary-500 focus:ring-1 focus:ring-black dark:focus:ring-primary-500 transition-all text-gray-900 dark:text-white text-[15px] placeholder-gray-400 dark:placeholder-gray-500" placeholder="Misal: Budi Santoso">
                            @error('name') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Phone -->
                        <div class="space-y-2">
                            <label for="phone" class="block text-sm font-bold text-gray-700 dark:text-gray-300">
                                {{ $restaurant->wa_is_active ? 'Nomor WhatsApp' : 'Nomor Telepon' }}
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-semibold border-r border-gray-200 dark:border-white/10 pr-3">+62</span>
                                <input wire:model="phone" type="tel" id="phone" class="w-full bg-gray-50/70 dark:bg-white/5 py-4 pr-4 pl-[4.5rem] rounded-xl border border-gray-200 dark:border-white/10 focus:bg-white dark:focus:bg-gray-800 focus:border-black dark:focus:border-primary-500 focus:ring-1 focus:ring-black dark:focus:ring-primary-500 transition-all text-gray-900 dark:text-white text-[15px] placeholder-gray-400 dark:placeholder-gray-500" placeholder="8123456789">
                            </div>
                            @error('phone') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Email -->
                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Alamat Email <span class="text-gray-400 font-normal">(Opsional)</span></label>
                            <input wire:model="email" type="email" id="email" class="w-full bg-gray-50/70 dark:bg-white/5 p-4 rounded-xl border border-gray-200 dark:border-white/10 focus:bg-white dark:focus:bg-gray-800 focus:border-black dark:focus:border-primary-500 focus:ring-1 focus:ring-black dark:focus:ring-primary-500 transition-all text-gray-900 dark:text-white text-[15px] placeholder-gray-400 dark:placeholder-gray-500" placeholder="nama@email.com">
                            @error('email') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Date -->
                        <div class="space-y-2">
                            <label for="date" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Tanggal</label>
                            <input wire:model.live="date" type="date" id="date" min="{{ date('Y-m-d') }}" class="w-full bg-gray-50/70 dark:bg-white/5 p-4 rounded-xl border border-gray-200 dark:border-white/10 focus:bg-white dark:focus:bg-gray-800 focus:border-black dark:focus:border-primary-500 focus:ring-1 focus:ring-black dark:focus:ring-primary-500 transition-all font-medium text-gray-900 dark:text-white text-[15px]">
                            @error('date') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Time Slots -->
                        <div class="space-y-3 sm:col-span-2">
                            <label class="block text-sm font-bold text-gray-700 dark:text-gray-300">Pilih Jam Kedatangan</label>
                            
                            @if(count($timeSlots) > 0)
                                <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-2">
                                    @foreach($timeSlots as $slot)
                                        <button 
                                            type="button"
                                            wire:click="selectTime('{{ $slot }}')"
                                            class="py-3 px-2 rounded-xl border text-sm font-bold transition-all duration-200 {{ $time === $slot ? 'bg-black dark:bg-primary-600 text-white border-black dark:border-primary-500 shadow-md scale-95' : 'bg-gray-50 dark:bg-white/5 text-gray-600 dark:text-gray-400 border-gray-100 dark:border-white/5 hover:border-gray-300 dark:hover:border-white/20 hover:bg-gray-100 dark:hover:bg-white/10' }}"
                                        >
                                            {{ $slot }}
                                        </button>
                                    @endforeach
                                </div>
                            @else
                                <div class="bg-amber-50 dark:bg-amber-900/10 rounded-2xl p-6 text-center border border-amber-100 dark:border-amber-900/20">
                                    <svg class="w-8 h-8 text-amber-500 dark:text-amber-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="text-sm font-bold text-amber-900 dark:text-amber-400">Tidak ada jam tersedia</p>
                                    <p class="text-xs text-amber-700 dark:text-amber-500 mt-1">Silakan pilih tanggal lain atau hubungi kami langsung.</p>
                                </div>
                            @endif

                            <input type="hidden" wire:model="time">
                            @error('time') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Guests -->
                        <div class="space-y-2 sm:col-span-2">
                            <label for="guest_count" class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-1">Jumlah Orang</label>
                            <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 bg-gray-50/70 dark:bg-white/5 p-2 sm:p-2.5 rounded-2xl border border-gray-200 dark:border-white/10">
                                <button type="button" @click="$wire.set('guest_count', Math.max(1, $wire.guest_count - 1))" class="w-14 h-12 rounded-xl bg-white dark:bg-gray-800 shadow-sm border border-gray-200 dark:border-white/10 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:text-black dark:hover:text-white hover:border-gray-300 dark:hover:border-white/20 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path></svg>
                                </button>
                                <div class="flex-grow text-center min-w-[3rem]">
                                    <span class="text-2xl font-black text-gray-900 dark:text-white">{{ $guest_count }}</span>
                                    <span class="text-xs text-gray-500 dark:text-gray-400 font-bold ml-1 uppercase tracking-widest hidden sm:inline-block">Tamu</span>
                                </div>
                                <button type="button" @click="$wire.set('guest_count', parseInt($wire.guest_count) + 1)" class="w-14 h-12 rounded-xl bg-white dark:bg-gray-800 shadow-sm border border-gray-200 dark:border-white/10 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:text-black dark:hover:text-white hover:border-gray-300 dark:hover:border-white/20 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                                </button>
                            </div>
                            @error('guest_count') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                        </div>

                        <!-- Notes -->
                        <div class="space-y-2 sm:col-span-2">
                            <label for="notes" class="block text-sm font-bold text-gray-700 dark:text-gray-300">Catatan <span class="text-gray-400 font-normal">(Opsional)</span></label>
                            <textarea wire:model="notes" id="notes" rows="3" class="w-full bg-gray-50/70 dark:bg-white/5 px-5 py-4 rounded-xl border border-gray-200 dark:border-white/10 focus:bg-white dark:focus:bg-gray-800 focus:border-black dark:focus:border-primary-500 focus:ring-1 focus:ring-black dark:focus:ring-primary-500 transition-all text-gray-900 dark:text-white text-[15px] resize-none placeholder-gray-400 dark:placeholder-gray-500" placeholder="Tulis catatan (alergi, letak meja, baby chair...)"></textarea>
                            @error('notes') <p class="text-xs text-red-500 mt-1 font-semibold">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-6 mt-4">
                        <button type="submit" wire:loading.attr="disabled" class="w-full bg-black dark:bg-primary-600 text-white font-bold text-[15px] py-4 rounded-xl shadow-[0_8px_20px_rgb(0,0,0,0.15)] dark:shadow-none hover:bg-gray-800 dark:hover:bg-primary-500 hover:shadow-xl transition-all active:scale-[0.98] flex items-center justify-center space-x-2">
                            <span wire:loading.remove>Kirim Permintaan Reservasi</span>
                            <span wire:loading class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Memproses...
                            </span>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>
