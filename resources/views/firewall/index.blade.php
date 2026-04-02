@extends('layout')
@section('content')
<div class="w-full h-full bg-grid overflow-auto relative">
    <!-- Background Effects -->
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-cyan-500/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-blue-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 py-10 animate-enter">
        <!-- Header -->
        <div class="flex items-center justify-between mb-10">
            <p class="text-xs text-slate-500 tracking-widest uppercase">Cisco Security Suite</p>
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block"></span>
                System Active
            </div>
        </div>

        <!-- Hero Section -->
        <div class="text-center mb-14">
            <!-- Shield Icon -->
            <div class="relative inline-block mb-6">
                <div class="w-28 h-28 rounded-full flex items-center justify-center" style="background: radial-gradient(circle, rgba(0,200,255,0.15) 0%, transparent 70%);">
                    <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#00c8ff" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                </div>
                <div class="absolute inset-0 w-28 h-28 rounded-full border border-cyan-500/20" style="animation: pulse-ring 2s ease-out infinite;"></div>
            </div>
            <h1 class="text-4xl md:text-5xl font-extrabold mb-4 tracking-wide">
                <span style="color:#00c8ff; text-shadow: 0 0 30px rgba(0,200,255,0.4);">NETWORK SECURITY</span>
                <br>
                <span style="color:#00c8ff; text-shadow: 0 0 30px rgba(0,200,255,0.4);">FIREWALL</span>
            </h1>
            <p class="text-slate-400 text-base max-w-lg mx-auto">
                Advanced threat detection and network scanning powered by Cisco security intelligence
            </p>
        </div>

        <!-- Action Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
            <!-- Quick Scan -->
            <div class="glass-card p-7 cursor-pointer group hover:border-cyan-500/40 transition-all duration-300" onclick="startQuickScan()">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center mb-4" style="background: rgba(0,200,255,0.1);">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#00c8ff" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Quick Scan</h3>
                <p class="text-sm text-slate-400 mb-5">Fast network vulnerability assessment (~20s)</p>
                <button type="button" class="w-full py-3 px-6 rounded-xl text-base font-bold text-white transition-all duration-200" style="background: linear-gradient(135deg, #00c8ff, #0090cc); box-shadow: 0 0 20px rgba(0,200,255,0.3);" onmouseover="this.style.boxShadow='0 0 30px rgba(0,200,255,0.5)'" onmouseout="this.style.boxShadow='0 0 20px rgba(0,200,255,0.3)'">
                    ⚡ Run Quick Scan
                </button>
            </div>

            <!-- Full Scan -->
            <div class="glass-card p-7 cursor-pointer group hover:border-emerald-500/40 transition-all duration-300" onclick="startFullScan()">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center mb-4" style="background: rgba(34,197,94,0.1);">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Full Scan</h3>
                <p class="text-sm text-slate-400 mb-5">Deep security analysis and threat detection (~45s)</p>
                <button type="button" class="w-full py-3 px-6 rounded-xl text-base font-bold text-white transition-all duration-200" style="background: linear-gradient(135deg, #22c55e, #16a34a); box-shadow: 0 0 20px rgba(34,197,94,0.3);" onmouseover="this.style.boxShadow='0 0 30px rgba(34,197,94,0.5)'" onmouseout="this.style.boxShadow='0 0 20px rgba(34,197,94,0.3)'">
                    🔍 Run Full Scan
                </button>
            </div>

            <!-- Clean Up Tool -->
            <div class="glass-card p-7 cursor-pointer group hover:border-orange-500/40 transition-all duration-300" onclick="startCleanupScan()">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center mb-4" style="background: rgba(249,115,22,0.1);">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#f97316" stroke-width="2"><path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Clean Up Tool</h3>
                <p class="text-sm text-slate-400 mb-5">System cleanup and optimization scan (~35s)</p>
                <button type="button" class="w-full py-3 px-6 rounded-xl text-base font-bold text-white transition-all duration-200" style="background: linear-gradient(135deg, #f97316, #ea580c); box-shadow: 0 0 20px rgba(249,115,22,0.3);" onmouseover="this.style.boxShadow='0 0 30px rgba(249,115,22,0.5)'" onmouseout="this.style.boxShadow='0 0 20px rgba(249,115,22,0.3)'">
                    🧹 Run Cleanup
                </button>
            </div>

            <!-- PC Junk Removal -->
            <div class="glass-card p-7 cursor-pointer group hover:border-rose-500/40 transition-all duration-300" onclick="startJunkRemoval()">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center mb-4" style="background: rgba(244,63,94,0.1);">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#f43f5e" stroke-width="2"><path d="M21 4H8l-7 8 7 8h13a2 2 0 002-2V6a2 2 0 00-2-2z"/><line x1="18" y1="9" x2="12" y2="15"/><line x1="12" y1="9" x2="18" y2="15"/></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">PC Junk Removal</h3>
                <p class="text-sm text-slate-400 mb-5">Remove junk files and free up space (~35s)</p>
                <button type="button" class="w-full py-3 px-6 rounded-xl text-base font-bold text-white transition-all duration-200" style="background: linear-gradient(135deg, #f43f5e, #e11d48); box-shadow: 0 0 20px rgba(244,63,94,0.3);" onmouseover="this.style.boxShadow='0 0 30px rgba(244,63,94,0.5)'" onmouseout="this.style.boxShadow='0 0 20px rgba(244,63,94,0.3)'">
                    🗑️ Remove Junk
                </button>
            </div>

            <!-- Dashboard -->
            <div class="glass-card p-7 cursor-pointer group hover:border-violet-500/40 transition-all duration-300" onclick="navigateTo('{{ route('firewall.dashboard') }}')">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center mb-4" style="background: rgba(139,92,246,0.1);">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#8b5cf6" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Dashboard</h3>
                <p class="text-sm text-slate-400 mb-5">View network status and security overview</p>
                <button type="button" class="w-full py-3 px-6 rounded-xl text-base font-bold text-white transition-all duration-200" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); box-shadow: 0 0 20px rgba(139,92,246,0.3);" onmouseover="this.style.boxShadow='0 0 30px rgba(139,92,246,0.5)'" onmouseout="this.style.boxShadow='0 0 20px rgba(139,92,246,0.3)'">
                    📊 Open Dashboard
                </button>
            </div>
        </div>

        <!-- Features -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center py-5 px-3 rounded-xl" style="background: rgba(10,18,36,0.4); border: 1px solid rgba(0,200,255,0.1);">
                <div class="text-xs text-slate-400 mb-1">Real-time</div>
                <div class="text-base font-bold text-white">Threat Monitoring</div>
            </div>
            <div class="text-center py-5 px-3 rounded-xl" style="background: rgba(10,18,36,0.4); border: 1px solid rgba(0,200,255,0.1);">
                <div class="text-xs text-slate-400 mb-1">Advanced</div>
                <div class="text-base font-bold text-white">IP Detection</div>
            </div>
            <div class="text-center py-5 px-3 rounded-xl" style="background: rgba(10,18,36,0.4); border: 1px solid rgba(0,200,255,0.1);">
                <div class="text-xs text-slate-400 mb-1">Intelligent</div>
                <div class="text-base font-bold text-white">Speed Analysis</div>
            </div>
            <div class="text-center py-5 px-3 rounded-xl" style="background: rgba(10,18,36,0.4); border: 1px solid rgba(0,200,255,0.1);">
                <div class="text-xs text-slate-400 mb-1">System</div>
                <div class="text-base font-bold text-white">Optimization</div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden forms for POST routes -->
<form id="quickScanForm" method="POST" action="{{ route('firewall.quick-scan') }}" style="display:none">
    @csrf
</form>
<form id="fullScanForm" method="POST" action="{{ route('firewall.full-scan') }}" style="display:none">
    @csrf
</form>
<form id="cleanupScanForm" method="POST" action="{{ route('firewall.cleanup-scan') }}" style="display:none">
    @csrf
</form>
<form id="junkRemovalForm" method="POST" action="{{ route('firewall.junk-removal') }}" style="display:none">
    @csrf
</form>

<script>
    function startQuickScan() { document.getElementById('quickScanForm').submit(); }
    function startFullScan() { document.getElementById('fullScanForm').submit(); }
    function startCleanupScan() { document.getElementById('cleanupScanForm').submit(); }
    function startJunkRemoval() { document.getElementById('junkRemovalForm').submit(); }
</script>
@endsection
