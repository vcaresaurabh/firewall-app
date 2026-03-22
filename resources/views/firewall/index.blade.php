@extends('layout')

@section('content')
<div class="w-full h-screen bg-gradient-to-br from-slate-50 via-white to-blue-50 flex flex-col items-center justify-center overflow-hidden relative">
    <!-- Animated background elements -->
    <div class="absolute inset-0 opacity-30 pointer-events-none">
        <div class="absolute w-96 h-96 bg-blue-200 rounded-full blur-3xl -top-20 -left-20 opacity-20"></div>
        <div class="absolute w-96 h-96 bg-purple-200 rounded-full blur-3xl -bottom-20 -right-20 opacity-20"></div>
    </div>

    <!-- Main Content -->
    <div class="relative z-10 w-full max-w-4xl px-6 mx-auto">
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-5xl md:text-6xl font-bold text-slate-900 mb-4 tracking-tight">Network Guard</h1>
            <p class="text-xl text-slate-600 font-medium max-w-2xl mx-auto leading-relaxed">
                Advanced security scanning for your network infrastructure
            </p>
        </div>

        <!-- Scan Options Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-2xl mx-auto">
            <!-- Quick Scan Card -->
            <button 
                onclick="startQuickScan()"
                class="group relative overflow-hidden rounded-2xl bg-white border border-slate-200 p-8 shadow-md hover:shadow-xl transition-all duration-300 hover:border-blue-300 hover:-translate-y-1"
            >
                <!-- Gradient overlay on hover -->
                <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                
                <div class="relative z-10">
                    <!-- Icon -->
                    <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-blue-100 to-blue-50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <span class="text-3xl">⚡</span>
                    </div>
                    
                    <!-- Content -->
                    <h2 class="text-2xl font-bold text-slate-900 mb-2">Quick Scan</h2>
                    <p class="text-slate-600 text-sm mb-4 leading-relaxed">
                        Fast security analysis of critical network components
                    </p>
                    
                    <!-- Duration -->
                    <div class="flex items-center space-x-2 text-blue-600 font-medium text-sm">
                        <span>⏱️</span>
                        <span>~15 seconds</span>
                    </div>
                    
                    <!-- Arrow -->
                    <div class="mt-6 flex items-center text-blue-600 font-semibold group-hover:gap-2 transition-all">
                        <span>Start Scan</span>
                        <span class="text-xl group-hover:translate-x-1 transition-transform">→</span>
                    </div>
                </div>
            </button>

            <!-- Full Scan Card -->
            <button 
                onclick="startFullScan()"
                class="group relative overflow-hidden rounded-2xl bg-white border border-slate-200 p-8 shadow-md hover:shadow-xl transition-all duration-300 hover:border-purple-300 hover:-translate-y-1"
            >
                <!-- Gradient overlay on hover -->
                <div class="absolute inset-0 bg-gradient-to-br from-purple-50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                
                <div class="relative z-10">
                    <!-- Icon -->
                    <div class="w-16 h-16 rounded-xl bg-gradient-to-br from-purple-100 to-purple-50 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <span class="text-3xl">🔍</span>
                    </div>
                    
                    <!-- Content -->
                    <h2 class="text-2xl font-bold text-slate-900 mb-2">Full Scan</h2>
                    <p class="text-slate-600 text-sm mb-4 leading-relaxed">
                        Comprehensive deep network analysis with detailed reporting
                    </p>
                    
                    <!-- Duration -->
                    <div class="flex items-center space-x-2 text-purple-600 font-medium text-sm">
                        <span>⏱️</span>
                        <span>~45 seconds</span>
                    </div>
                    
                    <!-- Arrow -->
                    <div class="mt-6 flex items-center text-purple-600 font-semibold group-hover:gap-2 transition-all">
                        <span>Start Scan</span>
                        <span class="text-xl group-hover:translate-x-1 transition-transform">→</span>
                    </div>
                </div>
            </button>
        </div>

        <!-- Features Row -->
        <div class="mt-16 grid grid-cols-3 gap-4 max-w-2xl mx-auto">
            <div class="text-center">
                <div class="text-2xl mb-2">🛡️</div>
                <p class="text-sm font-medium text-slate-700">Real-time</p>
                <p class="text-xs text-slate-500">Protection</p>
            </div>
            <div class="text-center">
                <div class="text-2xl mb-2">📊</div>
                <p class="text-sm font-medium text-slate-700">Detailed</p>
                <p class="text-xs text-slate-500">Reports</p>
            </div>
            <div class="text-center">
                <div class="text-2xl mb-2">🔒</div>
                <p class="text-sm font-medium text-slate-700">Secure</p>
                <p class="text-xs text-slate-500">Encrypted</p>
            </div>
        </div>
    </div>
</div>

<script>
    function startQuickScan() {
        const content = document.getElementById('app');
        content.classList.add('page-exit-active');
        setTimeout(() => {
            window.location.href = '{{ route('firewall.quick-scan-progress') }}';
        }, 300);
    }

    function startFullScan() {
        const content = document.getElementById('app');
        content.classList.add('page-exit-active');
        setTimeout(() => {
            window.location.href = '{{ route('firewall.full-scan-progress') }}';
        }, 300);
    }
</script>
@endsection
