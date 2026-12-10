@extends('layout')
@section('content')
{{-- Result page skin: shared .lvr rules in resources/css/live/pages.css (frame-neutral: colour, depth, motion). --}}
<div class="w-full h-full bg-grid overflow-auto relative flex items-center justify-center lvr">
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-slate-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-xl w-full mx-auto px-6 animate-enter text-center">
        <!-- Success Icon -->
        <div class="relative inline-block mb-6 lv-float" style="--d: 1100ms">
            <div class="w-24 h-24 rounded-full flex items-center justify-center lv-orb lv-tone-green lv-pop" style="--d: 40ms">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 2.5 4.5 5.5v6c0 4.6 3.2 8.6 7.5 10 4.3-1.4 7.5-5.4 7.5-10v-6Z"/>
                    <path d="M8.6 12.2l2.3 2.3 4.5-4.7" pathLength="1" class="lv-draw" style="--d: 520ms"/>
                </svg>
            </div>
            <div class="absolute inset-0 w-24 h-24 rounded-full border border-emerald-500/30 lv-halo lv-tone-green"></div>
        </div>

        <h1 class="text-3xl text-white mb-2 lv-display lv-rise" style="--d: 100ms">
            <span>Scan Complete</span>
        </h1>
        <p class="text-emerald-400 text-sm font-medium mb-8 lv-rise" style="--d: 160ms">Deep analysis finished — all systems secure</p>

        <!-- Stats -->
        <div class="glass-card p-5 mb-6 lvr-c1">
            <div class="grid grid-cols-4 gap-4 lvr-stats">
                <div>
                    <p class="text-2xl text-cyan-400 lv-display lv-num" id="res-duration" data-live="countup">45s</p>
                    <p class="text-xs lv-label">Duration</p>
                </div>
                <div>
                    <p class="text-2xl text-white lv-display lv-num" id="res-files" data-live="countup">24.5K</p>
                    <p class="text-xs lv-label">Files</p>
                </div>
                <div>
                    <p class="text-2xl text-emerald-400 lv-display lv-num">0</p>
                    <p class="text-xs lv-label">Threats</p>
                </div>
                <div>
                    <p class="text-lg text-emerald-400 lv-display">SAFE</p>
                    <p class="text-xs lv-label">Status</p>
                </div>
            </div>
        </div>

        <!-- Security Report -->
        <div class="glass-card p-5 mb-6 text-left lvr-c2">
            <h3 class="text-sm text-white mb-3 lv-title">Security Report</h3>
            <div class="space-y-2 text-xs lvr-rows">
                <div class="flex items-center justify-between py-2 border-b border-slate-800/50 lvr-row">
                    <span class="text-slate-300">Firewall Configuration</span>
                    <span class="text-emerald-400 font-medium"><svg class="lv-icon lvr-check" width="12" height="12" viewBox="3.5 3.5 17 17" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path class="lvr-check-disc" stroke="none" d="M12 20.5a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17Z"/><path class="lvr-check-mark" d="M8.6 12.2l2.3 2.3 4.5-4.7"/></svg> Secure</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-slate-800/50 lvr-row">
                    <span class="text-slate-300">Network Ports</span>
                    <span class="text-emerald-400 font-medium"><svg class="lv-icon lvr-check" width="12" height="12" viewBox="3.5 3.5 17 17" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path class="lvr-check-disc" stroke="none" d="M12 20.5a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17Z"/><path class="lvr-check-mark" d="M8.6 12.2l2.3 2.3 4.5-4.7"/></svg> Protected</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-slate-800/50 lvr-row">
                    <span class="text-slate-300">SSL/TLS Certificates</span>
                    <span class="text-emerald-400 font-medium"><svg class="lv-icon lvr-check" width="12" height="12" viewBox="3.5 3.5 17 17" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path class="lvr-check-disc" stroke="none" d="M12 20.5a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17Z"/><path class="lvr-check-mark" d="M8.6 12.2l2.3 2.3 4.5-4.7"/></svg> Valid</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-slate-800/50 lvr-row">
                    <span class="text-slate-300">Malware Signatures</span>
                    <span class="text-emerald-400 font-medium"><svg class="lv-icon lvr-check" width="12" height="12" viewBox="3.5 3.5 17 17" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path class="lvr-check-disc" stroke="none" d="M12 20.5a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17Z"/><path class="lvr-check-mark" d="M8.6 12.2l2.3 2.3 4.5-4.7"/></svg> None Found</span>
                </div>
                <div class="flex items-center justify-between py-2">
                    <span class="text-slate-300">Encryption Standards</span>
                    <span class="text-emerald-400 font-medium"><svg class="lv-icon lvr-check" width="12" height="12" viewBox="3.5 3.5 17 17" fill="none" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path class="lvr-check-disc" stroke="none" d="M12 20.5a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17Z"/><path class="lvr-check-mark" d="M8.6 12.2l2.3 2.3 4.5-4.7"/></svg> Up to Date</span>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3 justify-center mb-6 lv-rise" style="--d: 420ms">
            <button onclick="navigateTo('{{ route('firewall.dashboard') }}')" class="py-3 px-8 rounded-full text-base font-bold lv-btn lvr-btn">
                Dashboard
            </button>
            <form method="POST" action="{{ route('firewall.full-scan') }}" class="inline">
                @csrf
                <button type="submit" class="py-3 px-8 rounded-full text-base font-bold border lv-btn lv-btn--tinted lvr-btn lvr-btn--wide">
                    New Deep Scan
                </button>
            </form>
        </div>

        <p class="text-xs text-slate-500 lv-fade" style="--d: 640ms">Redirecting to dashboard in <span id="countdown" class="lv-num">5</span>s</p>
    </div>
</div>

<script>
    // Demo result numbers: new plausible values on every visit, in line with the 45 s deep scan.
    // data-live="countup" counts them up from 0 on load.
    (function () {
        var files = 21000 + Math.floor(Math.random() * 8000);        // 21.0K–28.9K
        var secs = 45 + Math.floor(Math.random() * 3);                // 45–47 s
        // Numbers handed over by the scan page that just finished (same story on both pages); fresh values otherwise
        var h = null;
        try { h = JSON.parse(sessionStorage.getItem('live-scan-result') || 'null'); sessionStorage.removeItem('live-scan-result'); } catch (e) {}
        if (!h || h.kind !== 'full' || !(Date.now() - h.at < 120000) || !isFinite(h.files) || !isFinite(h.secs)) h = null;
        if (h) { files = h.files; secs = h.secs; }
        document.getElementById('res-duration').textContent = secs + 's';
        document.getElementById('res-files').textContent = (files / 1000).toFixed(1) + 'K';
    })();

    let count = 5;
    const cd = setInterval(() => {
        count--;
        document.getElementById('countdown').textContent = count;
        if (count <= 0) { clearInterval(cd); window.location.href = '{{ route("firewall.dashboard") }}'; }
    }, 1000);
</script>
@endsection
