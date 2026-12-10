@extends('layout')
@section('content')
{{-- Offline (live version), Apple re-skin: same elements and boxes; red 3D orb with a soft halo, card material,
     the standard accent capsule for "Retry Connection". docs/live-reskin.md --}}
<div class="w-full h-full bg-grid overflow-auto relative flex items-center justify-center">
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-slate-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-md w-full mx-auto px-6 animate-enter text-center">
        <!-- Offline Icon -->
        <div class="relative inline-block mb-6">
            <div class="w-20 h-20 rounded-full flex items-center justify-center lv-orb lv-tone-red lv-float">
                {{-- The new design's wifi.slash glyph (offline disc), at the old 40 px box --}}
                <x-live-icon name="wifi.slash" size="40" stroke="2" />
            </div>
            <div class="absolute inset-0 w-20 h-20 rounded-full border border-red-500/30 lv-halo lv-tone-red"></div>
        </div>

        <h1 class="text-2xl font-bold text-white mb-2 lv-display of-title">Network Offline</h1>
        <p class="text-red-400 text-sm font-medium mb-2">Connection to network has been lost</p>
        <p class="text-slate-500 text-xs mb-8">Application services are temporarily unavailable</p>

        <div class="glass-card p-5 mb-6">
            <div class="flex items-center justify-center gap-3 text-sm">
                <span class="w-3 h-3 rounded-full lv-dot lv-dot--live lv-tone-red"></span>
                <span class="text-white font-semibold">Disconnected</span>
            </div>
        </div>

        <button onclick="window.location.reload()" class="border rounded-full px-8 py-2.5 text-sm lv-btn of-retry">
            <span class="flex items-center gap-2">
                <x-live-icon name="arrow.clockwise" size="16" />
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
    /* Title: Apple display cut, slightly tighter tracking (the h1 is a block: its box does not follow the text) */
    .of-title { letter-spacing: -0.018em; }
    /* Retry: the standard accent capsule (600); tighter tracking keeps the old label width (box ±2 px) */
    .of-retry { font-weight: 600; letter-spacing: -0.022em; }
</style>
@endsection
