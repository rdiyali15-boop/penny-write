// Service Worker for Penny Write - Caching and Offline Functionality

const CACHE_NAME = 'penny-write-v2';
const OFFLINE_URL = '/offline.html';

// Convert relative URLs to absolute URLs for service worker
const getAbsoluteUrl = (url) => {
  // If the URL is already absolute, return it
  try {
    new URL(url);
    return url;
  } catch (e) {
    // If not, create a URL relative to the current origin
    return new URL(url, self.location.origin).href;
  }
};

const PRECACHE_URLS = [
  '/',
  '/index.html',
  '/styles.css',
  '/script.js',
  '/js/security.js',
  '/js/deposit.js',
  '/logo.jpg',
  '/images/cashapp.jpg',
  '/images/chimw.jpg',
  '/image/firekirin.jpg',
  '/image/gamevault.png',
  '/image/juwa.jpg',
  '/image/mikyways.webp',
  '/image/mrallinone.jpeg',
  '/image/orionstar.jpeg',
  '/image/pandamaster.png',
  '/image/riversweep.jpg'
];

// Install event - cache static assets
self.addEventListener('install', event => {
  // Skip waiting to activate the new service worker immediately
  self.skipWaiting();
  
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => {
        console.log('Opened cache');
        // Convert all URLs to absolute URLs before caching
        return cache.addAll(PRECACHE_URLS.map(url => getAbsoluteUrl(url)));
      })
  );
});

// Activate event - clean up old caches
self.addEventListener('activate', event => {
  const cacheWhitelist = [CACHE_NAME];
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames.map(cacheName => {
          if (!cacheWhitelist.includes(cacheName)) {
            return caches.delete(cacheName);
          }
        })
      );
    })
  );
  self.clients.claim();
});

// Fetch event - serve from cache, falling back to network
self.addEventListener('fetch', event => {
  // Skip non-GET requests
  if (event.request.method !== 'GET') {
    return;
  }

  // Handle HTTP and HTTPS URLs
  const requestUrl = new URL(event.request.url);
  
  // Only handle requests from our domain
  if (requestUrl.origin !== self.location.origin) {
    return;
  }

  event.respondWith(
    caches.match(event.request, { ignoreSearch: true })
      .then(response => {
        // Cache hit - return response
        if (response) {
          return response;
        }

        // Clone the request
        const fetchRequest = event.request.clone();

        return fetch(fetchRequest)
          .then(response => {
            // Check if we received a valid response
            if (!response || response.status !== 200 || response.type !== 'basic') {
              return response;
            }

            // Clone the response
            const responseToCache = response.clone();

            caches.open(CACHE_NAME)
              .then(cache => {
                cache.put(event.request, responseToCache);
              });

            return response;
          })
          .catch(error => {
            console.error('Fetch failed; returning offline page instead.', error);
            // If fetch fails, return offline page for HTML requests
            if (event.request.headers.get('accept').includes('text/html')) {
              return caches.match(OFFLINE_URL);
            }
            throw error;
          });
      })
  );
});

// Listen for messages from the page
self.addEventListener('message', event => {
  if (event.data && event.data.type === 'SKIP_WAITING') {
    self.skipWaiting();
  }
});
