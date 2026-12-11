{{--
    Chrome push notifications (desktop + Android): registers /sw.js, shows a soft opt-in card,
    and only then asks Chrome for permission (Chrome blocks or quiets prompts that are not
    started by a click). Included at the end of layout.blade.php.

    Hidden when: VAPID_PUBLIC_KEY is not set, the browser has no Push API, permission is
    already granted/denied, or the visitor chose "Not now" in the last 7 days.
    Page scripts can call window.WwwPush.enable() from their own button, or WwwPush.disable().
--}}
@php($vapid = config('webpush.public_key'))
@if($vapid)
<div id="push-card" class="push-card glass-card" role="dialog" aria-live="polite" aria-labelledby="push-title" hidden>
    <div class="push-card__icon lv-tile lv-tone-accent">
        <x-live-icon name="bell" size="22" stroke="2" />
    </div>
    <div class="push-card__text">
        <p id="push-title" class="push-card__title">Turn on notifications</p>
        <p class="push-card__sub">Get Wwwebtech updates in Chrome on this device.</p>
    </div>
    <div class="push-card__actions">
        <button type="button" class="btn-solid-cyan px-4 py-2 text-sm" id="push-allow">Allow</button>
        <button type="button" class="btn-cyan px-4 py-2 text-sm" id="push-later">Not now</button>
    </div>
</div>

{{-- Desktop Chrome only: the companion extension keeps notifications coming after Chrome is closed --}}
@if(config('webpush.extension.url'))
<div id="push-helper-card" class="push-card glass-card" role="dialog" aria-live="polite" aria-labelledby="push-helper-title" hidden>
    <div class="push-card__icon lv-tile lv-tone-accent">
        <x-live-icon name="bell" size="22" stroke="2" />
    </div>
    <div class="push-card__text">
        <p id="push-helper-title" class="push-card__title">Get alerts even when Chrome is closed</p>
        <p class="push-card__sub">Add the free Wwwebtech Notifier to Chrome. It keeps Chrome ready in the background, like a messaging app.</p>
    </div>
    <div class="push-card__actions">
        <a class="btn-solid-cyan px-4 py-2 text-sm" id="push-helper-add" href="{{ config('webpush.extension.url') }}" target="_blank" rel="noopener">Add to Chrome</a>
        <button type="button" class="btn-cyan px-4 py-2 text-sm" id="push-helper-later">Not now</button>
    </div>
</div>
@endif

<style>
    .push-card {
        position: fixed; z-index: 9990; right: 20px; bottom: 20px; width: min(420px, calc(100vw - 32px));
        display: grid; grid-template-columns: auto 1fr; gap: 12px 14px; align-items: center;
        padding: 16px 18px; border-radius: 20px;
        background: var(--card-surface); border: 1px solid var(--card-border);
        box-shadow: var(--card-shadow), 0 24px 60px rgba(0,0,0,0.18);
        animation: lvpopsoft .45s var(--ease-pop, ease) both;
    }
    .push-card[hidden] { display: none; }
    .push-card__icon { width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; }
    .push-card__title { font-weight: 650; font-size: 15px; color: var(--ink); }
    .push-card__sub { font-size: 13px; color: var(--ink2); margin-top: 2px; }
    .push-card__actions { grid-column: 1 / -1; display: flex; gap: 10px; justify-content: flex-end; }
    @media (max-width: 480px) {
        .push-card { right: 16px; left: 16px; bottom: 16px; width: auto; }
        .push-card__actions > * { flex: 1; }
    }
</style>

<script>
(function () {
    var VAPID = @json($vapid);
    var SUBSCRIBE_URL = @json(route('push.subscribe'));
    var UNSUBSCRIBE_URL = @json(route('push.unsubscribe'));
    var SNOOZE_KEY = 'www-push-snooze-until';
    var SNOOZE_DAYS = 7;
    var EXT_ID = @json(config('webpush.extension.id'));
    var EXT_URL = @json(config('webpush.extension.url'));
    var HELPER_SNOOZE_KEY = 'www-push-helper-snooze-until';

    var supported = 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window && window.isSecureContext;
    var card = document.getElementById('push-card');

    function csrf() {
        var m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.content : '';
    }

    function keyBytes(b64) {
        var pad = '='.repeat((4 - b64.length % 4) % 4);
        var raw = atob((b64 + pad).replace(/-/g, '+').replace(/_/g, '/'));
        var out = new Uint8Array(raw.length);
        for (var i = 0; i < raw.length; i++) out[i] = raw.charCodeAt(i);
        return out;
    }

    // Laravel refreshes the XSRF-TOKEN cookie on every response, so it stays valid even when the
    // session token changed after this page loaded (for example an admin login in another tab).
    function xsrfCookie() {
        var m = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
        return m ? decodeURIComponent(m[1]) : '';
    }

    function post(url, body) {
        var headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
        var xsrf = xsrfCookie();
        if (xsrf) headers['X-XSRF-TOKEN'] = xsrf; else headers['X-CSRF-TOKEN'] = csrf();
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: headers,
            body: JSON.stringify(body)
        }).then(function (r) {
            if (!r.ok) throw new Error('Push subscription was not saved (HTTP ' + r.status + ').');
            return r;
        });
    }

    // Is the Wwwebtech Notifier extension installed? (It lists this site in externally_connectable.)
    var helperCheck = null;
    function helperInstalled() {
        if (helperCheck) return helperCheck;
        helperCheck = new Promise(function (resolve) {
            try {
                if (!EXT_ID || !window.chrome || !chrome.runtime || !chrome.runtime.sendMessage) return resolve(false);
                var done = false, finish = function (v) { if (!done) { done = true; resolve(v); } };
                chrome.runtime.sendMessage(EXT_ID, { type: 'wwwebtech-ping' }, function (r) {
                    void chrome.runtime.lastError; // "Could not establish connection" when it is not installed
                    finish(!!(r && r.ok));
                });
                setTimeout(function () { finish(false); }, 1500);
            } catch (e) { resolve(false); }
        });
        return helperCheck;
    }

    function save(sub) {
        var json = sub.toJSON();
        var enc = (PushManager.supportedContentEncodings || ['aes128gcm'])[0];
        return helperInstalled().then(function (helper) {
            return post(SUBSCRIBE_URL, {
                endpoint: json.endpoint, keys: json.keys, contentEncoding: enc,
                mobile: isMobile(), installed: isInstalled(), background: helper
            });
        });
    }

    function isMobile() {
        if (navigator.userAgentData && typeof navigator.userAgentData.mobile === 'boolean') return navigator.userAgentData.mobile;
        return /Android|iPhone|iPad|iPod|Mobi/i.test(navigator.userAgent);
    }

    // Opened from a Chrome shortcut / installed app (its own window) rather than a normal tab
    function isInstalled() {
        return ['standalone', 'minimal-ui', 'fullscreen', 'window-controls-overlay'].some(function (m) {
            return window.matchMedia('(display-mode: ' + m + ')').matches;
        }) || navigator.standalone === true;
    }

    // pushManager.subscribe() needs an ACTIVE worker; on a first visit register() resolves while the
    // worker is still installing, so wait for navigator.serviceWorker.ready.
    var registration = supported
        ? navigator.serviceWorker.register('/sw.js', { scope: '/' }).then(function () { return navigator.serviceWorker.ready; })
        : Promise.reject(new Error('unsupported'));
    registration.catch(function () {});

    function subscribe() {
        return registration.then(function (reg) {
            return reg.pushManager.getSubscription().then(function (existing) {
                // A subscription made with another key (keys were rotated) must be replaced
                if (existing && existing.options && existing.options.applicationServerKey) {
                    var a = new Uint8Array(existing.options.applicationServerKey), b = keyBytes(VAPID);
                    var same = a.length === b.length && a.every(function (v, i) { return v === b[i]; });
                    if (same) return existing;
                    return existing.unsubscribe().then(function () { return null; });
                }
                return existing;
            }).then(function (existing) {
                return existing || reg.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: keyBytes(VAPID) });
            });
        }).then(function (sub) {
            return save(sub).then(function () { return sub; });
        });
    }

    function hideCard() { if (card) card.hidden = true; }

    // Desktop Chrome stops receiving when fully closed; offer the companion extension once notifications are on
    function offerHelper(helper) {
        var hc = document.getElementById('push-helper-card');
        var isChrome = !!(navigator.userAgentData && navigator.userAgentData.brands &&
            navigator.userAgentData.brands.some(function (b) { return b.brand === 'Google Chrome'; }));
        if (!hc || helper || !EXT_URL || isMobile() || !isChrome) return;
        var until = 0;
        try { until = parseInt(localStorage.getItem(HELPER_SNOOZE_KEY) || '0', 10); } catch (e) {}
        if (Date.now() < until) return;
        var later = function () {
            try { localStorage.setItem(HELPER_SNOOZE_KEY, String(Date.now() + 14 * 864e5)); } catch (e) {}
            hc.hidden = true;
        };
        document.getElementById('push-helper-later').addEventListener('click', later);
        document.getElementById('push-helper-add').addEventListener('click', function () { setTimeout(function () { hc.hidden = true; }, 300); });
        setTimeout(function () { hc.hidden = false; }, 6000);
    }

    window.WwwPush = {
        supported: supported,
        permission: function () { return supported ? Notification.permission : 'unsupported'; },
        enable: function () {
            if (!supported) return Promise.reject(new Error('Push notifications are not supported in this browser.'));
            return Notification.requestPermission().then(function (p) {
                hideCard();
                if (p !== 'granted') throw new Error('Notifications were not allowed.');
                return subscribe().then(function (sub) {
                    helperInstalled().then(offerHelper);
                    return sub;
                });
            });
        },
        disable: function () {
            if (!supported) return Promise.resolve();
            return registration.then(function (reg) { return reg.pushManager.getSubscription(); }).then(function (sub) {
                if (!sub) return;
                var endpoint = sub.endpoint;
                return sub.unsubscribe().then(function () { return post(UNSUBSCRIBE_URL, { endpoint: endpoint }); });
            });
        }
    };

    if (!supported) return;

    // Already allowed: keep the server copy fresh once per browser session
    if (Notification.permission === 'granted') {
        helperInstalled().then(function (helper) {
            // Separate key per window type and extension state, so opening the Chrome shortcut, or
            // adding/removing the Notifier extension, is reported again
            var syncKey = 'www-push-synced-' + (isInstalled() ? 'app' : 'tab') + (helper ? '-bg' : '');
            if (!sessionStorage.getItem(syncKey)) {
                subscribe().then(function () { sessionStorage.setItem(syncKey, '1'); }).catch(function (e) { console.warn('[push]', e); });
            }
            offerHelper(helper);
        });
        return;
    }
    if (Notification.permission === 'denied' || !card) return;

    var snooze = 0;
    try { snooze = parseInt(localStorage.getItem(SNOOZE_KEY) || '0', 10); } catch (e) {}
    if (Date.now() < snooze) return;

    document.getElementById('push-allow').addEventListener('click', function () {
        window.WwwPush.enable().catch(function (e) { console.warn('[push]', e); });
    });
    document.getElementById('push-later').addEventListener('click', function () {
        try { localStorage.setItem(SNOOZE_KEY, String(Date.now() + SNOOZE_DAYS * 864e5)); } catch (e) {}
        hideCard();
    });

    // Show after a short delay, and never on top of the location prompt
    var geo = document.getElementById('geo-modal');
    var waited = 0;
    (function showWhenFree() {
        var geoOpen = geo && geo.style.display !== 'none';
        if (waited >= 4000 && !geoOpen) { card.hidden = false; return; }
        waited += 500;
        setTimeout(showWhenFree, 500);
    })();
})();
</script>
@endif
