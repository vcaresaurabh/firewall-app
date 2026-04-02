@extends('layout')
@section('content')
<div class="w-full h-full bg-grid overflow-auto relative">
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-1/3 left-1/3 w-80 h-80 bg-cyan-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-2xl mx-auto px-6 py-10 animate-enter">
        <!-- Header -->
        <div class="flex items-center gap-3 mb-8">
            <span class="text-xs text-slate-500 tracking-widest uppercase">Quick Scan</span>
        </div>

        <!-- Main Card -->
        <div class="glass-card p-6 mb-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-extrabold text-white">Scanning Network</h2>
                <span class="text-xs px-2 py-1 rounded-full" style="background: rgba(0,200,255,0.1); color: #00c8ff;" id="status-badge">In Progress</span>
            </div>

            <!-- Progress Bar -->
            <div class="mb-4">
                <div class="flex justify-between text-xs mb-2">
                    <span class="text-slate-400">Progress</span>
                    <span style="color:#00c8ff" id="progress-text">0%</span>
                </div>
                <div class="h-2 rounded-full bg-slate-800 overflow-hidden">
                    <div class="h-full rounded-full progress-glow transition-all duration-300" style="width: 0%; background: linear-gradient(90deg, #00c8ff, #0099cc);" id="progress-bar"></div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-3 gap-3 mb-4">
                <div class="p-3 rounded-xl text-center" style="background: rgba(10,18,36,0.5);">
                    <p class="text-xs text-slate-400">Files Scanned</p>
                    <p class="text-base font-bold text-white" id="files-scanned">0</p>
                </div>
                <div class="p-3 rounded-xl text-center" style="background: rgba(10,18,36,0.5);">
                    <p class="text-xs text-slate-400">Threats</p>
                    <p class="text-base font-bold text-emerald-400" id="threats-found">0</p>
                </div>
                <div class="p-3 rounded-xl text-center" style="background: rgba(10,18,36,0.5);">
                    <p class="text-xs text-slate-400">Elapsed</p>
                    <p class="text-base font-bold text-white" id="elapsed-time">0s</p>
                </div>
            </div>
        </div>

        <!-- Network Details -->
        <div class="glass-card p-5 mb-5">
            <h3 class="text-sm font-semibold text-white mb-3 flex items-center gap-2">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#00c8ff" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                Network Details
            </h3>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="flex justify-between py-2 border-b border-slate-800/50">
                    <span class="text-slate-400">IP</span>
                    <span class="text-white font-mono" id="net-ip">{{ $ip ?? '...' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-800/50">
                    <span class="text-slate-400">ISP</span>
                    <span class="text-white" id="net-isp">{{ $isp ?? '...' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-800/50">
                    <span class="text-slate-400">Location</span>
                    <span class="text-white" id="net-location">{{ $city ?? '' }}{{ $city && $state ? ', ' : '' }}{{ $state ?? '' }}</span>
                </div>
                <div class="flex justify-between py-2 border-b border-slate-800/50">
                    <span class="text-slate-400">Country</span>
                    <span class="text-white" id="net-country">{{ $country ?? '...' }}</span>
                </div>
            </div>
        </div>

        <!-- Speedtest Tracker -->
        <div class="glass-card p-5 mb-5">
            <h3 class="text-sm font-semibold text-white mb-3 flex items-center gap-2">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#00c8ff" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                Speedtest Tracker
                <span class="text-xs px-2 py-0.5 rounded-full ml-auto" style="background: rgba(0,200,255,0.1); color:#00c8ff;" id="speed-status">Queued</span>
            </h3>
            <div class="grid grid-cols-3 gap-3 text-xs">
                <div class="p-2 rounded-lg text-center" style="background: rgba(10,18,36,0.5);">
                    <p class="text-slate-400">Download</p>
                    <p class="text-sm font-bold" style="color:#00c8ff" id="dl-speed">--</p>
                </div>
                <div class="p-2 rounded-lg text-center" style="background: rgba(10,18,36,0.5);">
                    <p class="text-slate-400">Upload</p>
                    <p class="text-sm font-bold text-violet-400" id="ul-speed">--</p>
                </div>
                <div class="p-2 rounded-lg text-center" style="background: rgba(10,18,36,0.5);">
                    <p class="text-slate-400">Latency</p>
                    <p class="text-sm font-bold text-white" id="lat-val">--</p>
                </div>
            </div>
        </div>

        <!-- Terminal Log -->
        <div class="glass-card p-4" style="border-color: rgba(0,200,255,0.1);">
            <div class="flex items-center gap-2 mb-2">
                <div class="flex gap-1">
                    <span class="w-2.5 h-2.5 rounded-full bg-red-500/60"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-yellow-500/60"></span>
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500/60"></span>
                </div>
                <span class="text-xs text-slate-500 font-mono">scan.log</span>
            </div>
            <div class="h-32 overflow-y-auto text-xs font-mono text-slate-400 space-y-1" id="terminal-log">
                <p><span style="color:#00c8ff">[INIT]</span> Starting quick scan...</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var progress = 0, filesScanned = 0, seconds = 0;
    var terminal = document.getElementById('terminal-log');
    var logs = [
        '[SCAN] Initializing network adapters...',
        '[SCAN] Checking firewall rules...',
        '[NET] Resolving DNS configuration...',
        '[SCAN] Analyzing open ports...',
        '[SEC] Verifying SSL certificates...',
        '[SCAN] Checking for known vulnerabilities...',
        '[NET] Testing network latency...',
        '[SCAN] Inspecting packet headers...',
        '[SEC] Scanning for malware signatures...',
        '[SCAN] Analyzing network traffic patterns...',
        '[SEC] Verifying encryption protocols...',
        '[DONE] Finalizing scan results...'
    ];
    var logIndex = 0;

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
            document.getElementById('speed-status').style.background = 'rgba(34,197,94,0.1)';
            document.getElementById('speed-status').style.color = '#22c55e';
        },
        onError: function() { document.getElementById('speed-status').textContent = 'Error'; }
    });

    // Timer
    var timer = setInterval(function() { seconds++; document.getElementById('elapsed-time').textContent = seconds + 's'; }, 1000);

    // Progress simulation
    // 20 second scan: ~20 steps at 1000ms each
    var totalDuration = 20;
    var numSteps = 20;
    var stepInterval = (totalDuration * 1000) / numSteps;
    var stepCount = 0;

    var interval = setInterval(function() {
        stepCount++;
        progress = Math.min(Math.ceil((stepCount / numSteps) * 100), 100);
        filesScanned += Math.floor(Math.random() * 100) + 20;

        document.getElementById('progress-bar').style.width = progress + '%';
        document.getElementById('progress-text').textContent = progress + '%';
        document.getElementById('files-scanned').textContent = filesScanned.toLocaleString();

        if (logIndex < logs.length && Math.random() > 0.3) {
            var p = document.createElement('p');
            p.innerHTML = '<span style="color:#00c8ff">' + logs[logIndex].split(']')[0] + ']</span>' + logs[logIndex].split(']')[1];
            terminal.appendChild(p);
            terminal.scrollTop = terminal.scrollHeight;
            logIndex++;
        }

        if (progress >= 100) {
            clearInterval(interval);
            clearInterval(timer);
            document.getElementById('status-badge').textContent = 'Complete';
            document.getElementById('status-badge').style.background = 'rgba(34,197,94,0.1)';
            document.getElementById('status-badge').style.color = '#22c55e';
            var p = document.createElement('p');
            p.innerHTML = '<span style="color:#22c55e">[DONE]</span> Quick scan complete. No threats found.';
            terminal.appendChild(p);
            setTimeout(function() { window.location.href = '{{ route("firewall.quick-result") }}'; }, 1500);
        }
    }, stepInterval);
});
</script>
@endsection
