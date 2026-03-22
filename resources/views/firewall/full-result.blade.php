@extends('layout')

@section('content')
<div class="w-full h-screen bg-gradient-to-br from-slate-50 to-white flex items-center justify-center overflow-hidden relative">
    <!-- Animated background -->
    <div class="absolute inset-0 opacity-20 pointer-events-none">
        <div class="absolute w-96 h-96 bg-green-200 rounded-full blur-3xl -top-20 -left-20 opacity-20"></div>
        <div class="absolute w-96 h-96 bg-emerald-100 rounded-full blur-3xl -bottom-20 -right-20 opacity-20"></div>
    </div>

    <div class="relative z-10 max-w-2xl w-full px-6">
        <div class="text-center">
            <!-- Success Icon -->
            <div class="mb-6 flex justify-center">
                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-green-100 to-emerald-50 flex items-center justify-center animate-bounce border-2 border-green-200 shadow-lg">
                    <span class="text-6xl">✓</span>
                </div>
            </div>

            <!-- Title & Message -->
            <h1 class="text-5xl md:text-6xl font-bold text-transparent bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text mb-3">SCAN COMPLETE</h1>
            <p class="text-2xl font-bold text-green-700 mb-2">No Threats Found</p>
            <p class="text-slate-600 text-lg mb-10 max-w-lg mx-auto">
                Comprehensive network analysis completed successfully. All systems are secure and operating optimally.
            </p>

            <!-- Detailed Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-8">
                <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-sm hover:shadow-md transition-all">
                    <p class="text-xs text-slate-500 font-bold uppercase mb-1">Scan Time</p>
                    <p class="text-2xl md:text-3xl font-bold text-slate-900">45s</p>
                </div>
                <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-sm hover:shadow-md transition-all">
                    <p class="text-xs text-slate-500 font-bold uppercase mb-1">Files</p>
                    <p class="text-2xl md:text-3xl font-bold text-slate-900">24.5K</p>
                </div>
                <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-sm hover:shadow-md transition-all">
                    <p class="text-xs text-slate-500 font-bold uppercase mb-1">Threats</p>
                    <p class="text-2xl md:text-3xl font-bold text-red-600">0</p>
                </div>
                <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-sm hover:shadow-md transition-all">
                    <p class="text-xs text-slate-500 font-bold uppercase mb-1">Status</p>
                    <p class="text-2xl md:text-3xl font-bold text-green-600">SAFE</p>
                </div>
            </div>

            <!-- Security Report -->
            <div class="bg-white rounded-lg border border-slate-200 p-6 shadow-sm mb-8 text-left">
                <h3 class="text-sm font-bold text-slate-900 uppercase mb-4 tracking-wider">Security Report</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0">
                        <span class="text-sm text-slate-700">Network Interfaces</span>
                        <span class="text-green-600 font-semibold">✓ Secure</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0">
                        <span class="text-sm text-slate-700">Open Ports</span>
                        <span class="text-green-600 font-semibold">✓ Verified</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0">
                        <span class="text-sm text-slate-700">Firewall Rules</span>
                        <span class="text-green-600 font-semibold">✓ Active</span>
                    </div>
                    <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0">
                        <span class="text-sm text-slate-700">Encryption</span>
                        <span class="text-green-600 font-semibold">✓ Validated</span>
                    </div>
                    <div class="flex items-center justify-between py-2">
                        <span class="text-sm text-slate-700">Vulnerabilities</span>
                        <span class="text-green-600 font-semibold">✓ Clear</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3">
                <button 
                    onclick="navigateTo('{{ route('firewall.dashboard') }}')"
                    class="flex-1 px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5"
                >
                    Go to Dashboard
                </button>
                <button 
                    onclick="navigateTo('{{ route('firewall.index') }}')"
                    class="flex-1 px-6 py-3 bg-slate-100 hover:bg-slate-200 text-slate-900 font-semibold rounded-lg transition-all border border-slate-200"
                >
                    New Scan
                </button>
            </div>

            <!-- Auto redirect -->
            <p class="text-xs text-slate-500 mt-6 animate-pulse">
                Redirecting in <span id="countdown" class="font-semibold">5</span> seconds...
            </p>
        </div>
    </div>
</div>

<script>
    let countdown = 5;
    const countdownElement = document.getElementById('countdown');
    
    const interval = setInterval(() => {
        countdown--;
        countdownElement.textContent = countdown;
        
        if (countdown <= 0) {
            clearInterval(interval);
            window.location.href = '{{ route('firewall.dashboard') }}';
        }
    }, 1000);

    function navigateTo(url) {
        clearInterval(interval);
        const content = document.getElementById('app');
        content.classList.add('page-exit-active');
        setTimeout(() => {
            window.location.href = url;
        }, 300);
    }
</script>
@endsection
