// sw.js
const CACHE_NAME = 'quickbill-ugx-cache-v1';
const urlsToCache = [
    '/',
    '/index.html',
    '/css/styles.css',
    '/js/app.js',
    '/js/auth.js',
    '/js/db.js',
    '/js/ui.js',
    '/manifest.json',
    // Add any icons or images used by default here
    // e.g., '/images/icon-192x192.png',
];

// Install a service worker
self.addEventListener('install', event => {
    console.log('Service Worker: Installing...');
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                console.log('Service Worker: Caching app shell');
                return cache.addAll(urlsToCache);
            })
            .then(() => {
                console.log('Service Worker: Installation complete');
                return self.skipWaiting(); // Force the waiting service worker to become the active service worker.
            })
            .catch(error => {
                console.error('Service Worker: Installation failed', error);
            })
    );
});

// Activate the service worker
self.addEventListener('activate', event => {
    console.log('Service Worker: Activating...');
    // Remove old caches
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cache => {
                    if (cache !== CACHE_NAME) {
                        console.log('Service Worker: Clearing old cache', cache);
                        return caches.delete(cache);
                    }
                })
            );
        }).then(() => {
            console.log('Service Worker: Activation complete, now controlling client.');
            return self.clients.claim(); // Become the controller for all clients within its scope.
        })
    );
});

// Fetch resources
self.addEventListener('fetch', event => {
    // We only want to cache GET requests.
    if (event.request.method !== 'GET') {
        return;
    }

    // For navigation requests, try network first, then cache (NetworkFallingBackToCache).
    // This ensures users get the latest HTML if online, but can still access if offline.
    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request)
                .then(response => {
                    // Check if we received a valid response
                    if (!response || response.status !== 200 || response.type !== 'basic') {
                        // If network fails or returns an error, fall back to cache
                        return caches.match(event.request);
                    }

                    // IMPORTANT: Clone the response. A response is a stream
                    // and because we want the browser to consume the response
                    // as well as the cache consuming the response, we need
                    // to clone it so we have two streams.
                    const responseToCache = response.clone();

                    caches.open(CACHE_NAME)
                        .then(cache => {
                            cache.put(event.request, responseToCache);
                        });

                    return response;
                })
                .catch(() => {
                    // Network request failed, try to get it from the cache.
                    return caches.match(event.request);
                })
        );
    } else {
        // For non-navigation requests (CSS, JS, images), use CacheFirst strategy.
        event.respondWith(
            caches.match(event.request)
                .then(response => {
                    // Cache hit - return response
                    if (response) {
                        return response;
                    }

                    // Not in cache - fetch from network, then cache it.
                    return fetch(event.request).then(
                        networkResponse => {
                            // Check if we received a valid response
                            if(!networkResponse || networkResponse.status !== 200) { // Don't cache non-200 responses for assets
                                return networkResponse;
                            }

                            const responseToCache = networkResponse.clone();
                            caches.open(CACHE_NAME)
                                .then(cache => {
                                    cache.put(event.request, responseToCache);
                                });
                            return networkResponse;
                        }
                    ).catch(error => {
                        console.error('Service Worker: Fetching failed for:', event.request.url, error);
                        // You could return a custom offline page/image for specific asset types if needed
                    });
                })
        );
    }
});
