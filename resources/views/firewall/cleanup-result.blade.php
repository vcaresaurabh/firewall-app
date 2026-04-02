@extends('layout')
@section('content')
<div class="w-full h-full bg-grid overflow-auto relative flex items-center justify-center">
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-orange-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-lg w-full mx-auto px-6 animate-enter text-center">
        <!-- Success Icon -->
        <div class="relative inline-block mb-6">
            <div class="w-20 h-20 rounded-full flex items-center justify-center" style="background: radial-gradient(circle, rgba(249,115,22,0.2) 0%, transparent 70%);">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M9 12l2 2 4-4"/>
                </svg>
            </div>
            <div class="absolute inset-0 w-20 h-20 rounded-full border border-orange-500/30" style="animation: pulse-ring 2s ease-out infinite;"></div>
        </div>

        <h1 class="text-2xl font-extrabold text-white mb-2">Cleanup Complete</h1>
        <p class="text-orange-400 text-sm mb-8">System has been cleaned and optimized</p>

        <!-- Stats -->
        <div class="glass-card p-5 mb-6">
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <p class="text-2xl font-extrabold" style="color:#f97316">35s</p>
                    <p class="text-xs text-slate-400">Duration</p>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-white">2.1K</p>
                    <p class="text-xs text-slate-400">Files Cleaned</p>
                </div>
                <div>
                    <p class="text-2xl font-extrabold text-orange-400">847 MB</p>
                    <p class="text-xs text-slate-400">Space Freed</p>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3 justify-center mb-6">
            <button onclick="navigateTo('{{ route('firewall.dashboard') }}')" class="py-3 px-8 rounded-xl text-base font-bold text-white transition-all" style="background: linear-gradient(135deg, #f97316, #ea580c); box-shadow: 0 0 20px rgba(249,115,22,0.3);">
                Dashboard
            </button>
            <form method="POST" action="{{ route('firewall.cleanup-scan') }}" class="inline">
                @csrf
                <button type="submit" class="py-3 px-8 rounded-xl text-base font-bold text-white transition-all" style="background: rgba(249,115,22,0.12); border: 1px solid rgba(249,115,22,0.3);">
                    Run Again
                </button>
            </form>
        </div>

        <p class="text-xs text-slate-500">Redirecting to dashboard in <span id="countdown">5</span>s</p>
    </div>
</div>

<script>
    let count = 5;
    const cd = setInterval(() => {
        count--;
        document.getElementById('countdown').textContent = count;
        if (count <= 0) { clearInterval(cd); window.location.href = '{{ route("firewall.dashboard") }}'; }
    }, 1000);
</script>
@endsection
