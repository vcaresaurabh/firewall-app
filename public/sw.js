/*
 * Wwwebtech Firewall service worker: shows Chrome push notifications (desktop and Android).
 * Served from the site root so its scope covers the whole app.
 * Payload (JSON): { title, body, url, tag, icon, badge }
 */

self.addEventListener('install', function () {
    self.skipWaiting();
});

self.addEventListener('activate', function (event) {
    event.waitUntil(self.clients.claim());
});

self.addEventListener('push', function (event) {
    var data = {};
    if (event.data) {
        try { data = event.data.json(); } catch (e) { data = { body: event.data.text() }; }
    }

    var title = data.title || 'Wwwebtech Firewall';
    var options = {
        body: data.body || '',
        icon: data.icon || '/images/push/icon-192.png',
        badge: data.badge || '/images/push/badge-72.png',
        data: { url: data.url || '/' },
        renotify: !!data.tag
    };
    if (data.tag) options.tag = data.tag;

    event.waitUntil(self.registration.showNotification(title, options));
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    // Only open pages on this site
    var target = new URL(event.notification.data && event.notification.data.url || '/', self.location.origin);
    if (target.origin !== self.location.origin) target = new URL('/', self.location.origin);

    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (list) {
            for (var i = 0; i < list.length; i++) {
                var c = list[i];
                if (new URL(c.url).origin === self.location.origin && 'focus' in c) {
                    return c.focus().then(function (w) { return w && 'navigate' in w ? w.navigate(target.href) : w; });
                }
            }
            return self.clients.openWindow(target.href);
        })
    );
});

// Chrome rotated the subscription: tell the server about the new one
self.addEventListener('pushsubscriptionchange', function (event) {
    var old = event.oldSubscription;
    var key = old && old.options && old.options.applicationServerKey;
    if (!key) return;
    event.waitUntil(
        self.registration.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: key })
            .then(function (sub) {
                return fetch('/push/resubscribe', {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ old: old.endpoint, sub: sub.toJSON() })
                });
            })
            .catch(function () {})
    );
});
