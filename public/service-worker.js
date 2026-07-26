/**
 * Service Worker
 * Handles caching and offline functionality
 */

const CACHE_NAME = 'atu-portal-v1';
const STATIC_ASSETS = [
    '/atu-student-portal/',
    '/atu-student-portal/login',
    '/atu-student-portal/assets/css/style.css',
    '/atu-student-portal/assets/js/app.js',
    '/atu-student-portal/assets/js/idb.js',
    '/atu-student-portal/assets/js/offline-sync.js',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'
];

/**
 * Install event - cache static assets
 */
self.addEventListener('install', (event) => {
    console.log('Service Worker installing...');
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            console.log('Caching static assets');
            return cache.addAll(STATIC_ASSETS).catch((error) => {
                console.error('Error caching assets:', error);
            });
        })
    );
    self.skipWaiting();
});

/**
 * Activate event - clean up old caches
 */
self.addEventListener('activate', (event) => {
    console.log('Service Worker activating...');
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames
                    .filter((cacheName) => cacheName !== CACHE_NAME)
                    .map((cacheName) => {
                        console.log('Deleting old cache:', cacheName);
                        return caches.delete(cacheName);
                    })
            );
        })
    );
    self.clients.claim();
});

/**
 * Fetch event - serve from cache, fallback to network
 */
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Skip cross-origin requests
    if (url.origin !== location.origin) {
        return;
    }

    // Handle API requests differently
    if (url.pathname.includes('/api/')) {
        event.respondWith(networkFirst(request));
    } else {
        // Handle document and asset requests
        event.respondWith(cacheFirst(request));
    }
});

/**
 * Cache first strategy
 */
async function cacheFirst(request) {
    const cached = await caches.match(request);
    if (cached) {
        return cached;
    }

    try {
        const response = await fetch(request);
        if (response.ok) {
            const cache = await caches.open(CACHE_NAME);
            cache.put(request, response.clone());
        }
        return response;
    } catch (error) {
        console.error('Fetch failed:', error);
        return caches.match('/atu-student-portal/offline.html');
    }
}

/**
 * Network first strategy
 */
async function networkFirst(request) {
    try {
        const response = await fetch(request);
        if (response.ok) {
            const cache = await caches.open(CACHE_NAME);
            cache.put(request, response.clone());
        }
        return response;
    } catch (error) {
        console.error('Network request failed:', error);
        const cached = await caches.match(request);
        if (cached) {
            return cached;
        }
        
        // Return offline response for API requests
        return new Response(
            JSON.stringify({ error: 'Offline - data may be from cache' }),
            { headers: { 'Content-Type': 'application/json' } }
        );
    }
}

/**
 * Background sync for pending changes
 */
self.addEventListener('sync', (event) => {
    console.log('Background sync triggered');
    if (event.tag === 'sync-pending') {
        event.waitUntil(
            self.clients.matchAll().then((clients) => {
                clients.forEach((client) => {
                    client.postMessage({ type: 'SYNC_PENDING' });
                });
            })
        );
    }
});

/**
 * Push notifications
 */
self.addEventListener('push', (event) => {
    console.log('Push notification received');
    const data = event.data.json();
    const options = {
        body: data.body,
        icon: '/atu-student-portal/assets/icons/icon-192x192.png',
        badge: '/atu-student-portal/assets/icons/badge-72x72.png',
        tag: 'atu-notification',
        requireInteraction: false
    };

    event.waitUntil(
        self.registration.showNotification(data.title, options)
    );
});

/**
 * Notification click handler
 */
self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    event.waitUntil(
        clients.matchAll().then((clients) => {
            for (let i = 0; i < clients.length; i++) {
                if (clients[i].url === event.notification.tag) {
                    return clients[i].focus();
                }
            }
            if (clients.openWindow) {
                return clients.openWindow(event.notification.tag);
            }
        })
    );
});
