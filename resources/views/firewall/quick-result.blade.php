@extends('layout')

@section('content')
<div class="w-full h-screen bg-gradient-to-br from-slate-50 to-white flex items-center justify-center overflow-hidden relative">
    <!-- Animated background -->
    <div class="absolute inset-0 opacity-20 pointer-events-none">
        <div class="absolute w-96 h-96 bg-green-200 rounded-full blur-3xl -top-20 -left-20 opacity-20"></div>
        <div class="absolute w-96 h-96 bg-emerald-100 rounded-full blur-3xl -bottom-20 -right-20 opacity-20"></div>
    </div>

    <div class="relative z-10 max-w-lg w-full px-6">
        <div class="text-center">
            <!-- Success Icon -->
            <div class="mb-6 flex justify-center">
                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-green-100 to-emerald-50 flex items-center justify-center animate-bounce border-2 border-green-200">
                    <span class="text-5xl">✓</span>
                </div>
            </div>

            <!-- Title -->
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mb-2">Scan Complete</h1>
            <p class="text-lg text-green-700 font-semibold mb-2">No Threats Detected</p>
            <p class="text-slate-600 text-base mb-8">Your network is secure and operating normally</p>

            <!-- Stats -->
            <div class="grid grid-cols-3 gap-3 mb-8">
                <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-sm">
                    <p class="text-xs text-slate-500 font-semibold mb-1">SCAN TIME</p>
                    <p class="text-2xl font-bold text-slate-900">15s</p>
                </div>
                <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-sm">
                    <p class="text-xs text-slate-500 font-semibold mb-1">FILES</p>
                    <p class="text-2xl font-bold text-slate-900">1.2K</p>
                </div>
                <div class="bg-white rounded-lg border border-slate-200 p-4 shadow-sm">
                    <p class="text-xs text-slate-500 font-semibold mb-1">THREATS</p>
                    <p class="text-2xl font-bold text-green-600">0</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3">
                <button 
                    onclick="navigateTo('{{ route('firewall.dashboard') }}')"
                    class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all shadow-md hover:shadow-lg hover:-translate-y-0.5"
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
