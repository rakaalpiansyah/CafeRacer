self.addEventListener('install', function(event) {
    console.log('Service Worker installed');
});

self.addEventListener('fetch', function(event) {
    // Kosongkan dulu logic offline agar tidak ribet cache-nya
});