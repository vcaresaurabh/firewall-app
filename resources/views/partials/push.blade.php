{{--
    Chrome push notifications (desktop + Android) and the "Set up alerts" card.

    Steps the card walks through (only the ones still needed are shown):
      1. Allow notifications (Chrome's permission prompt opens only on a click; Chrome quiets prompts that don't)
      2. Desktop Chrome only: add the Network Firewall Notifier extension, which keeps notifications coming after
         Chrome is closed (config/webpush.php extension.offer: "store" = Add to Chrome, "manual" = download + steps)
      3. "All set", detected automatically (the extension answers a ping from this page)

    Opens by itself only on the first visit in a browser (then never again, finished or not), when
    something is left to do. Hidden when VAPID_PUBLIC_KEY is not set, there is no Push API, or notifications are blocked.
    Page scripts can call window.WwwPush.enable() / disable() / openSetup(). Link /dashboard?setup=alerts opens it directly.
--}}
@php
    $vapid = config('webpush.public_key');
    $extOffer = config('webpush.extension.offer');
    $extUrl = config('webpush.extension.url');
    $extMode = $extOffer === 'manual' ? 'manual' : (($extOffer === 'store' && $extUrl) ? 'store' : 'off');
@endphp
@if($vapid)
<div id="push-setup" class="push-card glass-card" role="dialog" aria-live="polite" aria-labelledby="ps-title" hidden>
    <div class="ps-head">
        <div class="push-card__icon lv-tile lv-tone-accent">
            <x-live-icon name="bell" size="22" stroke="2" />
        </div>
        <div class="push-card__text">
            <p id="ps-title" class="push-card__title">Set up Home Network Firewall alerts</p>
            <p class="push-card__sub" id="ps-sub">Two quick steps on this computer.</p>
        </div>
        <button type="button" class="ps-x" id="ps-x" aria-label="Close">×</button>
    </div>

    <ol class="ps-steps">
        <li class="ps-step" data-step="notify">
            <span class="ps-dot" aria-hidden="true"></span>
            <div class="ps-body">
                <p class="ps-name">Allow notifications</p>
                <p class="ps-hint">Click Allow here, then Allow in Chrome's prompt.</p>
                <div class="ps-row"><button type="button" class="btn-solid-cyan px-4 py-2 text-sm" id="ps-allow">Allow</button></div>
            </div>
        </li>

        <li class="ps-step" data-step="helper" hidden>
            <span class="ps-dot" aria-hidden="true"></span>
            <div class="ps-body">
                <p class="ps-name">Keep alerts on when Chrome is closed</p>
                <p class="ps-hint">Add the free <b>Network Firewall Notifier</b> to Chrome. It keeps Chrome ready in the background, like a messaging app.</p>

                @if($extMode === 'store')
                    <div class="ps-row">
                        <a class="btn-solid-cyan px-4 py-2 text-sm" id="ps-add" href="{{ $extUrl }}" target="_blank" rel="noopener">Add to Chrome</a>
                    </div>
                    <p class="ps-small">On the page that opens, click <b>Add to Chrome</b>, then <b>Add extension</b>. Then come back here.</p>
                @elseif($extMode === 'manual')
                    <div class="ps-row">
                        <a class="btn-solid-cyan px-4 py-2 text-sm" id="ps-download" href="{{ route('notifier.download') }}" download>Download Notifier</a>
                    </div>
                    <ol class="ps-how">
                        <li>Open the downloaded <b>network-firewall.zip</b>: right-click → <b>Extract All</b> → <b>Extract</b>.</li>
                        <li>
                            Open Chrome's Extensions page:
                            <button type="button" class="ps-copy-btn" data-copy="chrome://extensions">Copy page address</button>
                            <span class="ps-keys" hidden>Copied. Now press <kbd data-mod>Ctrl</kbd>+<kbd>T</kbd>, then <kbd data-mod>Ctrl</kbd>+<kbd>V</kbd>, then <kbd>Enter</kbd>.</span>
                            Turn on <b>Developer mode</b> (top right).
                        </li>
                        <li>Click <b>Load unpacked</b> and choose the extracted <b>network-firewall</b> folder.</li>
                    </ol>
                @endif
                <p class="ps-wait" id="ps-wait" hidden><span class="ps-spin" aria-hidden="true"></span> Waiting for Chrome… this updates by itself when you come back.</p>
                <p class="ps-small"><button type="button" class="ps-link" id="ps-check">I've added it, check again</button></p>
            </div>
        </li>

        <li class="ps-step" data-step="done" hidden>
            <span class="ps-dot" aria-hidden="true"></span>
            <div class="ps-body">
                <p class="ps-name">All set</p>
                <p class="ps-hint" id="ps-done-text">You'll get Home Network Firewall alerts on this computer.</p>
                <p class="ps-small" id="ps-done-tip" hidden>Tip: keep <b>Continue running background apps when Google Chrome is closed</b> on in Chrome's System settings.
                    <button type="button" class="ps-copy-btn" data-copy="chrome://settings/system">Copy page address</button>
                    <span class="ps-keys" hidden>Copied. Press <kbd data-mod>Ctrl</kbd>+<kbd>T</kbd>, <kbd data-mod>Ctrl</kbd>+<kbd>V</kbd>, <kbd>Enter</kbd>.</span>
                </p>
            </div>
        </li>
    </ol>

    <p class="ps-err" id="ps-err" role="alert" hidden></p>

    <div class="push-card__actions" id="ps-actions">
        <button type="button" class="btn-cyan px-4 py-2 text-sm" id="ps-later">Not now</button>
    </div>
</div>

<style>
    .push-card {
        position: fixed; z-index: 9990; right: 20px; bottom: 20px; width: min(430px, calc(100vw - 32px));
        padding: 16px 18px; border-radius: 20px; max-height: calc(100vh - 40px); overflow: auto;
        background: var(--card-surface); border: 1px solid var(--card-border);
        box-shadow: var(--card-shadow), 0 24px 60px rgba(0,0,0,0.18);
        animation: lvpopsoft .45s var(--ease-pop, ease) both;
    }
    .push-card[hidden] { display: none; }
    .ps-head { display: grid; grid-template-columns: auto 1fr auto; gap: 12px; align-items: center; }
    .push-card__icon { width: 44px; height: 44px; border-radius: 14px; display: flex; align-items: center; justify-content: center; }
    .push-card__title { font-weight: 650; font-size: 15px; color: var(--ink); }
    .push-card__sub { font-size: 13px; color: var(--ink2); margin-top: 2px; }
    .ps-x { align-self: start; width: 28px; height: 28px; border: 0; border-radius: 50%; background: var(--fill); color: var(--ink2); font-size: 18px; line-height: 1; cursor: pointer; }
    .ps-steps { list-style: none; margin: 14px 0 0; padding: 0; display: grid; gap: 4px; }
    .ps-step { display: grid; grid-template-columns: 22px 1fr; gap: 10px; padding: 10px 4px; border-radius: 12px; }
    .ps-step[hidden] { display: none; }
    .ps-dot { width: 22px; height: 22px; border-radius: 50%; border: 2px solid var(--line); margin-top: 1px; position: relative; }
    .ps-step.is-active .ps-dot { border-color: var(--accent); box-shadow: 0 0 0 4px rgb(var(--accent-rgb) / 0.16); }
    .ps-step.is-done .ps-dot { border-color: var(--green-text, #1E9E4A); background: var(--green-text, #1E9E4A); }
    .ps-step.is-done .ps-dot::after { content: ''; position: absolute; left: 6px; top: 2px; width: 5px; height: 10px; border: solid #fff; border-width: 0 2px 2px 0; transform: rotate(45deg); }
    .ps-name { font-weight: 650; font-size: 14px; color: var(--ink); }
    .ps-step:not(.is-active) .ps-hint, .ps-step:not(.is-active) .ps-row, .ps-step:not(.is-active) .ps-how,
    .ps-step:not(.is-active) .ps-small, .ps-step:not(.is-active) .ps-wait { display: none; }
    .ps-step[data-step="done"].is-done .ps-hint, .ps-step[data-step="done"].is-done .ps-small:not([hidden]) { display: block; }
    .ps-step.is-done .ps-name { color: var(--ink2); }
    .ps-step[data-step="done"].is-done .ps-name { color: var(--green-text, #1E9E4A); }
    .ps-hint { font-size: 13px; color: var(--ink2); margin-top: 2px; line-height: 1.45; }
    .ps-row { display: flex; gap: 8px; margin-top: 10px; flex-wrap: wrap; }
    .ps-row a { text-decoration: none; display: inline-flex; align-items: center; }
    .ps-how { list-style: decimal; margin: 10px 0 0 18px; padding: 0; font-size: 13px; color: var(--ink2); line-height: 1.55; }
    .ps-how li { margin-bottom: 4px; }
    .ps-how b, .ps-hint b, .ps-small b { color: var(--ink); }
    .ps-step code { font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 12px; background: var(--fill); padding: 1px 5px; border-radius: 5px; color: var(--ink); }
    .ps-copy-btn { display: inline-flex; align-items: center; gap: 6px; margin: 4px 0; font: inherit; font-size: 12.5px; font-weight: 650; padding: 4px 10px; border-radius: 8px; border: 1px solid rgb(var(--accent-rgb) / 0.35); background: rgb(var(--accent-rgb) / 0.08); color: var(--accent-text); cursor: pointer; }
    .ps-copy-btn.is-copied { border-color: var(--green-text, #1E9E4A); color: var(--green-text, #1E9E4A); background: rgb(var(--green-rgb, 30 158 74) / 0.10); }
    .ps-keys { display: block; margin: 2px 0 4px; padding: 6px 9px; border-radius: 8px; background: var(--fill); color: var(--ink); font-size: 12.5px; }
    .ps-keys[hidden] { display: none; }
    .ps-step kbd { display: inline-block; min-width: 20px; padding: 0 5px; border-radius: 5px; border: 1px solid var(--line); border-bottom-width: 2px; background: var(--card-solid, #fff); font: 600 11.5px/18px ui-monospace, Menlo, Consolas, monospace; text-align: center; color: var(--ink); }
    .ps-small { font-size: 12.5px; color: var(--ink2); margin-top: 8px; line-height: 1.45; }
    .ps-link { font: inherit; border: 0; background: none; padding: 0; color: var(--accent-text); cursor: pointer; text-decoration: underline; text-underline-offset: 2px; }
    .ps-wait { display: flex; align-items: center; gap: 8px; font-size: 12.5px; color: var(--ink2); margin-top: 10px; }
    .ps-wait[hidden] { display: none !important; }
    .ps-spin { width: 14px; height: 14px; border-radius: 50%; border: 2px solid var(--line); border-top-color: var(--accent); animation: ps-spin .8s linear infinite; }
    @keyframes ps-spin { to { transform: rotate(360deg); } }
    .ps-err { margin-top: 10px; padding: 9px 11px; border-radius: 10px; font-size: 12.5px; line-height: 1.45; background: rgb(255 59 48 / 0.08); border: 1px solid rgb(255 59 48 / 0.22); color: var(--red-text, #C4271C); }
    .ps-err[hidden] { display: none; }
    .push-card__actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 8px; }
    @media (max-width: 480px) {
        .push-card { right: 16px; left: 16px; bottom: 16px; width: auto; }
    }
</style>

<script>
(function () {
    var VAPID = @json($vapid);
    var SUBSCRIBE_URL = @json(route('push.subscribe'));
    var UNSUBSCRIBE_URL = @json(route('push.unsubscribe'));
    var EXT_ID = @json(config('webpush.extension.id'));
    var EXT_MODE = @json($extMode);           // store | manual | off
    var SEEN_KEY = 'www-push-setup-seen';        // set the first time the card shows; it never pops up by itself again
    var OLD_SNOOZE_KEY = 'www-push-snooze-until';  // older "Not now": counts as seen
    var RESUME_KEY = 'www-push-setup-resume';

    var supported = 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window && window.isSecureContext;
    var card = document.getElementById('push-setup');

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

    function isMobile() {
        if (navigator.userAgentData && typeof navigator.userAgentData.mobile === 'boolean') return navigator.userAgentData.mobile;
        return /Android|iPhone|iPad|iPod|Mobi/i.test(navigator.userAgent);
    }

    function isDesktopChrome() {
        var brands = navigator.userAgentData && navigator.userAgentData.brands;
        return !isMobile() && !!(brands && brands.some(function (b) { return b.brand === 'Google Chrome'; }));
    }

    // Opened from a Chrome shortcut / installed app (its own window) rather than a normal tab
    function isInstalled() {
        return ['standalone', 'minimal-ui', 'fullscreen', 'window-controls-overlay'].some(function (m) {
            return window.matchMedia('(display-mode: ' + m + ')').matches;
        }) || navigator.standalone === true;
    }

    // ---- Network Firewall Notifier extension (it lists this site in externally_connectable) -------------
    function pingHelper() {
        return new Promise(function (resolve) {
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
    }
    var helperCheck = null;
    function helperInstalled() { return helperCheck || (helperCheck = pingHelper()); }

    // ---- Subscribing --------------------------------------------------------------------------------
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

    // ---- Setup card ---------------------------------------------------------------------------------
    var wantHelper = supported && EXT_MODE !== 'off' && isDesktopChrome();
    var helperFound = false;
    var watching = null;

    // Say why turning notifications on did not work: Chrome otherwise fails silently (quiet prompt in the
    // address bar, blocked site, incognito window, server refused), and the card would just sit there.
    var BLOCKED_TEXT = 'Chrome is blocking notifications for this site. Click the icon at the left of the address bar, set Notifications to Allow, then reload this page.';
    function showError(text) {
        var el = document.getElementById('ps-err');
        if (!el) return;
        el.textContent = text || '';
        el.hidden = !text;
    }
    function explain(e) {
        var p = Notification.permission;
        var msg = (e && e.message) || '';
        if (p === 'denied') return BLOCKED_TEXT;
        if (p !== 'granted') return "Chrome did not ask, or its question was closed. Click the bell icon at the right end of the address bar and choose Allow, or press Allow here again.";
        if (/HTTP 40[13]|HTTP 419/.test(msg)) return 'Your session on this site ended. Reload the page, then press Allow again.';
        var http = msg.match(/HTTP \d+/);
        if (http) return 'Notifications are allowed, but the site could not save this device (' + http[0] + '). Reload the page and try again.';
        return 'This window cannot receive notifications. Private (incognito) windows never can: open the site in a normal Chrome window. In Brave, turn on "Use Google services for push messaging" in its settings.';
    }

    function step(name) { return card && card.querySelector('[data-step="' + name + '"]'); }
    function setState(name, state) {
        var el = step(name);
        if (!el) return;
        el.hidden = state === 'hidden';
        el.classList.toggle('is-active', state === 'active');
        el.classList.toggle('is-done', state === 'done');
    }

    function render() {
        if (!card) return;
        var granted = Notification.permission === 'granted';
        var needHelper = wantHelper && !helperFound;
        if (Notification.permission === 'denied') showError(BLOCKED_TEXT);
        else if (granted) showError('');

        setState('notify', granted ? 'done' : 'active');
        setState('helper', !wantHelper ? 'hidden' : (!granted ? 'pending' : (needHelper ? 'active' : 'done')));
        setState('done', granted && !needHelper ? 'done' : 'hidden');

        document.getElementById('ps-title').textContent = wantHelper ? 'Set up Home Network Firewall alerts' : 'Turn on notifications';
        document.getElementById('ps-sub').textContent = granted && !needHelper
            ? 'This ' + (isMobile() ? 'device' : 'computer') + ' is ready.'
            : (wantHelper
                ? (granted ? 'One more step for alerts when Chrome is closed.' : 'Two quick steps on this computer.')
                : 'Get Home Network Firewall updates on this device.');
        document.getElementById('ps-done-text').textContent = helperFound
            ? "You'll get Home Network Firewall alerts on this computer, even when Chrome is closed."
            : "You'll get Home Network Firewall alerts on this device.";
        document.getElementById('ps-done-tip').hidden = !helperFound;
        document.getElementById('ps-actions').hidden = granted && !needHelper;
        if (granted && !needHelper) setTimeout(function () { card.hidden = true; }, 12000);
    }

    function show(delayMs) {
        if (!card) return;
        render();
        var geo = document.getElementById('geo-modal');
        var waited = 0;
        (function showWhenFree() {
            var geoOpen = geo && geo.style.display !== 'none';
            if (waited >= delayMs && !geoOpen) { card.hidden = false; markSeen(); return; }
            waited += 500;
            setTimeout(showWhenFree, 500);
        })();
    }

    // First time only: once the card has been shown in this browser it does not open by itself again
    // (the ?setup=alerts link and WwwPush.openSetup() still open it)
    function markSeen() {
        try { localStorage.setItem(SEEN_KEY, String(Date.now())); } catch (e) {}
    }
    function seenBefore() {
        try { return !!(localStorage.getItem(SEEN_KEY) || localStorage.getItem(OLD_SNOOZE_KEY)); } catch (e) { return false; }
    }
    function snooze() {
        markSeen();
        stopWatching();
        card.hidden = true;
    }

    // After "Add to Chrome" / "Download", look for the extension. Chrome exposes it to this page only
    // after a reload, so coming back to this tab reloads the page and reopens the card.
    function onHelperFound() {
        helperFound = true;
        helperCheck = Promise.resolve(true);
        stopWatching();
        try { sessionStorage.removeItem(RESUME_KEY); } catch (e) {}
        // Tell the server this device now receives with Chrome closed
        subscribe().catch(function (e) { console.warn('[push]', e); });
        render();
    }
    function checkNow() {
        pingHelper().then(function (found) {
            if (found) return onHelperFound();
            if (!window.chrome || !chrome.runtime || !chrome.runtime.sendMessage) {
                try { sessionStorage.setItem(RESUME_KEY, '1'); } catch (e) {}
                location.reload();
            }
        });
    }
    function startWatching() {
        document.getElementById('ps-wait').hidden = false;
        try { sessionStorage.setItem(RESUME_KEY, '1'); } catch (e) {}
        if (watching) return;
        watching = setInterval(function () { pingHelper().then(function (f) { if (f) onHelperFound(); }); }, 2500);
        document.addEventListener('visibilitychange', onVisible);
    }
    function stopWatching() {
        if (watching) clearInterval(watching);
        watching = null;
        document.removeEventListener('visibilitychange', onVisible);
        var w = document.getElementById('ps-wait'); if (w) w.hidden = true;
    }
    function onVisible() { if (document.visibilityState === 'visible') checkNow(); }

    if (card) {
        document.getElementById('ps-allow').addEventListener('click', function () {
            showError('');
            window.WwwPush.enable().then(render).catch(function (e) { console.warn('[push]', e); render(); showError(explain(e)); });
        });
        document.getElementById('ps-later').addEventListener('click', snooze);
        document.getElementById('ps-x').addEventListener('click', snooze);
        document.getElementById('ps-check').addEventListener('click', checkNow);
        ['ps-add', 'ps-download'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) el.addEventListener('click', function () { startWatching(); });
        });
        // Chrome never lets a website open chrome:// pages (links and window.open to them are blocked),
        // so copy the address and show the 3 keys that open it: new tab, paste, Enter.
        var mac = /Mac/i.test((navigator.userAgentData && navigator.userAgentData.platform) || navigator.platform || '');
        if (mac) card.querySelectorAll('kbd[data-mod]').forEach(function (k) { k.textContent = '⌘'; });
        card.querySelectorAll('[data-copy]').forEach(function (b) {
            var label = b.textContent;
            b.addEventListener('click', function () {
                var text = b.dataset.copy;
                var keys = b.parentNode.querySelector('.ps-keys');
                (navigator.clipboard ? navigator.clipboard.writeText(text) : Promise.reject()).then(function () {
                    b.textContent = '✓ Copied';
                    b.classList.add('is-copied');
                    if (keys) keys.hidden = false;
                    setTimeout(function () { b.textContent = label; b.classList.remove('is-copied'); }, 4000);
                }).catch(function () { window.prompt('Copy this address, then paste it into a new tab:', text); });
            });
        });
    }

    // ---- Public API --------------------------------------------------------------------------------
    window.WwwPush = {
        supported: supported,
        permission: function () { return supported ? Notification.permission : 'unsupported'; },
        enable: function () {
            if (!supported) return Promise.reject(new Error('Push notifications are not supported in this browser.'));
            return Notification.requestPermission().then(function (p) {
                if (p !== 'granted') throw new Error('Notifications were not allowed.');
                return subscribe();
            });
        },
        disable: function () {
            if (!supported) return Promise.resolve();
            return registration.then(function (reg) { return reg.pushManager.getSubscription(); }).then(function (sub) {
                if (!sub) return;
                var endpoint = sub.endpoint;
                return sub.unsubscribe().then(function () { return post(UNSUBSCRIBE_URL, { endpoint: endpoint }); });
            });
        },
        // Reopen the setup card from anywhere (e.g. a "Notification settings" link)
        openSetup: function () {
            if (!card || !supported) return;
            helperInstalled().then(function (h) { helperFound = h; show(0); });
        }
    };

    // ---- Start --------------------------------------------------------------------------------------
    if (!supported) return;

    helperInstalled().then(function (helper) {
        helperFound = helper;

        if (Notification.permission === 'granted') {
            // Separate key per window type and extension state, so opening the Chrome shortcut, or
            // adding/removing the Notifier extension, is reported again
            var syncKey = 'www-push-synced-' + (isInstalled() ? 'app' : 'tab') + (helper ? '-bg' : '');
            if (!sessionStorage.getItem(syncKey)) {
                subscribe().then(function () { sessionStorage.setItem(syncKey, '1'); }).catch(function (e) { console.warn('[push]', e); });
            }
        }

        // Shortcut link for new computers: /dashboard?setup=alerts opens the card right away
        // (also when notifications are blocked: the card then says how to unblock them)
        if (/(?:^|[?&])setup=alerts(?:&|$)/.test(location.search)) { show(0); return; }

        var resuming = false;
        try { resuming = sessionStorage.getItem(RESUME_KEY) === '1'; } catch (e) {}
        if (resuming) {
            // Came back from installing: show the result straight away
            try { sessionStorage.removeItem(RESUME_KEY); } catch (e) {}
            if (helper) { onHelperFound(); show(0); return; }
            show(0); startWatching(); return;
        }

        if (Notification.permission === 'denied' || !card || seenBefore()) return;
        var needNotify = Notification.permission !== 'granted';
        var needHelper = wantHelper && !helper;
        if (needNotify || needHelper) show(needNotify ? 4000 : 6000);
    });
})();
</script>
@endif
