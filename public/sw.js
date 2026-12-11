/*
 * Home Network Firewall service worker: shows Chrome push notifications (desktop and Android).
 * Served from the site root so its scope covers the whole app.
 *
 * Chrome starts this worker by itself when a push arrives, even when no tab of the site is open
 * (and, on Android, even when Chrome is closed). It then reports back to the server:
 *   POST /push/receipt {m: message id, e: this browser's endpoint, t: "delivered" | "clicked"}
 *
 * Payload (JSON): { id, title, body, url, icon, badge, image, tag, requireInteraction, silent,
 *                   actions: [{action, title, url}], ts }
 */

self.addEventListener('install', function () {
    self.skipWaiting();
});

self.addEventListener('activate', function (event) {
    event.waitUntil(self.clients.claim());
});

function receipt(id, type) {
    if (!id) return Promise.resolve();
    return self.registration.pushManager.getSubscription().then(function (sub) {
        if (!sub) return;
        return fetch('/push/receipt', {
            method: 'POST',
            credentials: 'omit',
            keepalive: true,
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({ m: id, e: sub.endpoint, t: type })
        });
    }).catch(function () {});
}

self.addEventListener('push', function (event) {
    var data = {};
    if (event.data) {
        try { data = event.data.json(); } catch (e) { data = { body: event.data.text() }; }
    }

    var title = data.title || 'Home Network Firewall';
    var actions = Array.isArray(data.actions) ? data.actions.slice(0, 2) : [];
    var options = {
        body: data.body || '',
        icon: data.icon || '/images/push/icon-192.png',
        badge: data.badge || '/images/push/badge-72.png',
        data: { id: data.id || null, url: data.url || '/', actions: actions },
        requireInteraction: !!data.requireInteraction,
        silent: !!data.silent,
        timestamp: data.ts || Date.now()
    };
    if (data.image) options.image = data.image;
    if (data.tag) { options.tag = data.tag; options.renotify = true; }
    if (actions.length) {
        options.actions = actions.map(function (a) { return { action: a.action, title: a.title }; });
    }

    event.waitUntil(
        self.registration.showNotification(title, options).then(function () {
            return receipt(data.id, 'delivered');
        })
    );
});

function openUrl(url) {
    // Pages on this site open in an existing tab when possible; https links open in a new window
    var target;
    try { target = new URL(url || '/', self.location.origin); } catch (e) { target = new URL('/', self.location.origin); }
    if (target.protocol !== 'https:' && target.origin !== self.location.origin) target = new URL('/', self.location.origin);

    return self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (list) {
        if (target.origin === self.location.origin) {
            for (var i = 0; i < list.length; i++) {
                var c = list[i];
                if (new URL(c.url).origin === self.location.origin && 'focus' in c) {
                    return c.focus().then(function (w) { return w && 'navigate' in w ? w.navigate(target.href) : w; });
                }
            }
        }
        return self.clients.openWindow(target.href);
    });
}

self.addEventListener('notificationclick', function (event) {
    event.notification.close();

    var d = event.notification.data || {};
    var url = d.url || '/';
    if (event.action && Array.isArray(d.actions)) {
        for (var i = 0; i < d.actions.length; i++) {
            if (d.actions[i].action === event.action) { url = d.actions[i].url || url; break; }
        }
    }

    event.waitUntil(Promise.all([openUrl(url), receipt(d.id, 'clicked')]));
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
