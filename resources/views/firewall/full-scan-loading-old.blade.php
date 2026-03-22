@extends('layout')

@section('content')
<div class="w-full h-screen bg-gradient-to-br from-slate-50 to-white flex flex-col items-center justify-center overflow-hidden relative">
    <!-- Animated background -->
    <div class="absolute inset-0 opacity-20 pointer-events-none">
        <div class="absolute w-80 h-80 bg-purple-200 rounded-full blur-3xl -top-20 left-1/4 opacity-30"></div>
        <div class="absolute w-80 h-80 bg-blue-100 rounded-full blur-3xl -bottom-32 right-1/4 opacity-20"></div>
    </div>

    <div class="relative z-10 w-full max-w-2xl px-6 flex flex-col items-center justify-center h-full">
        <!-- Header -->
        <div class="text-center mb-8">
            <h2 class="text-4xl md:text-5xl font-bold text-slate-900 mb-2">Full Network Scan</h2>
            <p class="text-slate-600 text-base md:text-lg">Deep comprehensive security analysis...</p>
        </div>

        <!-- Scan Container -->
        <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 p-8 shadow-lg">
            <!-- Progress Section -->
            <div class="mb-6">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-sm font-semibold text-slate-700 uppercase tracking-wider">Deep Scan</span>
                    <div class="flex items-center gap-3">
                        <span class="text-3xl font-bold text-purple-600"><span id="progress">0</span>%</span>
                        <span class="px-2.5 py-1 bg-green-100 border border-green-200 rounded-full text-xs font-bold text-green-700 animate-pulse">ACTIVE</span>
                    </div>
                </div>
                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                    <div id="progressBar" class="h-full bg-gradient-to-r from-purple-400 via-purple-500 to-purple-600 w-0 transition-all duration-500 rounded-full" style="box-shadow: 0 0 20px rgba(168, 85, 247, 0.5);"></div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 gap-3 mb-6">
                <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-lg p-4 border border-green-100">
                    <p class="text-xs font-semibold text-slate-600 uppercase mb-1">Files Analyzed</p>
                    <p class="text-2xl font-bold text-emerald-700 font-mono" id="filesCount">0</p>
                </div>
                <div class="bg-gradient-to-br from-red-50 to-rose-50 rounded-lg p-4 border border-red-100">
                    <p class="text-xs font-semibold text-slate-600 uppercase mb-1">Threats</p>
                    <p class="text-2xl font-bold text-red-700 font-mono">0</p>
                </div>
            </div>

            <!-- Scan Stages -->
            <div class="bg-slate-50 rounded-lg p-4 mb-6 border border-slate-200">
                <p class="text-xs font-bold text-slate-600 uppercase mb-3 tracking-wider">Scan Stages</p>
                <div class="space-y-2">
                    <div class="flex items-center justify-between p-2 bg-white rounded border border-slate-200" id="stage-1">
                        <span class="text-xs font-medium text-slate-700">› Network Interfaces</span>
                        <div class="flex gap-1">
                            <div class="w-1 h-1 bg-green-500 rounded-full animate-bounce" style="animation-delay: 0s;"></div>
                            <div class="w-1 h-1 bg-blue-500 rounded-full animate-bounce" style="animation-delay: 0.1s;"></div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-2 bg-white rounded border border-slate-200" id="stage-2">
                        <span class="text-xs font-medium text-slate-500">✓ Ports & Services</span>
                        <span class="text-xs text-slate-400">→</span>
                    </div>
                </div>
            </div>

            <!-- Terminal Log -->
            <div class="bg-slate-900 rounded-lg p-4 mb-6 font-mono text-xs text-slate-100 space-y-1 border border-slate-800 max-h-16 overflow-hidden">
                <div class="text-slate-400">$ <span class="text-green-400">firewall</span> --full-scan --deep</div>
                <div class="text-purple-400 flex items-center">
                    █ <span class="ml-2 animate-pulse">Processing</span>
                </div>
            </div>

            <!-- Stage Indicator -->
            <div class="text-center">
                <p class="text-sm font-medium text-slate-600">
                    Stage <span class="text-purple-600 font-bold" id="stageIndicator">1/5</span> • 
                    <span id="elapsed">0</span>s elapsed • 
                    ETA <span id="eta">45</span>s
                </p>
            </div>
        </div>

        <!-- Status Dots -->
        <div class="flex justify-center gap-3 mt-8">
            <div class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse" style="animation-delay: 0s;"></div>
            <div class="w-2.5 h-2.5 bg-purple-500 rounded-full animate-pulse" style="animation-delay: 0.2s;"></div>
            <div class="w-2.5 h-2.5 bg-blue-500 rounded-full animate-pulse" style="animation-delay: 0.4s;"></div>
            <div class="w-2.5 h-2.5 bg-amber-500 rounded-full animate-pulse" style="animation-delay: 0.6s;"></div>
        </div>

        <!-- Info Text -->
        <p class="text-sm text-slate-500 mt-6 text-center">Performing comprehensive security analysis...</p>
    </div>
</div>

<style>
    @keyframes deepGlow {
        0%, 100% {
            box-shadow: 0 0 20px rgba(168, 85, 247, 0.5);
        }
        50% {
            box-shadow: 0 0 30px rgba(168, 85, 247, 0.7);
        }
    }
</style>

<script>
    // Simulate full scan
    let progress = 0;
    let elapsed = 0;
    let filesScanned = 0;
    let currentStage = 1;

    setInterval(() => {
        if (progress < 100) {
            progress += Math.random() * 8;
            if (progress > 100) progress = 100;
            
            document.getElementById('progress').textContent = Math.floor(progress);
            document.getElementById('progressBar').style.width = progress + '%';
            
            filesScanned = Math.floor(progress * 245);
            document.getElementById('filesCount').textContent = filesScanned.toLocaleString();
            
            // Update stage
            if (progress > 20 && currentStage === 1) {
                currentStage = 2;
                document.getElementById('stage-1').innerHTML = '<span class="text-xs font-medium text-slate-700">✓ Network Interfaces</span><span class="text-xs text-slate-400">completed</span>';
                document.getElementById('stage-2').innerHTML = '<span class="text-xs font-medium text-slate-700">› Ports & Services</span><div class="flex gap-1"><div class="w-1 h-1 bg-green-500 rounded-full animate-bounce" style="animation-delay: 0s;"></div><div class="w-1 h-1 bg-blue-500 rounded-full animate-bounce" style="animation-delay: 0.1s;"></div></div>';
                document.getElementById('stageIndicator').textContent = '2/5';
            }
        }
    }, 400);

    setInterval(() => {
        elapsed++;
        const remaining = Math.max(45 - elapsed, 0);
        document.getElementById('elapsed').textContent = elapsed;
        document.getElementById('eta').textContent = remaining;
        
        if (progress >= 100 && elapsed > 3) {
            setTimeout(() => {
                window.location.href = '{{ route('firewall.full-result') }}';
            }, 1000);
        }
    }, 1000);
</script>
@endsection
