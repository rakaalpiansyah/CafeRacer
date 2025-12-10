<div class="min-h-screen bg-[radial-gradient(ellipse_at_top_left,_var(--tw-gradient-stops))] from-gray-900 via-purple-950 to-black font-[Poppins] text-slate-200 pb-32 selection:bg-purple-500 selection:text-white">

    {{-- 1. HEADER --}}
    <div class="sticky top-0 z-40 bg-black/60 backdrop-blur-xl border-b border-white/5 px-4 h-16 flex items-center gap-4 transition-all">
        {{-- Tombol Kembali --}}
        <a href="{{ route('home') }}" wire:navigate class="p-2 -ml-2 rounded-full hover:bg-white/10 text-slate-300 hover:text-white transition">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
        </a>
        <h1 class="text-lg font-bold text-white tracking-wide">Konfirmasi Pesanan</h1>
    </div>

    <div class="max-w-2xl mx-auto px-4 py-8 space-y-6">

        {{-- 2. DAFTAR PESANAN --}}
        <div class="bg-white/5 backdrop-blur-md p-5 rounded-3xl border border-white/10 shadow-xl">
            <h2 class="text-sm font-bold text-slate-300 mb-5 flex items-center gap-2 uppercase tracking-wider">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 2a4 4 0 00-4 4v1H5a1 1 0 00-.994.89l-1 9A1 1 0 004 18h12a1 1 0 001-1l-1-9A1 1 0 0015 7h-1V6a4 4 0 00-4-4zm2 5V6a2 2 0 10-4 0v1h4zm-6 3a1 1 0 112 0 1 1 0 01-2 0zm7-1a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd" />
                </svg>
                Ringkasan Menu
            </h2>
            
            <div class="space-y-5">
                @foreach($products as $product)
                    <div class="flex justify-between items-start group">
                        <div class="flex gap-4">
                            {{-- Jumlah --}}
                            <div class="bg-purple-600/20 border border-purple-500/30 text-purple-300 font-bold text-xs w-7 h-7 rounded-lg flex items-center justify-center mt-0.5 shadow-[0_0_10px_rgba(168,85,247,0.2)]">
                                {{ $cart[$product->id] }}x
                            </div>
                            <div>
                                <h4 class="font-bold text-white text-sm leading-tight group-hover:text-purple-400 transition-colors">{{ $product->name }}</h4>
                                <p class="text-[11px] text-slate-400 mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <span class="font-bold text-slate-200 text-sm">
                            Rp {{ number_format($product->price * $cart[$product->id], 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            {{-- Divider --}}
            <div class="border-t border-dashed border-white/10 my-5"></div>

            <div class="flex justify-between items-center">
                <span class="text-slate-400 text-sm">Subtotal</span>
                <span class="font-bold text-purple-300 text-lg">Rp {{ number_format($this->getTotalPrice(), 0, ',', '.') }}</span>
            </div>
        </div>

        {{-- 3. FORM DATA DIRI --}}
        <div class="bg-white/5 backdrop-blur-md p-5 rounded-3xl border border-white/10 shadow-xl">
            <h2 class="text-sm font-bold text-slate-300 mb-5 flex items-center gap-2 uppercase tracking-wider">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                </svg>
                Info Pemesan
            </h2>

            <div class="space-y-6">
                {{-- Input Nama --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-2 uppercase tracking-wide ml-1">Nama Pelanggan</label>
                    <input type="text" 
                           wire:model="customer_name" 
                           placeholder="Contoh: Raka"
                           class="w-full p-3.5 bg-black/30 border border-white/10 rounded-xl focus:ring-2 focus:ring-purple-500/50 focus:border-purple-500 focus:bg-black/50 transition-all outline-none font-medium text-white placeholder:text-slate-600 text-sm shadow-inner">
                           @error('customer_name') 
                           <span class="text-red-400 text-xs mt-2 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                            </svg>
                            {{ $message }}
                        </span> 
                        @enderror
                </div>
                
                {{-- Pilihan Meja --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wide ml-1">
                        Pilih Nomor Meja
                    </label>
                    
                    <div class="grid grid-cols-5 gap-3">
                        @for ($i = 1; $i <= 15; $i++)
                            <button type="button" 
                                wire:click="$set('table_number', {{ $i }})"
                                class="relative h-12 rounded-xl font-bold text-sm shadow-sm transition-all duration-300 border
                                {{ $table_number == $i 
                                    ? 'bg-gradient-to-br from-purple-600 to-pink-600 border-transparent text-white shadow-[0_0_15px_rgba(168,85,247,0.4)] scale-105' 
                                    : 'bg-white/5 border-white/10 text-slate-400 hover:bg-white/10 hover:text-white hover:border-white/20' 
                                }}">
                                
                                {{ $i }}

                                @if($table_number == $i)
                                    <div class="absolute -top-1.5 -right-1.5 bg-white text-purple-600 rounded-full p-0.5 shadow-sm border border-purple-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-2.5 w-2.5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                @endif
                            </button>
                        @endfor
                    </div>

                    @error('table_number') 
                        <div class="flex items-center gap-2 text-red-400 bg-red-500/10 border border-red-500/20 p-3 rounded-lg mt-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-xs font-bold">{{ $message }}</span>
                        </div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- 4. METODE PEMBAYARAN --}}
        <div class="bg-white/5 backdrop-blur-md p-5 rounded-3xl border border-white/10 shadow-xl">
            <h2 class="text-sm font-bold text-slate-300 mb-5 flex items-center gap-2 uppercase tracking-wider">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-purple-400" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                    <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd" />
                </svg>
                Metode Pembayaran
            </h2>

            <div class="grid grid-cols-2 gap-4">
                {{-- Opsi CASH --}}
                <label class="relative border rounded-2xl p-4 flex flex-col items-center justify-center gap-3 cursor-pointer transition-all duration-300 group
                    {{ $payment_method == 'cash' 
                        ? 'border-purple-500 bg-purple-600/10 shadow-[0_0_15px_rgba(168,85,247,0.15)]' 
                        : 'border-white/10 bg-white/5 hover:border-white/20 hover:bg-white/10' }}">
                    
                    <input type="radio" wire:model.live="payment_method" value="cash" class="hidden">
                    
                    {{-- Icon Cash --}}
                    <div class="w-12 h-12 rounded-full flex items-center justify-center transition-colors {{ $payment_method == 'cash' ? 'bg-gradient-to-br from-purple-500 to-pink-500 text-white shadow-lg' : 'bg-white/10 text-slate-500 group-hover:text-slate-300' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="font-bold text-sm {{ $payment_method == 'cash' ? 'text-white' : 'text-slate-400 group-hover:text-slate-200' }}">Tunai (Kasir)</span>
                    
                    @if($payment_method == 'cash')
                        <div class="absolute top-3 right-3 text-purple-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        </div>
                    @endif
                </label>

                {{-- Opsi ONLINE --}}
                <label class="relative border rounded-2xl p-4 flex flex-col items-center justify-center gap-3 cursor-pointer transition-all duration-300 group
                    {{ $payment_method == 'online' 
                        ? 'border-purple-500 bg-purple-600/10 shadow-[0_0_15px_rgba(168,85,247,0.15)]' 
                        : 'border-white/10 bg-white/5 hover:border-white/20 hover:bg-white/10' }}">
                    
                    <input type="radio" wire:model.live="payment_method" value="online" class="hidden">
                    
                    {{-- Icon QRIS --}}
                    <div class="w-12 h-12 rounded-full flex items-center justify-center transition-colors {{ $payment_method == 'online' ? 'bg-gradient-to-br from-purple-500 to-pink-500 text-white shadow-lg' : 'bg-white/10 text-slate-500 group-hover:text-slate-300' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4h2v-4zM6 19h2v-4H6v4zm8-11h2v2h-2V8zm-8 0h2v2H6V8zm0 10h12M6 6h12" />
                        </svg>
                    </div>
                    <span class="font-bold text-sm {{ $payment_method == 'online' ? 'text-white' : 'text-slate-400 group-hover:text-slate-200' }}">QRIS / E-Wallet</span>

                    @if($payment_method == 'online')
                        <div class="absolute top-3 right-3 text-purple-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                        </div>
                    @endif
                </label>
            </div>
        </div>

    </div>

    {{-- 5. FIXED BOTTOM BAR --}}
    <div class="fixed bottom-0 left-0 right-0 bg-black/80 backdrop-blur-xl border-t border-white/10 p-4 pb-6 z-50">
        <div class="max-w-2xl mx-auto flex items-center justify-between gap-4">
            
            <div class="flex flex-col">
                <span class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Total Pembayaran</span>
                <span class="text-2xl font-bold text-white">
                    Rp {{ number_format($this->getTotalPrice(), 0, ',', '.') }}
                </span>
            </div>

            <button wire:click="process" 
                    wire:loading.attr="disabled"
                    class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-8 py-3.5 rounded-xl font-bold shadow-[0_0_20px_rgba(168,85,247,0.4)] hover:shadow-[0_0_30px_rgba(168,85,247,0.6)] active:scale-95 transition-all flex items-center gap-2 disabled:opacity-70 disabled:cursor-not-allowed min-w-[170px] justify-center group border border-white/10">
                
                {{-- Text Normal --}}
                <span wire:loading.remove class="flex items-center gap-2">
                    Bayar Sekarang 
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                </span>

                {{-- Loading State --}}
                <div wire:loading class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Memproses...</span>
                </div>
            </button>

        </div>
    </div>

    {{-- 6. SCRIPT MIDTRANS --}}
    {{-- WAJIB: Gunakan config() agar tidak error saat cache config aktif --}}
    {{-- <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script> --}}

{{-- GANTI TOTAL BAGIAN SCRIPT ANDA DENGAN INI --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>

<script>
    // Flag global agar status terjaga walau ganti komponen livewire
    window.isTransactionOpen = false;

    document.addEventListener('livewire:initialized', () => {
        
        // Hapus listener lama jika ada (mencegah duplikat saat navigasi)
        // Livewire 3 tidak punya .off, jadi kita akali dengan variable flag di bawah
        
        if (window.midtransListenerActive) return; // Jika sudah aktif, stop.
        window.midtransListenerActive = true;

        Livewire.on('snap-token-generated', (event) => {
            
            // 1. CEK STATUS: Jika sedang proses bayar, stop.
            if (window.isTransactionOpen) {
                console.log("⚠️ Popup sudah terbuka, mengabaikan request ganda.");
                return;
            }

            // Normalisasi data event
            let data = Array.isArray(event) ? event[0] : event;
            if (!data && event.detail) data = event.detail;

            const token = data.token;
            const orderId = data.orderId;

            if (!token) { alert("Token Error."); return; }

            // 2. KUNCI PINTU
            window.isTransactionOpen = true;

            try {
                window.snap.pay(token, {
                    onSuccess: function(result) {
                        window.isTransactionOpen = false;
                        window.location.href = "/order/success/" + orderId;
                    },
                    onPending: function(result) {
                        window.isTransactionOpen = false;
                        window.location.href = "/order/success/" + orderId;
                    },
                    onError: function(result) {
                        console.error('Error:', result);
                        window.isTransactionOpen = false;
                        alert("Pembayaran Gagal.");
                    },
                    onClose: function() {
                        console.log('Popup closed');
                        window.isTransactionOpen = false; // Buka kunci saat ditutup
                    }
                });
            } catch (error) {
                // 3. TANGKAP ERROR "PopupInView"
                // Jika errornya karena popup sudah buka, kita abaikan saja (jangan alert)
                if (error.message.includes("PopupInView")) {
                    console.warn("Midtrans Warning: Popup sudah terbuka (Ignored).");
                } else {
                    console.error("Midtrans Error:", error);
                    alert("Terjadi kesalahan sistem pembayaran.");
                }
                // Tetap biarkan kunci true agar user menutup popup manual
            }
        });
    });
</script>
</div>