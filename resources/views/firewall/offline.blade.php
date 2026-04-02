@extends('layout')
@section('content')
<div class="w-full h-full bg-grid overflow-auto relative flex items-center justify-center">
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-red-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-md w-full mx-auto px-6 animate-enter text-center">
        <!-- Offline Icon -->
        <div class="relative inline-block mb-6">
            <div class="w-20 h-20 rounded-full flex items-center justify-center" style="background: radial-gradient(circle, rgba(239,68,68,0.15) 0%, transparent 70%);">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="1" y1="1" x2="23" y2="23"/>
                    <path d="M16.72 11.06A10.94 10.94 0 0119 12.55"/>
                    <path d="M5 12.55a10.94 10.94 0 015.17-2.39"/>
                    <path d="M10.71 5.05A16 16 0 0122.56 9"/>
                    <path d="M1.42 9a15.91 15.91 0 014.7-2.88"/>
                    <path d="M8.53 16.11a6 6 0 016.95 0"/>
                    <line x1="12" y1="20" x2="12.01" y2="20"/>
                </svg>
            </div>
            <div class="absolute inset-0 w-20 h-20 rounded-full border border-red-500/30" style="animation: pulse-ring 2s ease-out infinite;"></div>
        </div>

        <h1 class="text-2xl font-bold text-white mb-2">Network Offline</h1>
        <p class="text-red-400 text-sm mb-2">Connection to network has been lost</p>
        <p class="text-slate-500 text-xs mb-8">Application services are temporarily unavailable</p>

        <div class="glass-card p-5 mb-6" style="border-color: rgba(239,68,68,0.15);">
            <div class="flex items-center justify-center gap-3 text-sm">
                <span class="w-3 h-3 rounded-full bg-red-500" style="box-shadow: 0 0 8px rgba(239,68,68,0.6);"></span>
                <span class="text-slate-300">Disconnected</span>
            </div>
        </div>

        <button onclick="window.location.reload()" class="btn-cyan px-8 py-2.5 text-sm">
            <span class="flex items-center gap-2">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 4v6h-6"/><path d="M1 20v-6h6"/><path d="M3.51 9a9 9 0 0114.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0020.49 15"/></svg>
                Retry Connection
            </span>
        </button>
    </div>
</div>

<style>
    @keyframes fadeOutPage {
        0% { opacity: 1; }
        80% { opacity: 1; }
        100% { opacity: 0; }
    }
</style>
@endsection
