<div class="relative" wire:poll.2s="checkOrderStatus">
    
    <div x-data="{ open: false }" @click.outside="open = false">
        
        {{-- TOMBOL LONCENG --}}
        <button @click="open = !open"
                class="relative p-2 text-slate-400 hover:text-white transition-colors duration-200 focus:outline-none">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>

            @if($hasNotification)
                <span class="absolute top-2 right-2 block h-2.5 w-2.5 rounded-full ring-2 ring-slate-950 bg-red-500 animate-pulse shadow-[0_0_8px_rgba(239,68,68,0.6)]"></span>
            @endif
        </button>

        {{-- DROPDOWN ISI --}}
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-75"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="absolute right-0 mt-3 w-80 bg-slate-900/90 backdrop-blur-xl border border-white/10 rounded-2xl shadow-2xl overflow-hidden z-50 origin-top-right ring-1 ring-black/50"
             style="display: none;">
            
            <div class="px-5 py-3 border-b border-white/5 bg-white/5 flex justify-between items-center">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Status Pesanan</span>
                @if($hasNotification)
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                    </span>
                @endif
            </div>

            @if($orderId)
                <a href="{{ route('order.success', $orderId) }}" class="block px-5 py-4 hover:bg-white/5 transition border-l-4 border-transparent hover:border-purple-500 group">
                    <div class="flex items-start gap-4">
                        
                        {{-- Icon Status --}}
                        <div class="flex-shrink-0">
                            <div @class([
                                'h-10 w-10 rounded-full flex items-center justify-center',
                                'bg-green-500/20 text-green-400' => $orderStatus == 'completed',
                                'bg-yellow-500/20 text-yellow-400' => $orderStatus == 'pending',
                                'bg-purple-500/20 text-purple-400 animate-pulse' => !in_array($orderStatus, ['completed', 'pending']),
                            ])>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>

                        {{-- Teks Info --}}
                        <div>
                            <p class="text-xs text-slate-400 mb-1 flex items-center gap-2">
                                <span>#{{ $orderId }}</span>
                                <span class="w-1 h-1 bg-slate-600 rounded-full"></span>
                                <span class="font-semibold text-slate-300 truncate max-w-[120px]">{{ $customerName }}</span>
                            </p>
                            
                            <p class="text-sm font-bold text-white leading-tight group-hover:text-purple-300 transition-colors">
                                {{ ucfirst($orderStatus) }}
                            </p>
                            <p class="text-[10px] text-purple-400 mt-2 font-medium flex items-center gap-1">
                                Klik untuk detail timeline <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                            </p>
                        </div>
                    </div>
                </a>
            @else
                <div class="px-5 py-8 text-center">
                    <div class="mx-auto h-12 w-12 text-slate-600 mb-3 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                    </div>
                    <p class="text-sm text-slate-400">Tidak ada pesanan aktif.</p>
                </div>
            @endif

        </div>
    </div>
</div>