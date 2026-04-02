<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cisco Network Security Protection</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { width: 100%; height: 100%; font-family: 'Inter', sans-serif; }
        body { background: #0a0e1a; color: #e2e8f0; overflow: hidden; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: rgba(15,23,42,0.5); }
        ::-webkit-scrollbar-thumb { background: rgba(0,200,255,0.3); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(0,200,255,0.5); }
        .glass-card {
            background: rgba(10, 18, 36, 0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(0, 200, 255, 0.15);
            border-radius: 16px;
            transition: all 0.3s ease;
        }
        .glass-card:hover {
            border-color: rgba(0, 200, 255, 0.35);
            box-shadow: 0 0 30px rgba(0, 200, 255, 0.08);
        }
        .text-cyan-400 { color: #00c8ff; }
        .border-cyan-glow { border-color: rgba(0, 200, 255, 0.3); }
        .bg-grid {
            background-image:
                linear-gradient(rgba(0,200,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,200,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.95); opacity: 1; }
            100% { transform: scale(1.8); opacity: 0; }
        }
        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-enter { animation: fadeSlideIn 0.5s ease-out; }
        @keyframes progress-glow {
            0%, 100% { box-shadow: 0 0 8px rgba(0,200,255,0.4); }
            50% { box-shadow: 0 0 20px rgba(0,200,255,0.8); }
        }
        .progress-glow { animation: progress-glow 2s ease-in-out infinite; }
        .btn-cyan {
            background: linear-gradient(135deg, rgba(0,200,255,0.15), rgba(0,200,255,0.05));
            border: 1px solid rgba(0,200,255,0.4);
            color: #00c8ff;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .btn-cyan:hover {
            background: linear-gradient(135deg, rgba(0,200,255,0.25), rgba(0,200,255,0.1));
            box-shadow: 0 0 20px rgba(0,200,255,0.2);
            transform: translateY(-1px);
        }
        .btn-solid-cyan {
            background: linear-gradient(135deg, #00c8ff, #0099cc);
            color: #0a0e1a;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .btn-solid-cyan:hover {
            box-shadow: 0 0 25px rgba(0,200,255,0.4);
            transform: translateY(-1px);
        }
        .cisco-bars { display: flex; align-items: flex-end; gap: 3px; height: 28px; }
        .cisco-bars .bar { width: 3px; background: #00c8ff; border-radius: 2px; }

        /* Geolocation modal */
        .geo-overlay {
            position: fixed; inset: 0; z-index: 9999;
            background: rgba(0,0,0,0.7); backdrop-filter: blur(6px);
            display: flex; align-items: center; justify-content: center;
        }
        .geo-modal {
            background: rgba(10, 18, 36, 0.95); border: 1px solid rgba(0,200,255,0.25);
            border-radius: 16px; padding: 2rem; max-width: 380px; width: 90%; text-align: center;
        }
    </style>
</head>
<body>
    <div id="app" class="w-full h-full">
        @yield('content')
    </div>

    <!-- Geolocation Permission Modal -->
    <div id="geo-modal" class="geo-overlay" style="display:none;">
        <div class="geo-modal animate-enter">
            <div class="w-16 h-16 mx-auto mb-4 rounded-full flex items-center justify-center" style="background: rgba(0,200,255,0.1);">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#00c8ff" stroke-width="1.5">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/>
                    <circle cx="12" cy="10" r="3"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-white mb-2">Enable Location</h3>
            <p class="text-xs text-slate-400 mb-5">Allow location access for accurate network geolocation data and security analysis.</p>
            <div class="flex gap-3 justify-center">
                <button onclick="requestGeolocation()" class="btn-solid-cyan px-5 py-2 text-sm">Allow</button>
                <button onclick="dismissGeoModal()" class="btn-cyan px-5 py-2 text-sm">Skip</button>
            </div>
        </div>
    </div>

    <script>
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
</body>
</html>
