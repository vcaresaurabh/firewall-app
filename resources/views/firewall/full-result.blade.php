@extends('layout')
@section('content')
<div class="w-full h-full bg-grid overflow-auto relative flex items-center justify-center">
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-violet-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-xl w-full mx-auto px-6 animate-enter text-center">
        <!-- Success Icon -->
        <div class="relative inline-block mb-6">
            <div class="w-24 h-24 rounded-full flex items-center justify-center" style="background: radial-gradient(circle, rgba(34,197,94,0.2) 0%, transparent 70%);">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M9 12l2 2 4-4"/>
                </svg>
            </div>
            <div class="absolute inset-0 w-24 h-24 rounded-full border border-emerald-500/30" style="animation: pulse-ring 2s ease-out infinite;"></div>
        </div>

        <h1 class="text-3xl font-extrabold mb-2">
            <span style="background: linear-gradient(135deg, #22c55e, #00c8ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">SCAN COMPLETE</span>
        </h1>
        <p class="text-emerald-400 text-sm mb-8">Deep analysis finished — all systems secure</p>

        <!-- Stats -->
        <div class="glass-card p-5 mb-6">
            <div class="grid grid-cols-4 gap-4">
                <div>
                    <p class="text-2xl font-bold text-violet-400">45s</p>
                    <p class="text-xs text-slate-400">Duration</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-white">24.5K</p>
                    <p class="text-xs text-slate-400">Files</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-emerald-400">0</p>
                    <p class="text-xs text-slate-400">Threats</p>
                </div>
                <div>
                    <p class="text-lg font-bold text-emerald-400">SAFE</p>
                    <p class="text-xs text-slate-400">Status</p>
                </div>
            </div>
        </div>

        <!-- Security Report -->
        <div class="glass-card p-5 mb-6 text-left">
            <h3 class="text-sm font-semibold text-white mb-3">Security Report</h3>
            <div class="space-y-2 text-xs">
                <div class="flex items-center justify-between py-2 border-b border-slate-800/50">
                    <span class="text-slate-400">Firewall Configuration</span>
                    <span class="text-emerald-400">✓ Secure</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-slate-800/50">
                    <span class="text-slate-400">Network Ports</span>
                    <span class="text-emerald-400">✓ Protected</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-slate-800/50">
                    <span class="text-slate-400">SSL/TLS Certificates</span>
                    <span class="text-emerald-400">✓ Valid</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-slate-800/50">
                    <span class="text-slate-400">Malware Signatures</span>
                    <span class="text-emerald-400">✓ None Found</span>
                </div>
                <div class="flex items-center justify-between py-2">
                    <span class="text-slate-400">Encryption Standards</span>
                    <span class="text-emerald-400">✓ Up to Date</span>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3 justify-center mb-6">
            <button onclick="navigateTo('{{ route('firewall.dashboard') }}')" class="py-3 px-8 rounded-xl text-base font-bold text-white transition-all" style="background: linear-gradient(135deg, #22c55e, #16a34a); box-shadow: 0 0 20px rgba(34,197,94,0.3);">
                Dashboard
            </button>
            <form method="POST" action="{{ route('firewall.full-scan') }}" class="inline">
                @csrf
                <button type="submit" class="py-3 px-8 rounded-xl text-base font-bold text-white transition-all" style="background: rgba(139,92,246,0.12); border: 1px solid rgba(139,92,246,0.3);">
                    New Deep Scan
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
