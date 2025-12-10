<div class="min-h-screen bg-[radial-gradient(ellipse_at_top_left,_var(--tw-gradient-stops))] from-gray-900 via-purple-950 to-black font-[Poppins] text-slate-200 pb-32 relative selection:bg-purple-500 selection:text-white"
     wire:poll.2s="refreshOrderData">

    {{-- 1. HEADER --}}
    <div class="sticky top-0 z-40 bg-black/60 backdrop-blur-xl border-b border-white/5 px-4 h-16 flex items-center gap-4 transition-all">
        <a href="{{ route('home') }}" wire:navigate class="p-2 -ml-2 rounded-full hover:bg-white/10 text-slate-300 hover:text-white transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
        </a>
        <h1 class="text-lg font-bold text-white tracking-wide">Status Pesanan</h1>
    </div>

    {{-- 2. STATUS HEADER --}}
    <div class="relative px-4 pt-8 pb-6 text-center">
        
        {{-- Icon Status --}}
        <div class="mb-4 relative inline-block">
            <div class="absolute inset-0 bg-white/20 blur-xl rounded-full"></div>
            <div class="w-20 h-20 relative bg-white/10 rounded-full flex items-center justify-center mx-auto backdrop-blur-md border border-white/10 shadow-2xl">
                
                @if($statusInfo['icon'] == 'clock')
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10 text-yellow-400 animate-pulse">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                @elseif($statusInfo['icon'] == 'fire')
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10 text-orange-500 animate-bounce">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 00.495-7.467 5.99 5.99 0 00-1.925 3.546 5.974 5.974 0 01-2.133-1.001A3.75 3.75 0 0012 18z" />
                    </svg>
                @elseif($statusInfo['icon'] == 'check')
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10 text-green-400">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                @elseif($statusInfo['icon'] == 'x')
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-10 h-10 text-red-500">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                @endif
            </div>
        </div>

        <h1 class="text-2xl font-bold text-white mb-1 tracking-tight">{{ $statusInfo['label'] }}</h1>
        <p class="text-slate-400 text-sm font-medium">{{ $statusInfo['desc'] }}</p>
        
        {{-- Menampilkan Order ID & Nama --}}
        <div class="mt-5 flex flex-col items-center gap-2">
            
            {{-- Badge Order ID --}}
            <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/5 rounded-full border border-white/10">
                <span class="text-xs text-slate-400 uppercase tracking-wider">Order ID</span>
                <span class="text-xs font-mono font-bold text-purple-300">#{{ $order->id }}</span>
            </div>

            {{-- TAMBAHAN: Nama Customer --}}
            <div class="flex items-center gap-2 text-slate-300 mt-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                </svg>
                <span class="text-sm font-bold text-white">{{ $order->customer_name }}</span>
            </div>

        </div>
    </div>

    {{-- 3. KONTEN TIMELINE & DETAIL --}}
    <div class="px-4 relative z-10 space-y-6">
        
        {{-- LOGIC: Jika Cancel, Tampilkan Pesan Merah --}}
        @if($order->status == 'cancelled')
            <div class="bg-red-900/20 backdrop-blur-md rounded-2xl p-6 border border-red-500/30 text-center">
                <div class="text-red-500 mb-3 flex justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="font-bold text-red-400 text-lg">Pesanan Dibatalkan</h3>
                <p class="text-red-200/70 text-sm mt-1">
                    Pesanan ini telah dibatalkan. Silakan buat pesanan baru atau hubungi pelayan jika ada kesalahan.
                </p>
            </div>

        @else
            
            {{-- TIMELINE --}}
            <div class="bg-white/5 backdrop-blur-md rounded-3xl border border-white/10 p-6 shadow-xl">
                
                {{-- Step 1: Pending --}}
                <div class="flex gap-4 mb-8 relative">
                    <div class="absolute left-[15px] top-8 bottom-[-32px] w-0.5 bg-white/10"></div>
                    
                    <div class="flex flex-col items-center relative z-10">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center border-2 
                            {{ $order->status == 'pending' 
                                ? 'bg-yellow-500/20 border-yellow-500 text-yellow-500 shadow-[0_0_10px_rgba(234,179,8,0.4)]' 
                                : ($order->status == 'paid' || $order->status == 'completed' ? 'bg-green-500 border-green-500 text-white' : 'bg-white/5 border-white/10 text-slate-600') }}">
                            @if($order->status == 'pending') <span class="text-xs font-bold">1</span> @else <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> @endif
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm {{ $order->status == 'pending' ? 'text-yellow-400' : 'text-slate-200' }}">Menunggu Pembayaran</h4>
                        <p class="text-xs text-slate-500">Selesaikan pembayaran di kasir/QRIS</p>
                    </div>
                </div>

                {{-- Step 2: Paid/Cooking --}}
                <div class="flex gap-4 mb-8 relative">
                    <div class="absolute left-[15px] top-8 bottom-[-32px] w-0.5 bg-white/10"></div>

                    <div class="flex flex-col items-center relative z-10">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center border-2 
                            {{ $order->status == 'pending' 
                                ? 'bg-white/5 border-white/10 text-slate-600' 
                                : ($order->status == 'paid' ? 'bg-blue-600/20 border-blue-500 text-blue-400 shadow-[0_0_10px_rgba(59,130,246,0.4)] animate-pulse' : 'bg-green-500 border-green-500 text-white') }}">
                            @if($order->status == 'completed') 
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> 
                            @elseif($order->status == 'paid') 
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"></path></svg> 
                            @else
                                <span class="text-xs font-bold">2</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm {{ $order->status == 'paid' ? 'text-blue-400' : ($order->status == 'completed' ? 'text-slate-200' : 'text-slate-500') }}">Pesanan Sedang Disiapkan</h4>
                        <p class="text-xs text-slate-500">Dapur sedang memasak pesananmu</p>
                    </div>
                </div>

                {{-- Step 3: Completed --}}
                <div class="flex gap-4">
                    <div class="flex flex-col items-center relative z-10">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center border-2 {{ $order->status == 'completed' ? 'bg-green-500/20 border-green-500 text-green-400 shadow-[0_0_10px_rgba(34,197,94,0.4)]' : 'bg-white/5 border-white/10 text-slate-600' }}">
                            @if($order->status == 'completed') 
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @else
                                <span class="text-xs font-bold">3</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm {{ $order->status == 'completed' ? 'text-green-400' : 'text-slate-500' }}">Pesanan Selesai</h4>
                        <p class="text-xs text-slate-500">Selamat menikmati!</p>
                    </div>
                </div>
            </div>

        @endif

        {{-- 4. DETAIL PESANAN --}}
        <div class="bg-white/5 backdrop-blur-md rounded-3xl border border-white/10 p-6 shadow-xl">
            <h3 class="font-bold text-slate-300 mb-5 border-b border-white/10 pb-3 flex justify-between items-center">
                <span>Rincian Menu</span>
                <span class="text-xs bg-white/10 px-2 py-1 rounded text-slate-400 font-normal">x{{ $order->items->sum('quantity') }} items</span>
            </h3>
            
            <div class="space-y-4 mb-5">
                @foreach($order->items as $item)
                <div class="flex justify-between text-sm group">
                    <div class="flex gap-3">
                        <div class="text-slate-500 text-xs pt-0.5">x{{ $item->quantity }}</div>
                        <span class="font-medium text-slate-200 group-hover:text-purple-300 transition-colors">{{ $item->product->name }}</span>
                    </div>
                    <span class="font-bold text-slate-300">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>

            <div class="border-t border-white/10 pt-4 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-slate-500">Meja</span>
                    <span class="font-bold text-white bg-white/10 px-2 rounded">#{{ $order->table_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Metode</span>
                    <span class="font-bold uppercase text-purple-300">{{ $order->payment_method }}</span>
                </div>
                <div class="flex justify-between text-base mt-4 pt-3 border-t border-dashed border-white/10">
                    <span class="font-bold text-white">Total</span>
                    <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-400 to-pink-400 text-lg">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        

        <div class="mt-8 flex flex-col gap-3">
            {{-- 5. TOMBOL BATAL --}}
            @if($order->status == 'pending')
                <div x-data="{ showModal: false }">
                    <button @click="showModal = true"
                            class="flex items-center justify-center gap-2 w-full bg-red-500/10 border border-red-500/50 text-red-400 font-bold py-3.5 rounded-xl shadow-lg hover:bg-red-500/20 active:scale-[0.98] transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                        </svg>
                        Batalkan Pesanan
                    </button>

                    {{-- MODAL --}}
                    <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center px-4">
                        <div x-show="showModal"
                             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                             class="fixed inset-0 bg-black/80 backdrop-blur-sm transition-opacity"></div>

                        <div x-show="showModal"
                             x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                             x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                             @click.away="showModal = false"
                             class="relative transform overflow-hidden rounded-2xl bg-[#1a1a1d] border border-white/10 text-left shadow-2xl transition-all sm:w-full sm:max-w-sm w-full">
                            
                            <div class="px-4 pb-4 pt-5 sm:p-6 sm:pb-4 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-500/10 mb-4">
                                    <svg class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-white">Batalkan Pesanan?</h3>
                                <p class="text-sm text-slate-400 mt-2">Tindakan ini tidak dapat dibatalkan.</p>
                            </div>

                            <div class="bg-white/5 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6 gap-2 flex flex-col">
                                <button type="button" wire:click="cancelOrder" class="w-full justify-center rounded-xl bg-red-600 px-3 py-3 text-sm font-bold text-white shadow-sm hover:bg-red-500 transition">
                                    <span wire:loading.remove>Ya, Batalkan</span>
                                    <span wire:loading>...</span>
                                </button>
                                <button type="button" @click="showModal = false" class="mt-2 sm:mt-0 w-full justify-center rounded-xl bg-white/10 px-3 py-3 text-sm font-bold text-white hover:bg-white/20 transition">
                                    Kembali
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- TOMBOL KEMBALI --}}
            <a href="{{ route('home') }}" 
               class="group flex items-center justify-center gap-2 w-full bg-white/5 border border-white/10 text-slate-300 font-bold py-3.5 rounded-xl shadow-lg hover:bg-white/10 hover:text-white active:scale-[0.98] transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5 group-hover:-translate-x-1 transition-transform">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                Kembali ke Menu
            </a>
        </div>
    </div>
</div>