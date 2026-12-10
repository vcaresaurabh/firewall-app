@extends('layout')
@section('content')
{{-- Result page skin: shared .lvr rules in resources/css/live/pages.css (frame-neutral: colour, depth, motion). --}}
<div class="w-full h-full bg-grid overflow-auto relative flex items-center justify-center lvr">
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-slate-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-lg w-full mx-auto px-6 animate-enter text-center">
        <!-- Success Icon -->
        <div class="relative inline-block mb-6 lv-float" style="--d: 1100ms">
            <div class="w-20 h-20 rounded-full flex items-center justify-center lv-orb lv-tone-green lv-pop" style="--d: 40ms">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 2.5 4.5 5.5v6c0 4.6 3.2 8.6 7.5 10 4.3-1.4 7.5-5.4 7.5-10v-6Z"/>
                    <path d="M8.6 12.2l2.3 2.3 4.5-4.7" pathLength="1" class="lv-draw" style="--d: 520ms"/>
                </svg>
            </div>
            <div class="absolute inset-0 w-20 h-20 rounded-full border border-emerald-500/30 lv-halo lv-tone-green"></div>
        </div>

        <h1 class="text-2xl text-white mb-2 lv-display lv-rise" style="--d: 100ms">Cleanup Complete</h1>
        <p class="text-emerald-400 text-sm font-medium mb-8 lv-rise" style="--d: 160ms">System has been cleaned and optimized</p>

        <!-- Stats -->
        <div class="glass-card p-5 mb-6 lvr-c1">
            <div class="grid grid-cols-3 gap-4 lvr-stats">
                <div>
                    <p class="text-2xl text-cyan-400 lv-display lv-num" id="res-duration" data-live="countup">35s</p>
                    <p class="text-xs lv-label">Duration</p>
                </div>
                <div>
                    <p class="text-2xl text-white lv-display lv-num" id="res-files" data-live="countup">2.1K</p>
                    <p class="text-xs lv-label">Files Cleaned</p>
                </div>
                <div>
                    <p class="text-2xl text-emerald-400 lv-display lv-num" id="res-freed" data-live="countup">847 MB</p>
                    <p class="text-xs lv-label">Space Freed</p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3 justify-center mb-6 lv-rise" style="--d: 380ms">
            <button onclick="navigateTo('{{ route('firewall.dashboard') }}')" class="py-3 px-8 rounded-full text-base font-bold lv-btn lvr-btn">
                Dashboard
            </button>
            <form method="POST" action="{{ route('firewall.cleanup-scan') }}" class="inline">
                @csrf
                <button type="submit" class="py-3 px-8 rounded-full text-base font-bold border lv-btn lv-btn--tinted lvr-btn">
                    Run Again
                </button>
            </form>
        </div>

        <p class="text-xs text-slate-500 lv-fade" style="--d: 600ms">Redirecting to dashboard in <span id="countdown" class="lv-num">5</span>s</p>
    </div>
</div>

<script>
    // Demo result numbers: new plausible values on every visit, in line with the 35 s cleanup
    // (35 steps of 15–94 files and 5–34 MB). Space freed follows the file count (~0.30–0.38 MB per file).
    // data-live="countup" counts them up from 0 on load.
    (function () {
        var files = 1650 + Math.floor(Math.random() * 950);          // 1.7K–2.6K
        var mb = Math.round(files * (0.30 + Math.random() * 0.08));   // ≈ 500–990 MB
        var secs = 34 + Math.floor(Math.random() * 4);                // 34–37 s
        // Numbers handed over by the scan page that just finished (same story on both pages); fresh values otherwise
        var h = null;
        try { h = JSON.parse(sessionStorage.getItem('live-scan-result') || 'null'); sessionStorage.removeItem('live-scan-result'); } catch (e) {}
        if (!h || h.kind !== 'cleanup' || !(Date.now() - h.at < 120000) || !isFinite(h.files) || !isFinite(h.secs)) h = null;
        if (h) { files = h.files; secs = h.secs; mb = Math.min(999, Math.max(100, h.mb)); }   // 3 digits: keeps the 390px line break
        document.getElementById('res-duration').textContent = secs + 's';
        document.getElementById('res-files').textContent = (files / 1000).toFixed(1) + 'K';
        var freed = document.getElementById('res-freed');
        freed.textContent = mb + ' MB';
        // Count up from 100, not 0: every 3-digit value has the same (tabular) width, so the narrow 390px
        // column keeps the final "847 / MB" line break throughout the count-up (1-2 digit values fit on
        // one line and would make the card jump by a line at the start).
        freed.dataset.from = '100';
    })();

    let count = 5;
    const cd = setInterval(() => {
        count--;
        document.getElementById('countdown').textContent = count;
        if (count <= 0) { clearInterval(cd); window.location.href = '{{ route("firewall.dashboard") }}'; }
    }, 1000);
</script>
@endsection
