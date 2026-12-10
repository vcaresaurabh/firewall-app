@extends('layout')
@section('content')
{{-- Scan page skin: shared .lvs rules in resources/css/live/pages.css (frame-neutral). Frame keeper for this title:
     an invisible right padding gives the title + pill row the original width, so it wraps at the same phone widths. --}}
<style>.lvs h2.lv-display { padding-right: 16.5px; }</style>
<div class="w-full h-full bg-grid overflow-auto relative lvs">
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-1/3 right-1/3 w-80 h-80 rounded-full blur-3xl lvs-ambient"></div>
    </div>

    <div class="relative z-10 max-w-2xl mx-auto px-6 py-10 animate-enter">
        <!-- Header -->
        <div class="flex items-center gap-3 mb-8">
            <span class="text-xs lv-eyebrow">Full Security Scan</span>
        </div>

        <!-- Main Card -->
        <div class="glass-card p-6 mb-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl text-white lv-display">Deep Security Analysis</h2>
                <span class="text-xs px-2 py-1 rounded-full lv-badge lv-tone-accent" id="status-badge">In Progress</span>
            </div>

            <!-- Progress Bar -->
            <div class="mb-4">
                <div class="flex justify-between text-xs mb-2">
                    <span class="text-slate-400">Progress</span>
                    <span class="text-cyan-400" id="progress-text">0%</span>
                </div>
                <div class="h-2 rounded-full bg-slate-800 overflow-hidden lvs-track">
                    <div class="h-full rounded-full lv-meter lv-meter--sheen lvs-bar" style="width: 0%;" id="progress-bar"></div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-4 gap-3 mb-4 lv-stagger">
                <div class="p-3 rounded-xl text-center lv-inset">
                    <p class="text-xs text-slate-400">Files</p>
                    <p class="text-base font-bold text-white lv-num" id="files-scanned">0</p>
                </div>
                <div class="p-3 rounded-xl text-center lv-inset">
                    <p class="text-xs text-slate-400">Threats</p>
                    <p class="text-base font-bold text-emerald-400 lv-num" id="threats-found">0</p>
                </div>
                <div class="p-3 rounded-xl text-center lv-inset">
                    <p class="text-xs text-slate-400">Elapsed</p>
                    <p class="text-base font-bold text-white lv-num" id="elapsed-time">0s</p>
                </div>
                <div class="p-3 rounded-xl text-center lv-inset">
                    <p class="text-xs text-slate-400">ETA</p>
                    <p class="text-base font-bold text-cyan-400 lv-num" id="eta-time">~45s</p>
                </div>
            </div>
        </div>

        <!-- Network Details -->
        <div class="glass-card p-5 mb-5">
            <h3 class="text-sm text-white mb-3 flex items-center gap-2 lv-title lvs-ttl lv-tone-accent">
                <x-live-icon name="globe" size="14" />
                Network Details
            </h3>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="flex justify-between py-2 border-b border-slate-800/50 lvs-kv">
                    <span class="text-slate-400">IP</span>
                    <span class="text-white font-mono" id="net-ip">{{ $ip ?? '...' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-800/50 lvs-kv">
                    <span class="text-slate-400">ISP</span>
                    <span class="text-white" id="net-isp">{{ $isp ?? '...' }}</span>
                </div>
                <div class="flex justify-between py-2 lvs-kv">
                    <span class="text-slate-400">Location</span>
                    <span class="text-white" id="net-location">{{ $city ?? '' }}{{ $city && $state ? ', ' : '' }}{{ $state ?? '' }}</span>
                </div>
                <div class="flex justify-between py-2 lvs-kv">
                    <span class="text-slate-400">Country</span>
                    <span class="text-white" id="net-country">{{ $country ?? '...' }}</span>
                </div>
            </div>
        </div>

        <!-- Speedtest Tracker -->
        <div class="glass-card p-5 mb-5">
            <h3 class="text-sm text-white mb-3 flex items-center gap-2 lv-title lvs-ttl lv-tone-indigo">
                <x-live-icon name="speedometer" size="14" />
                Speedtest Tracker
                <span class="text-xs px-2 py-0.5 rounded-full ml-auto lv-badge lv-tone-accent" id="speed-status">Queued</span>
            </h3>
            <div class="grid grid-cols-3 gap-3 text-xs lv-stagger">
                <div class="p-2 rounded-lg text-center lv-inset">
                    <p class="text-slate-400">Download</p>
                    <p class="text-sm font-bold text-cyan-400" id="dl-speed">--</p>
                </div>
                <div class="p-2 rounded-lg text-center lv-inset">
                    <p class="text-slate-400">Upload</p>
                    <p class="text-sm font-bold text-violet-400" id="ul-speed">--</p>
                </div>
                <div class="p-2 rounded-lg text-center lv-inset">
                    <p class="text-slate-400">Latency</p>
                    <p class="text-sm font-bold text-white" id="lat-val">--</p>
                </div>
            </div>
        </div>

        <!-- Terminal Log -->
        <div class="glass-card p-4 lv-console lvs-console is-running" id="scan-console">
            <div class="flex items-center gap-2 mb-2">
                <div class="flex gap-1">
                    <span class="w-2.5 h-2.5 rounded-full lvs-tl lvs-tl--r"></span>
                    <span class="w-2.5 h-2.5 rounded-full lvs-tl lvs-tl--y"></span>
                    <span class="w-2.5 h-2.5 rounded-full lvs-tl lvs-tl--g"></span>
                </div>
                <span class="text-xs font-mono font-semibold lvs-file">deep-scan.log</span>
            </div>
            <div class="h-36 overflow-y-auto text-xs font-mono space-y-1 lvs-log" id="terminal-log">
                <p><span class="lvs-tag">[INIT]</span> Starting deep security scan...</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var progress = 0, filesScanned = 0, seconds = 0;
    var terminal = document.getElementById('terminal-log');
    var logs = [
        '[SCAN] Initializing deep analysis engine...',
        '[SEC] Loading threat intelligence database...',
        '[SCAN] Analyzing system configurations...',
        '[NET] Scanning all network interfaces...',
        '[SEC] Checking certificate chain validity...',
        '[SCAN] Performing port vulnerability scan...',
        '[SEC] Analyzing firewall rule integrity...',
        '[NET] Deep packet inspection active...',
        '[SCAN] Checking for rootkit signatures...',
        '[SEC] Verifying encryption standards...',
        '[NET] Analyzing DNS resolution security...',
        '[SCAN] Checking for outdated protocols...',
        '[SEC] Validating access control lists...',
        '[SCAN] Memory forensics analysis...',
        '[SEC] Behavioral anomaly detection...',
        '[NET] Testing egress filtering...',
        '[SCAN] Checking for data exfiltration vectors...',
        '[DONE] Deep scan analysis complete.'
    ];
    var logIndex = 0;

    // Visual helpers (re-skin): swap a badge's tone class; ease a number to its new value (instant under reduced motion)
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function setTone(el, tone) {
        el.className = el.className.replace(/\blv-tone-[a-z]+\b/g, '').trim() + ' ' + tone;
    }
    function tweenNumber(el, to, format) {
        var from = el._lvsValue || 0;
        el._lvsValue = to;
        if (el._lvsFrame) cancelAnimationFrame(el._lvsFrame);
        if (reduceMotion || from === to) { el.textContent = format(to); return; }
        var start = performance.now(), ms = 700;
        (function step(now) {
            var k = Math.min(1, Math.max(0, (now - start) / ms)), e = 1 - Math.pow(1 - k, 3);
            el.textContent = format(Math.round(from + (to - from) * e));
            if (k < 1) el._lvsFrame = requestAnimationFrame(step);
        })(start);
    }
    function fmtCount(v) { return v.toLocaleString(); }

    // Fetch device info
    fetch('{{ route("api.device-info") }}')
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if(d.ip) document.getElementById('net-ip').textContent = d.ip;
            if(d.isp) document.getElementById('net-isp').textContent = d.isp;
            if(d.city||d.state) document.getElementById('net-location').textContent = [d.city,d.state].filter(Boolean).join(', ');
            if(d.country) document.getElementById('net-country').textContent = d.country;
        }).catch(function(){});

    // Listen for client-side network detection (real IP/location)
    window.addEventListener('network-info-updated', function(e) {
        var d = e.detail;
        if (d.ip) document.getElementById('net-ip').textContent = d.ip;
        if (d.isp) document.getElementById('net-isp').textContent = d.isp;
        if (d.city) document.getElementById('net-location').textContent = [d.city, d.state].filter(Boolean).join(', ');
        if (d.country) document.getElementById('net-country').textContent = d.country;
    });

    // Listen for geolocation updates (more precise GPS location)
    window.addEventListener('geolocation-updated', function(e) {
        var d = e.detail;
        if (d.city) document.getElementById('net-location').textContent = [d.city, d.state].filter(Boolean).join(', ');
        if (d.country) document.getElementById('net-country').textContent = d.country;
    });

    // Run SpeedTest Tracker
    document.getElementById('speed-status').textContent = 'Testing...';
    SpeedTracker.run({
        onLatency: function(lat) { document.getElementById('lat-val').textContent = lat + ' ms'; },
        onDownload: function(dl) { document.getElementById('dl-speed').textContent = dl + ' Mbps'; },
        onUpload: function(ul) { document.getElementById('ul-speed').textContent = ul + ' Mbps'; },
        onComplete: function() {
            document.getElementById('speed-status').textContent = 'Complete';
            setTone(document.getElementById('speed-status'), 'lv-tone-green');
        },
        onError: function() {
            document.getElementById('speed-status').textContent = 'Error';
            setTone(document.getElementById('speed-status'), 'lv-tone-orange');
        }
    });

    // Timer
    var timer = setInterval(function() {
        seconds++;
        document.getElementById('elapsed-time').textContent = seconds + 's';
        var eta = Math.max(0, 45 - seconds);
        document.getElementById('eta-time').textContent = eta > 0 ? '~' + eta + 's' : 'Done';
    }, 1000);

    // Progress simulation
    // 45 second scan: ~45 steps at 1000ms each
    var totalDuration = 45;
    var numSteps = 45;
    var stepInterval = (totalDuration * 1000) / numSteps;
    var stepCount = 0;

    var interval = setInterval(function() {
        stepCount++;
        progress = Math.min(Math.ceil((stepCount / numSteps) * 100), 100);
        filesScanned += Math.floor(Math.random() * 200) + 50;

        document.getElementById('progress-bar').style.width = progress + '%';
        document.getElementById('progress-text').textContent = progress + '%';
        tweenNumber(document.getElementById('files-scanned'), filesScanned, fmtCount);

        if (logIndex < logs.length && Math.random() > 0.25) {
            var p = document.createElement('p');
            p.innerHTML = '<span class="lvs-tag">' + logs[logIndex].split(']')[0] + ']</span>' + logs[logIndex].split(']')[1];
            terminal.appendChild(p);
            terminal.scrollTop = terminal.scrollHeight;
            logIndex++;
        }

        if (progress >= 100) {
            clearInterval(interval);
            clearInterval(timer);
            document.getElementById('status-badge').textContent = 'Complete';
            setTone(document.getElementById('status-badge'), 'lv-tone-green');
            document.getElementById('progress-bar').classList.remove('lv-meter--sheen');
            document.getElementById('progress-bar').classList.add('is-done');
            document.getElementById('progress-text').classList.replace('text-cyan-400', 'text-emerald-400');
            document.getElementById('scan-console').classList.remove('is-running');
            var p = document.createElement('p');
            p.innerHTML = '<span class="lvs-tag lvs-tag--ok">[DONE]</span> Deep scan complete. System secure.';
            terminal.appendChild(p);
            terminal.scrollTop = terminal.scrollHeight;
            // Hand the final demo numbers to the result page so both pages tell the same story
            try { sessionStorage.setItem('live-scan-result', JSON.stringify({ kind: 'full', files: filesScanned, secs: seconds, at: Date.now() })); } catch (e) {}
            setTimeout(function() { window.location.href = '{{ route("firewall.full-result") }}'; }, 1500);
        }
    }, stepInterval);
});
</script>
@endsection
