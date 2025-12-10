<div x-data="{ loaded: false }" 
     x-init="setTimeout(() => loaded = true, 100)"
     class="min-h-screen bg-[radial-gradient(ellipse_at_top_left,_var(--tw-gradient-stops))] from-gray-900 via-purple-950 to-black font-[Poppins] text-slate-200 pb-32 relative selection:bg-purple-500 selection:text-white overflow-x-hidden">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        /* Class animasi baru */
        .animate-fade-in { 
            animation: fadeIn 1s ease-out forwards; 
            opacity: 0;
        }
        
        /* Delay classes untuk efek berurutan */
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
        .delay-500 { animation-delay: 500ms; }
    </style>

    {{-- 1. BACKGROUND DECORATION --}}
    <div class="fixed inset-0 z-0 pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-purple-600/20 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute top-[20%] right-[-20%] w-[400px] h-[400px] bg-fuchsia-600/20 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 left-[10%] w-[600px] h-[600px] bg-indigo-800/10 rounded-full blur-[150px]"></div>
    </div>

    {{-- 2. NAVBAR --}}
    <nav x-show="loaded"
         x-transition:enter="transition ease-out duration-700"
         x-transition:enter-start="opacity-0 -translate-y-full"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="fixed top-0 left-0 right-0 z-50 w-full bg-black/60 backdrop-blur-xl border-b border-white/5 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                {{-- Logo --}}
                <a href="/" class="flex items-center gap-3 group">
                    <div class="w-9 h-9 bg-gradient-to-br from-purple-600 to-pink-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-purple-500/30 group-hover:scale-105 transition-transform duration-300 border border-white/10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="font-bold text-white text-lg leading-tight tracking-wide">Cafe<span class="text-purple-400">Racer</span></h1>
                    </div>
                </a>

                {{-- Notification Area --}}
                <div class="relative">
                    @livewire('navbar-notification')
                </div>
            </div>
        </div>
    </nav>

    {{-- WRAPPER UTAMA --}}
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24">

        {{-- 3. HEADER TEXT --}}
        <div class="mb-10 mt-6 text-center animate-fade-in delay-200">
            <h2 class="text-3xl md:text-6xl font-bold text-white mb-3 leading-tight">
                Taste the <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-500">Magic</span>
            </h2>
            <p class="text-slate-400 text-sm md:text-lg max-w-2xl mx-auto font-light">
                Nikmati kopi premium dan hidangan lezat dalam suasana yang menenangkan.
            </p>
        </div>

        {{-- 4. CATEGORY TABS --}}
        <div class="sticky top-[80px] z-40 flex justify-center mb-10 transition-all animate-fade-in delay-300">
            <div class="inline-flex items-center p-1.5 bg-white/5 backdrop-blur-xl border border-white/10 rounded-full max-w-[95vw] overflow-x-auto no-scrollbar shadow-lg shadow-black/20">
                
                <button wire:click="$set('activeCategory', 'all')" 
                        class="flex-shrink-0 px-6 py-2.5 rounded-full text-xs md:text-base font-bold transition-all duration-300
                        {{ $activeCategory == 'all' 
                            ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' 
                            : 'text-slate-400 hover:text-white hover:bg-white/10' }}">
                    Semua
                </button>

                @foreach($categories as $cat)
                    <button wire:click="$set('activeCategory', {{ $cat->id }})" 
                            wire:key="cat-{{ $cat->id }}"
                            class="flex-shrink-0 px-6 py-2.5 rounded-full text-xs md:text-base font-bold transition-all duration-300
                            {{ $activeCategory == $cat->id 
                                ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-md' 
                                : 'text-slate-400 hover:text-white hover:bg-white/10' }}">
                        {{ $cat->name }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- 5. PRODUCT GRID --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-8 pb-32 animate-fade-in delay-500">
            @foreach($products as $product)
                <div wire:key="product-{{ $product->id }}" 
                     class="group relative flex flex-col bg-white/5 backdrop-blur-md rounded-3xl overflow-hidden hover:bg-white/10 transition-all duration-300 hover:-translate-y-2 shadow-xl border border-white/10 hover:shadow-purple-500/20">
                    
                    {{-- IMAGE --}}
                    <div class="relative w-full aspect-square overflow-hidden bg-black/20">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 alt="{{ $product->name }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700 ease-in-out">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-600">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 828 0 012.828 0L16 16m-2-2l1.586-1.586a2 828 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                        @endif
                        
                        <div class="absolute top-3 right-3 px-3 py-1 bg-black/60 backdrop-blur-md rounded-xl text-[10px] md:text-xs font-bold text-slate-100 border border-white/10 shadow-sm">
                            {{ $product->category->name ?? 'Menu' }}
                        </div>
                    </div>

                    {{-- INFO PRODUK --}}
                    <div class="p-3 md:p-5 flex flex-col flex-grow">
                        <h3 class="font-bold text-white text-sm md:text-xl leading-tight mb-2 line-clamp-1 group-hover:text-purple-400 transition-colors">
                            {{ $product->name }}
                        </h3>
                        
                        <p class="text-slate-400 text-[10px] md:text-sm line-clamp-2 mb-4 h-8 md:h-10 leading-relaxed font-light">
                            {{ $product->description ?? 'Rasa otentik pilihan terbaik.' }}
                        </p>

                        <div class="mt-auto flex items-center justify-between gap-2">
                            <span class="font-bold text-purple-300 text-sm md:text-2xl truncate">
                                Rp{{ number_format($product->price, 0, ',', '.') }}
                            </span>

                            @if(isset($cart[$product->id]))
                                <div class="flex items-center bg-black/40 rounded-full p-0.5 md:p-1 border border-white/10 flex-shrink-0 animate-fade-in">
                                    <button wire:click="removeFromCart({{ $product->id }})" 
                                            class="w-7 h-7 md:w-10 md:h-10 flex items-center justify-center bg-white/10 rounded-full text-slate-300 hover:text-white hover:bg-red-500/80 transition font-bold text-lg leading-none pb-0.5 active:scale-90">
                                        -
                                    </button>
                                    
                                    <span class="mx-2 text-xs md:text-base font-bold text-white min-w-[12px] text-center">
                                        {{ $cart[$product->id] }}
                                    </span>
                                    
                                    <button wire:click="addToCart({{ $product->id }})" 
                                            class="w-7 h-7 md:w-10 md:h-10 flex items-center justify-center bg-purple-600 rounded-full text-white hover:bg-purple-500 transition font-bold text-lg leading-none pb-0.5 active:scale-90 shadow-lg shadow-purple-500/30">
                                        +
                                    </button>
                                </div>
                            @else
                                <button wire:click="addToCart({{ $product->id }})" 
                                        class="w-9 h-9 md:w-12 md:h-12 flex flex-shrink-0 items-center justify-center rounded-2xl bg-white/10 text-purple-300 hover:bg-purple-600 hover:text-white transition-all duration-300 shadow-md border border-white/5 active:scale-95 group-hover:shadow-purple-500/20">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 md:h-6 md:w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- 6. FLOATING CHECKOUT BAR  --}}
    @if($this->getTotalItems() > 0)
        <div x-data="{ showDetail: false }" class="z-50 relative">

            {{-- Modal Detail --}}
            <div x-show="showDetail" 
                 style="display: none;"
                 class="fixed inset-0 z-[60] flex items-end justify-center sm:items-center px-0 sm:p-4 pb-0">
                
                <div @click="showDetail = false"
                     x-transition:enter="ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity"></div>

                <div x-transition:enter="transform transition ease-out duration-300"
                     x-transition:enter-start="translate-y-full sm:scale-95 sm:translate-y-0"
                     x-transition:enter-end="translate-y-0 sm:scale-100"
                     x-transition:leave="transform transition ease-in duration-200"
                     x-transition:leave-start="translate-y-0 sm:scale-100"
                     x-transition:leave-end="translate-y-full sm:scale-95 sm:translate-y-0"
                     class="relative w-full max-w-lg bg-[#0f0f12] border-t border-x border-white/10 rounded-t-3xl sm:rounded-2xl shadow-2xl overflow-hidden max-h-[70vh] flex flex-col">
                    
                    {{-- Header Modal --}}
                    <div class="px-6 py-4 border-b border-white/5 flex justify-between items-center bg-white/5 backdrop-blur-xl">
                        <h3 class="text-lg font-bold text-white">Rincian Pesanan</h3>
                        <button @click="showDetail = false" class="text-slate-400 hover:text-white transition">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    {{-- Isi Modal --}}
                    <div class="p-6 overflow-y-auto space-y-4 no-scrollbar">
                        @foreach($products as $product)
                            @if(isset($cart[$product->id]))
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-xl bg-white/10 overflow-hidden flex-shrink-0">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="flex-grow">
                                        <h4 class="text-sm font-bold text-white">{{ $product->name }}</h4>
                                        <p class="text-xs text-purple-300">Rp{{ number_format($product->price * $cart[$product->id], 0, ',', '.') }}</p>
                                    </div>
                                    <div class="bg-white/10 px-3 py-1 rounded-lg border border-white/5 text-white font-bold text-sm">
                                        x{{ $cart[$product->id] }}
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <div class="p-4 bg-white/5 border-t border-white/10">
                        <div class="flex justify-between items-center mb-4 px-2">
                            <span class="text-slate-400 text-sm">Total Estimasi</span>
                            <span class="text-xl font-bold text-white">
                                @php
                                    $total = 0;
                                    foreach($products as $p) {
                                        if(isset($cart[$p->id])) $total += $p->price * $cart[$p->id];
                                    }
                                @endphp
                                Rp{{ number_format($total, 0, ',', '.') }}
                            </span>
                        </div>
                        <a href="{{ route('checkout') }}" class="block w-full py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold text-center rounded-xl hover:opacity-90 transition shadow-lg">
                            Lanjut ke Pembayaran
                        </a>
                    </div>
                </div>
            </div>

            {{-- Floating Bar dengan Animasi Masuk --}}
            <div x-transition:enter="transition ease-out duration-500"
                 x-transition:enter-start="opacity-0 translate-y-20"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="fixed bottom-8 inset-x-0 flex justify-center px-4 pointer-events-none">
                <div class="pointer-events-auto w-full max-w-xl bg-black/80 backdrop-blur-xl border border-white/10 p-2 pr-2 rounded-full shadow-2xl flex items-center justify-between gap-3 transform hover:scale-[1.01] transition-all duration-300 ring-1 ring-purple-500/20">
                    
                    <div @click="showDetail = true" class="flex items-center gap-3 flex-grow cursor-pointer group pl-1">
                        <div class="bg-gradient-to-r from-purple-600 to-pink-600 w-12 h-12 md:w-14 md:h-14 rounded-full flex items-center justify-center shadow-lg shadow-purple-900/30 text-white border border-white/10 flex-shrink-0 group-hover:scale-105 transition-transform">
                            <span class="font-bold text-lg md:text-xl">{{ $this->getTotalItems() }}</span>
                        </div>
                        <div class="flex flex-col flex-grow min-w-0">
                            <span class="text-[10px] md:text-xs text-purple-300 uppercase tracking-widest font-bold truncate">Total Pesanan</span>
                            <div class="flex items-center gap-1">
                                <span class="text-sm md:text-base font-medium text-white truncate">Lihat Rincian</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('checkout') }}" 
                       class="flex items-center gap-2 text-slate-900 font-bold bg-white/90 backdrop-blur-sm px-6 py-3 rounded-full hover:bg-white transition shadow-lg text-sm md:text-base flex-shrink-0 hover:scale-105 active:scale-95">
                        <span>Bayar</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 md:h-5 md:w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>