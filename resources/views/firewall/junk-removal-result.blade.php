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

        <h1 class="text-2xl text-white mb-2 lv-display lv-rise" style="--d: 100ms">Junk Removal Complete</h1>
        <p class="text-emerald-400 text-sm font-medium mb-8 lv-rise" style="--d: 160ms">Junk files removed and disk space recovered</p>

        <!-- Stats -->
        <div class="glass-card p-5 mb-6 lvr-c1">
            <div class="grid grid-cols-3 gap-4 lvr-stats">
                <div>
                    <p class="text-2xl text-cyan-400 lv-display lv-num" id="res-duration" data-live="countup">35s</p>
                    <p class="text-xs lv-label">Duration</p>
                </div>
                <div>
                    <p class="text-2xl text-white lv-display lv-num" id="res-files" data-live="countup">1.8K</p>
                    <p class="text-xs lv-label">Junk Removed</p>
                </div>
                <div>
                    <p class="text-2xl text-emerald-400 lv-display lv-num" id="res-freed" data-live="countup">1.2 GB</p>
                    <p class="text-xs lv-label">Space Freed</p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3 justify-center mb-6 lv-rise" style="--d: 380ms">
            <button onclick="navigateTo('{{ route('firewall.dashboard') }}')" class="py-3 px-8 rounded-full text-base font-bold lv-btn lvr-btn">
                Dashboard
            </button>
            <form method="POST" action="{{ route('firewall.junk-removal') }}" class="inline">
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
    // Demo result numbers: new plausible values on every visit, in line with the 35 s junk removal
    // (35 steps of 10–69 files). Space freed follows the file count (~0.68–0.78 MB per junk file).
    // data-live="countup" counts them up from 0 on load.
    (function () {
        var files = 1500 + Math.floor(Math.random() * 800);          // 1.5K–2.3K
        var gb = files * (0.68 + Math.random() * 0.1) / 1000;         // ≈ 1.0–1.8 GB
        var secs = 34 + Math.floor(Math.random() * 4);                // 34–37 s
        // Numbers handed over by the scan page that just finished (same story on both pages); fresh values otherwise
        var h = null;
        try { h = JSON.parse(sessionStorage.getItem('live-scan-result') || 'null'); sessionStorage.removeItem('live-scan-result'); } catch (e) {}
        if (!h || h.kind !== 'junk' || !(Date.now() - h.at < 120000) || !isFinite(h.files) || !isFinite(h.secs)) h = null;
        if (h) { files = h.files; secs = h.secs; gb = Math.max(0.1, h.mb / 1000); }
        document.getElementById('res-duration').textContent = secs + 's';
        document.getElementById('res-files').textContent = (files / 1000).toFixed(1) + 'K';
        document.getElementById('res-freed').textContent = gb.toFixed(1) + ' GB';
    })();

    let count = 5;
    const cd = setInterval(() => {
        count--;
        document.getElementById('countdown').textContent = count;
        if (count <= 0) { clearInterval(cd); window.location.href = '{{ route("firewall.dashboard") }}'; }
    }, 1000);
</script>
@endsection
