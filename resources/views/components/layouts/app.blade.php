<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    
    {{-- Viewport Settings --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Cafe Racer') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    
    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Scripts & Styles --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    
    {{-- PWA Manifest --}}
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">
    <meta name="theme-color" content="#0f172a"> 
    
    {{-- 1. GSAP (WAJIB ADA untuk animasi Home yang baru) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    {{-- 2. Midtrans Snap.js (Gunakan config() agar aman dari cache) --}}
    <script type="text/javascript"
        src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('services.midtrans.client_key') }}">
    </script>
</head>

<body class="bg-gray-950 text-slate-200 antialiased min-h-screen flex flex-col font-[Poppins]">

    <main class="flex-grow">
        {{ $slot }}
    </main>

    {{-- 3. Script PWA Service Worker (Agar bisa di-install) --}}
    <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('/sw.js')
                .then(function() { console.log('PWA Service Worker Registered'); });
        }
    </script>

    {{-- Script Listener Midtrans --}}
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.on('snap-token-generated', (event) => {
                const token = event.token; 
                const orderId = event.orderId;
                
                window.snap.pay(token, {
                    onSuccess: function(result){
                        window.location.href = "/order/success/" + orderId;
                    },
                    onPending: function(result){
                        window.location.href = "/order/success/" + orderId;
                    },
                    onError: function(result){
                        alert("Pembayaran gagal!");
                    },
                    onClose: function(){
                        console.log('Popup ditutup tanpa bayar');
                    }
                });
            });
        });
    </script>

    @livewireScripts
</body>
</html>