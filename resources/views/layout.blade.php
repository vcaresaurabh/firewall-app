<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if(config('app.mock_gate.hash'))
    <meta name="robots" content="noindex, nofollow, noarchive">
    @endif
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>Network Security Firewall</title>
    <link rel="manifest" href="/manifest.webmanifest">
    <link rel="icon" type="image/png" sizes="192x192" href="/images/push/icon-192.png">
    @include('partials.live-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Frame rules of this layout (unchanged from the original): the page scrolls inside #app's child --}}
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { width: 100%; height: 100%; }
        body { overflow: hidden; }
    </style>
    {{-- Icon glyphs for scripts that write innerHTML: liveIcon('pin', 12) → <svg …> (same set as <x-live-icon>) --}}
    <script>
        window.LIVE_ICON_PATHS = @json($GLOBALS['__live_icon_paths'] ??= require resource_path('views/partials/live-icons.php'));
        window.liveIcon = function (name, size, stroke, cls) {
            var P = window.LIVE_ICON_PATHS, d = P[name] || P['info.circle'], s = size || 18;
            var filled = /\.fill$/.test(name) || name === 'sparkle';
            return '<svg class="lv-icon' + (cls ? ' ' + cls : '') + '" width="' + s + '" height="' + s + '" viewBox="0 0 24 24" aria-hidden="true" focusable="false" '
                + (filled ? 'fill="currentColor" stroke="none"' : 'fill="none" stroke="currentColor" stroke-width="' + (stroke || 2) + '" stroke-linecap="round" stroke-linejoin="round"')
                + '><path d="' + d + '"/></svg>';
        };
    </script>
</head>
<body>
    <div id="app" class="w-full h-full">
        @yield('content')
    </div>

    <!-- Geolocation Permission Modal -->
    <div id="geo-modal" class="geo-overlay" style="display:none;">
        <div class="geo-modal animate-enter" role="dialog" aria-modal="true" aria-labelledby="geo-title">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center lv-tile lv-tone-accent lv-pop" style="--d: 120ms;">
                {{-- The new design's pin glyph (64 px tile → 30 px glyph, 2 px stroke) --}}
                <x-live-icon name="pin" size="30" stroke="2" />
            </div>
            <h3 id="geo-title" class="text-lg font-semibold text-white mb-2">Enable Location</h3>
            <p class="text-xs text-slate-400 mb-5">Allow location access for accurate network geolocation data and security analysis.</p>
            <div class="flex gap-3 justify-center">
                <button onclick="requestGeolocation()" class="btn-solid-cyan px-5 py-2 text-sm">Allow</button>
                <button onclick="dismissGeoModal()" class="btn-cyan px-5 py-2 text-sm">Skip</button>
            </div>
        </div>
    </div>

    <script>
        // Staggered card entrance: each .glass-card rises 60 ms after the previous one (motion only, no layout)
        (function () {
            var cards = document.querySelectorAll('#app .glass-card');
            for (var i = 0; i < cards.length; i++) cards[i].style.setProperty('--d', Math.min(i * 60, 600) + 'ms');
        })();

        window.navigateTo = function(url) { window.location.href = url; };

        // ─── Geolocation ───
        (function() {
            if (!navigator.geolocation) return;
            if (sessionStorage.getItem('geo_resolved') || sessionStorage.getItem('geo_dismissed')) return;
            document.getElementById('geo-modal').style.display = 'flex';
        })();

        function requestGeolocation() {
            document.getElementById('geo-modal').style.display = 'none';
            if (!navigator.geolocation) return;

            navigator.geolocation.getCurrentPosition(
                function(pos) {
                    sessionStorage.setItem('geo_resolved', '1');
                    var token = document.querySelector('meta[name="csrf-token"]').content;
                    fetch('{{ route("api.update-geolocation") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                        body: JSON.stringify({ latitude: pos.coords.latitude, longitude: pos.coords.longitude })
                    })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        // Dispatch event so pages can update instantly
                        window.dispatchEvent(new CustomEvent('geolocation-updated', { detail: data }));
                    })
                    .catch(function() {});
                },
                function() {
                    sessionStorage.setItem('geo_dismissed', '1');
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }

        function dismissGeoModal() {
            document.getElementById('geo-modal').style.display = 'none';
            sessionStorage.setItem('geo_dismissed', '1');
        }

        // ─── Client-side Network Detection (gets user's REAL IP from browser) ───
        (function detectClientNetwork() {
            // Only detect once per session
            var cached = sessionStorage.getItem('client_network');
            if (cached) {
                try {
                    var info = JSON.parse(cached);
                    setTimeout(function() {
                        window.dispatchEvent(new CustomEvent('network-info-updated', { detail: info }));
                    }, 100);
                } catch(e) {}
                return;
            }

            fetch('https://ipapi.co/json/')
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    var info = {
                        ip: data.ip || '',
                        isp: data.org || 'Unknown',
                        city: data.city || 'Unknown',
                        state: data.region || '',
                        country: data.country_name || 'Unknown',
                        latitude: data.latitude || 0,
                        longitude: data.longitude || 0,
                        timezone: data.timezone || 'UTC'
                    };
                    sessionStorage.setItem('client_network', JSON.stringify(info));

                    // Dispatch event so all pages can update
                    window.dispatchEvent(new CustomEvent('network-info-updated', { detail: info }));

                    // Also send to server so API responses are correct
                    var token = document.querySelector('meta[name="csrf-token"]').content;
                    fetch('{{ route("api.update-network-info") }}', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                        body: JSON.stringify(info)
                    }).catch(function(){});
                })
                .catch(function(){});
        })();

        // ─── SpeedTest Tracker (Cloudflare CDN-based for accurate results) ───
        window.SpeedTracker = {
            // Cloudflare speed test endpoints (served from nearest edge PoP)
            CF_DOWN: 'https://speed.cloudflare.com/__down?measId=0&bytes=',
            CF_UP: 'https://speed.cloudflare.com/__up',

            /**
             * Ping test — measures to Cloudflare edge (nearest PoP).
             * Sends 6 tiny requests, drops highest outlier, averages rest.
             */
            ping: function(count) {
                count = count || 6;
                var url = this.CF_DOWN + '0'; // 0-byte request, just measures RTT
                var latencies = [];
                var chain = Promise.resolve();
                for (var i = 0; i < count; i++) {
                    chain = chain.then(function() {
                        var start = performance.now();
                        return fetch(url + '&_=' + Date.now(), { cache: 'no-store', mode: 'cors' })
                            .then(function() {
                                latencies.push(performance.now() - start);
                            })
                            .catch(function() {});
                    });
                }
                return chain.then(function() {
                    if (latencies.length === 0) return 0;
                    latencies.sort(function(a, b) { return a - b; });
                    // Drop first (cold) and last (outlier)
                    if (latencies.length > 3) { latencies.shift(); latencies.pop(); }
                    var sum = latencies.reduce(function(a, b) { return a + b; }, 0);
                    return Math.round(sum / latencies.length);
                });
            },

            /**
             * Download test — Cloudflare CDN edge.
             * Warmup + 6 parallel 25MB downloads from nearest PoP.
             */
            download: function() {
                var cfDown = this.CF_DOWN;
                var PARALLEL = 6;
                var BYTES = 25 * 1024 * 1024; // 25MB per connection

                // Warmup: establish TLS + HTTP/2 connection to CF edge
                return fetch(cfDown + '1024&_=' + Date.now(), { cache: 'no-store', mode: 'cors' })
                    .then(function(r) { return r.arrayBuffer(); })
                    .then(function() {
                        var totalBytes = 0;
                        var start = performance.now();
                        var requests = [];
                        for (var i = 0; i < PARALLEL; i++) {
                            requests.push(
                                fetch(cfDown + BYTES + '&_=' + Date.now() + '&c=' + i, { cache: 'no-store', mode: 'cors' })
                                    .then(function(r) { return r.arrayBuffer(); })
                                    .then(function(buf) { totalBytes += buf.byteLength; })
                            );
                        }
                        return Promise.all(requests).then(function() {
                            var elapsed = (performance.now() - start) / 1000;
                            var bits = totalBytes * 8;
                            var mbps = bits / (elapsed * 1000000);
                            return Math.round(mbps * 100) / 100;
                        });
                    });
            },

            /**
             * Upload test — Cloudflare CDN edge.
             * Warmup + 6 parallel 10MB uploads to nearest PoP.
             */
            upload: function() {
                var cfUp = this.CF_UP;
                var PARALLEL = 6;
                var SIZE = 10 * 1024 * 1024; // 10MB per connection

                // Warmup
                return fetch(cfUp, {
                    method: 'POST',
                    mode: 'cors',
                    body: new Blob([new ArrayBuffer(4096)])
                })
                .then(function() {
                    var totalBytes = 0;
                    var start = performance.now();
                    var requests = [];
                    for (var i = 0; i < PARALLEL; i++) {
                        var blob = new Blob([new ArrayBuffer(SIZE)]);
                        totalBytes += SIZE;
                        requests.push(
                            fetch(cfUp, {
                                method: 'POST',
                                mode: 'cors',
                                body: blob
                            })
                        );
                    }
                    return Promise.all(requests).then(function() {
                        var elapsed = (performance.now() - start) / 1000;
                        var bits = totalBytes * 8;
                        var mbps = bits / (elapsed * 1000000);
                        return Math.round(mbps * 100) / 100;
                    });
                });
            },

            run: function(callbacks) {
                callbacks = callbacks || {};
                var results = { download: 0, upload: 0, latency: 0 };
                var self = this;

                if (callbacks.onStart) callbacks.onStart();

                return self.ping()
                    .then(function(lat) {
                        results.latency = lat;
                        if (callbacks.onLatency) callbacks.onLatency(lat);
                        return self.download();
                    })
                    .then(function(dl) {
                        results.download = dl;
                        if (callbacks.onDownload) callbacks.onDownload(dl);
                        return self.upload();
                    })
                    .then(function(ul) {
                        results.upload = ul;
                        if (callbacks.onUpload) callbacks.onUpload(ul);
                        if (callbacks.onComplete) callbacks.onComplete(results);
                        return results;
                    })
                    .catch(function(err) {
                        if (callbacks.onError) callbacks.onError(err);
                        return results;
                    });
            }
        };
    </script>
    @include('partials.gate-presence')
    @include('partials.push')
</body>
</html>
