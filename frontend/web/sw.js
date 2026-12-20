'use strict';

// Increment when changing the offline page or icons. Never cache dynamic HTML.
const CACHE_PREFIX = 'kavkazlions-pwa-';
const CACHE_NAME = CACHE_PREFIX + 'v1';
const OFFLINE_URL = '/pwa/offline.html';
const FILES = [OFFLINE_URL, '/pwa/icon-192.png', '/pwa/icon-512.png', '/pwa/icon-maskable-512.png'];

self.addEventListener('install', event => {
    event.waitUntil(caches.open(CACHE_NAME).then(cache => cache.addAll(FILES)));
});

self.addEventListener('activate', event => {
    event.waitUntil(caches.keys().then(keys => Promise.all(
        keys.filter(key => key.startsWith(CACHE_PREFIX) && key !== CACHE_NAME)
            .map(key => caches.delete(key))
    )).then(() => self.clients.claim()));
});

self.addEventListener('fetch', event => {
    const request = event.request;
    const url = new URL(request.url);
    if (request.method !== 'GET' || url.origin !== self.location.origin) return;
    // Leave administration, API and direct application paths to the network.
    if (/^\/(admin|api|backend|frontend)(\/|$)/.test(url.pathname)) return;
    if (request.mode === 'navigate') {
        event.respondWith(fetch(request).catch(() => caches.match(OFFLINE_URL)));
    } else if (FILES.includes(url.pathname) && !url.search) {
        event.respondWith(caches.match(request).then(cached => cached || fetch(request)));
    }
});