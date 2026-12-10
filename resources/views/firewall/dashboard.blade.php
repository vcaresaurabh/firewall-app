@extends('layout')
@section('content')
{{--
    Dashboard (live version), Apple re-skin. Same sections, order, grid and card sizes as the live page:
    header · 3 status cards · 3 protection cards · threat log / IP map / network info · speed test / traffic /
    threat summary · action buttons.
    Approved changes (user, 2026-11-03): the header gets a 3D security emblem beside the title (Apple display
    type, Title Case), a live status capsule ("Updated just now" ticker) and a standard Home button; status cards
    get depth tiles with motion. Demo numbers are live (data-live, resources/js/live-data.js); the network info
    and speed test stay real. Page styles: the dh-* block at the end of this section. docs/live-reskin.md.
--}}
<div class="w-full h-full bg-grid overflow-auto relative">
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-20 right-20 w-72 h-72 bg-slate-500/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 left-20 w-64 h-64 bg-slate-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 py-8 animate-enter">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8 dh-head">
            <div class="dh-brand">
                {{-- Security emblem: the shared brand tile (components/live-emblem.blade.php), 64 px (56 px on phones) --}}
                <x-live-emblem class="dh-emblem" />
                <h1 class="font-bold lv-display dh-title">Home Network Firewall Security</h1>
                <p class="text-sm mt-1 dh-sub">REAL-TIME NETWORK SECURITY MONITORING</p>
            </div>
            <div class="flex items-center gap-4 dh-head__actions">
                {{-- Live status capsule: pinging dot with a ripple ring, light sweep, "Updated …" ticker (script below) --}}
                <div class="flex items-center gap-2 px-4 py-2 rounded-full border dh-status lv-tone-green" role="status">
                    <span class="w-2.5 h-2.5 rounded-full lv-dot lv-dot--live dh-status__dot"></span>
                    <span class="text-sm font-semibold dh-status__label">STATUS: ACTIVE</span>
                    <span class="dh-status__sep" aria-hidden="true"></span>
                    <span class="dh-status__tick" id="dash-updated">Updated just now</span>
                </div>
                <button onclick="navigateTo('{{ route('firewall.index') }}')" class="px-5 py-2.5 rounded-full text-sm font-semibold text-white border lv-btn lv-btn--glass">Home</button>
            </div>
        </div>

        <!-- Top Row: Security Status Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
            <!-- Firewall ENABLED -->
            <div class="glass-card p-5 dh-card lv-tone-green">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center lv-tile lv-tone-green lv-pop dh-tile" style="--d: 260ms; --ring: 1.1s">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path class="dh-echo" d="M12 2.5 4.5 5.5v6c0 4.6 3.2 8.6 7.5 10 4.3-1.4 7.5-5.4 7.5-10v-6Z"/><path d="M12 2.5 4.5 5.5v6c0 4.6 3.2 8.6 7.5 10 4.3-1.4 7.5-5.4 7.5-10v-6Z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs lv-eyebrow">Firewall</p>
                            <p class="text-lg dh-value lv-text-tone">ENABLED</p>
                        </div>
                    </div>
                    <span class="w-3 h-3 rounded-full lv-dot lv-dot--live dh-dot" style="--dd: 0s"></span>
                </div>
                <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full lv-meter lv-grow-x dh-meter" style="width:100%; --d: 520ms;"></div></div>
            </div>

            <!-- Encryption AES-256 -->
            <div class="glass-card p-5 dh-card lv-tone-accent">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center lv-tile lv-tone-cyan lv-pop dh-tile" style="--d: 340ms; --ring: 1.7s">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path class="dh-shackle" d="M7.5 10.5V8a4.5 4.5 0 0 1 9 0v2.5"/><path d="M6.5 10.5h11a1.5 1.5 0 0 1 1.5 1.5v7a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 5 19v-7a1.5 1.5 0 0 1 1.5-1.5Z M12 14.5v2"/></svg>
                        </div>
                        <div>
                            <p class="text-xs lv-eyebrow">Encryption</p>
                            <p class="text-lg dh-value lv-text-tone">AES-256</p>
                        </div>
                    </div>
                    <span class="w-3 h-3 rounded-full lv-dot lv-dot--live dh-dot" style="--dd: .4s"></span>
                </div>
                <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full lv-meter lv-grow-x dh-meter" style="width:100%; --d: 600ms;"></div></div>
            </div>

            <!-- Anti hacking -->
            <div class="glass-card p-5 dh-card lv-tone-green">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center lv-tile lv-tone-green lv-pop dh-tile" style="--d: 420ms; --ring: 2.3s">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 20.5a8.5 8.5 0 1 0 0-17 8.5 8.5 0 0 0 0 17Z M3.5 12h17"/><path class="dh-meridian" d="M12 3.5c2.3 2.3 3.5 5.2 3.5 8.5s-1.2 6.2-3.5 8.5c-2.3-2.3-3.5-5.2-3.5-8.5s1.2-6.2 3.5-8.5Z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs lv-eyebrow">Anti Hacking</p>
                            <p class="text-lg dh-value lv-text-tone">ON</p>
                        </div>
                    </div>
                    <span class="w-3 h-3 rounded-full lv-dot lv-dot--live dh-dot" style="--dd: .8s"></span>
                </div>
                <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full lv-meter lv-grow-x dh-meter" style="width:100%; --d: 680ms;"></div></div>
            </div>
        </div>

        <!-- Protection Status Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
            <!-- Spyware & Malware Protection -->
            <div class="glass-card p-5 dh-card lv-tone-green">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center lv-tile lv-tone-green lv-pop dh-tile" style="--d: 500ms; --ring: 1.4s">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><g class="dh-wiggle"><path d="M9 7.5a3 3 0 0 1 6 0 M7.5 10h9v4.5a4.5 4.5 0 0 1-9 0Z M12 10v9 M3.5 13.5h4 M16.5 13.5h4 M4.5 8.5l3 1.75 M19.5 8.5l-3 1.75 M4.5 19l3-2 M19.5 19l-3-2"/></g></svg>
                        </div>
                        <div>
                            <p class="text-xs lv-eyebrow">Spyware & Malware Protection</p>
                            <p class="text-lg dh-value lv-text-tone">ON</p>
                        </div>
                    </div>
                    <span class="w-3 h-3 rounded-full lv-dot lv-dot--live dh-dot" style="--dd: 1.2s"></span>
                </div>
                <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full lv-meter lv-grow-x dh-meter" style="width:100%; --d: 760ms;"></div></div>
            </div>

            <!-- Virus Protection -->
            <div class="glass-card p-5 dh-card lv-tone-green">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center lv-tile lv-tone-green lv-pop dh-tile" style="--d: 580ms; --ring: 2s">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><g class="dh-turn"><path d="M12 16.5a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Z M12 3v4.5 M12 16.5V21 M3 12h4.5 M16.5 12H21 M5.6 5.6l2.9 2.9 M15.5 15.5l2.9 2.9 M5.6 18.4l2.9-2.9 M15.5 8.5l2.9-2.9 M10.75 3h2.5 M10.75 21h2.5 M3 10.75v2.5 M21 10.75v2.5"/></g></svg>
                        </div>
                        <div>
                            <p class="text-xs lv-eyebrow">Virus Protection</p>
                            <p class="text-lg dh-value lv-text-tone">ON</p>
                        </div>
                    </div>
                    <span class="w-3 h-3 rounded-full lv-dot lv-dot--live dh-dot" style="--dd: 1.6s"></span>
                </div>
                <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full lv-meter lv-grow-x dh-meter" style="width:100%; --d: 840ms;"></div></div>
            </div>

            <!-- Trojan Protection -->
            <div class="glass-card p-5 dh-card lv-tone-green">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center lv-tile lv-tone-green lv-pop dh-tile" style="--d: 660ms; --ring: 2.6s">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2.5 4.5 5.5v6c0 4.6 3.2 8.6 7.5 10 4.3-1.4 7.5-5.4 7.5-10v-6Z"/><path class="dh-check" pathLength="1" d="M8.6 12.2l2.3 2.3 4.5-4.7"/></svg>
                        </div>
                        <div>
                            <p class="text-xs lv-eyebrow">Trojan Protection</p>
                            <p class="text-lg dh-value lv-text-tone">ON</p>
                        </div>
                    </div>
                    <span class="w-3 h-3 rounded-full lv-dot lv-dot--live dh-dot" style="--dd: 2s"></span>
                </div>
                <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full lv-meter lv-grow-x dh-meter" style="width:100%; --d: 920ms;"></div></div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
            <!-- Threat Log (Left Column) -->
            <div class="glass-card p-5">
                <h3 class="text-base text-white mb-4 flex items-center gap-2 lv-title dh-h dh-h--count">
                    <x-live-icon name="nosign" size="18" class="lv-glyph lv-tone-red" />
                    Foreign Address Blocked
                    {{-- Live count (user request): foreign addresses blocked today, a subset of "Threats Blocked Today".
                         It never self-ticks (step 0); the feed below bumps it +1 with each new row, together with
                         #threats-blocked, so both numbers and the list stay consistent. Words drop as the card narrows. --}}
                    <span class="text-xs px-2 py-0.5 rounded-full ml-auto lv-badge lv-tone-gray dh-count" title="Foreign addresses blocked today"><span class="dh-count__n" id="foreign-blocked" data-live="counter" data-step="0" data-interval="60000" data-max="9999">312</span><span class="dh-count__unit"> blocked</span><span class="dh-count__day"> today</span></span>
                </h3>
                {{-- Live feed: a new blocked address arrives every 8-14 s (newest first, list stays 5 rows) and bumps "Threats Blocked Today" --}}
                <div class="space-y-2 max-h-64 overflow-y-auto dh-scroll" data-live="feed" data-feed="threats" data-interval="8000-14000" data-bump="#threats-blocked,#foreign-blocked">
                    <div class="flex items-center justify-between py-2 px-3 rounded-lg border lv-inset dh-row">
                        <div>
                            <p class="text-xs text-slate-400 lv-mono" data-slot="time">14:23:01</p>
                            <p class="text-xs text-white font-semibold" data-slot="attack">DDoS Attack</p>
                            <p class="text-xs text-slate-500 font-mono" data-slot="ip">192.168.1.105</p>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded-full lv-badge lv-tone-red">BLOCKED</span>
                    </div>
                    <div class="flex items-center justify-between py-2 px-3 rounded-lg border lv-inset dh-row">
                        <div>
                            <p class="text-xs text-slate-400 lv-mono" data-slot="time">14:21:45</p>
                            <p class="text-xs text-white font-semibold" data-slot="attack">SQL Injection</p>
                            <p class="text-xs text-slate-500 font-mono" data-slot="ip">10.0.0.42</p>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded-full lv-badge lv-tone-red">BLOCKED</span>
                    </div>
                    <div class="flex items-center justify-between py-2 px-3 rounded-lg border lv-inset dh-row">
                        <div>
                            <p class="text-xs text-slate-400 lv-mono" data-slot="time">14:19:33</p>
                            <p class="text-xs text-white font-semibold" data-slot="attack">Port Scanning</p>
                            <p class="text-xs text-slate-500 font-mono" data-slot="ip">172.16.0.88</p>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded-full lv-badge lv-tone-red">BLOCKED</span>
                    </div>
                    <div class="flex items-center justify-between py-2 px-3 rounded-lg border lv-inset dh-row">
                        <div>
                            <p class="text-xs text-slate-400 lv-mono" data-slot="time">14:17:12</p>
                            <p class="text-xs text-white font-semibold" data-slot="attack">Brute Force</p>
                            <p class="text-xs text-slate-500 font-mono" data-slot="ip">203.0.113.55</p>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded-full lv-badge lv-tone-red">BLOCKED</span>
                    </div>
                    <div class="flex items-center justify-between py-2 px-3 rounded-lg border lv-inset dh-row">
                        <div>
                            <p class="text-xs text-slate-400 lv-mono" data-slot="time">14:15:08</p>
                            <p class="text-xs text-white font-semibold" data-slot="attack">XSS Attack</p>
                            <p class="text-xs text-slate-500 font-mono" data-slot="ip">198.51.100.23</p>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded-full lv-badge lv-tone-red">BLOCKED</span>
                    </div>
                </div>
            </div>

            <!-- Global IP Address Map (Center) -->
            <div class="glass-card p-5">
                <h3 class="text-base text-white mb-4 flex items-center gap-2 lv-title dh-h">
                    <x-live-icon name="globe" size="18" class="lv-glyph lv-tone-accent" />
                    Global IP Map
                </h3>
                {{-- Dotted world (kit dot map, warped so each node sits on its city) + flowing links + depth nodes with pulse rings --}}
                <div class="relative rounded-xl overflow-hidden border lv-map dh-map" style="height: 240px;">
                    <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="w-full h-full dh-links" aria-hidden="true" focusable="false">
                        <path d="M26.7 32.5Q38 13 49.7 27.5"/>
                        <path d="M49.7 27.5Q66 9 79.7 34.5"/>
                        <path d="M49.7 27.5Q57 33 56.7 47.5"/>
                        <path d="M56.7 47.5Q75 50 81.7 72.5"/>
                    </svg>
                    <!-- Active nodes -->
                    <div class="absolute" style="top:30%; left:25%;"><div class="w-3 h-3 rounded-full dh-node lv-tone-accent" style="--ping: 0s;"></div><span class="text-xs absolute whitespace-nowrap dh-node__label" style="top:-1px; left:17px;">New York</span></div>
                    <div class="absolute" style="top:25%; left:48%;"><div class="w-3 h-3 rounded-full dh-node lv-tone-accent" style="--ping: .5s;"></div><span class="text-xs absolute whitespace-nowrap dh-node__label" style="top:-1px; left:17px;">London</span></div>
                    <div class="absolute" style="top:32%; left:78%;"><div class="w-3 h-3 rounded-full dh-node lv-tone-accent" style="--ping: 1s;"></div><span class="text-xs absolute whitespace-nowrap dh-node__label" style="top:-1px; right:17px;">Tokyo</span></div>
                    <div class="absolute" style="top:70%; left:80%;"><div class="w-3 h-3 rounded-full dh-node lv-tone-green" style="--ping: 1.5s;"></div><span class="text-xs absolute whitespace-nowrap dh-node__label" style="top:-1px; right:17px;">Sydney</span></div>
                    <div class="absolute" style="top:45%; left:55%;"><div class="w-3 h-3 rounded-full dh-node lv-tone-indigo" style="--ping: .7s;"></div><span class="text-xs absolute whitespace-nowrap dh-node__label" style="top:-1px; left:17px;">Mumbai</span></div>
                </div>
            </div>

            <!-- Network Information (Right Column): real data, styling only -->
            <div class="glass-card p-5" data-real>
                <h3 class="text-base text-white mb-4 flex items-center gap-2 lv-title dh-h">
                    <x-live-icon name="wifi" size="18" class="lv-glyph lv-tone-accent" />
                    Network Info
                </h3>
                <div class="space-y-2">
                    <div class="flex justify-between items-center py-2 border-b border-slate-800/50">
                        <span class="text-xs text-slate-400">Private IP</span>
                        <span class="text-xs font-mono text-white" id="ip-display">{{ $ip ?? 'Detecting...' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-800/50">
                        <span class="text-xs text-slate-400">ISP</span>
                        <span class="text-xs text-white font-medium" id="isp-display">{{ $isp ?? 'Detecting...' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-800/50">
                        <span class="text-xs text-slate-400">Location</span>
                        <span class="text-xs text-white font-medium" id="location-display">{{ $city ?? '' }}{{ $city && $state ? ', ' : '' }}{{ $state ?? '' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-800/50">
                        <span class="text-xs text-slate-400">Country</span>
                        <span class="text-xs text-white font-medium" id="country-display">{{ $country ?? 'Detecting...' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-800/50">
                        <span class="text-xs text-slate-400">Coordinates</span>
                        <span class="text-xs font-mono text-slate-400" id="coords-display">{{ ($latitude ?? 0) != 0 ? number_format($latitude, 4) . ', ' . number_format($longitude, 4) : 'Pending...' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-xs text-slate-400">Source</span>
                        <span class="text-xs font-semibold lv-text-tone" id="geo-source">@if (($geo_source ?? '') === 'browser')<x-live-icon name="pin" size="12" /> GPS @else<x-live-icon name="globe" size="12" /> IP-based @endif</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Row: Speed Test + Stats -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
            <!-- Speedtest Tracker: real measurement (SpeedTracker), styling only -->
            <div class="glass-card p-5" data-real>
                <h3 class="text-base text-white mb-4 flex items-center gap-2 lv-title dh-h">
                    <x-live-icon name="speedometer" size="18" class="lv-glyph lv-tone-accent" />
                    Speed Test
                    <span class="text-xs px-2 py-0.5 rounded-full ml-auto lv-badge lv-tone-accent dh-badge" id="speed-status">Ready</span>
                </h3>
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div class="p-3 rounded-xl text-center lv-inset lv-tone-accent">
                        <p class="text-xs text-slate-400 mb-1">Download</p>
                        <p class="text-xl font-bold lv-text-tone dh-figure" id="download-speed">--</p>
                        <p class="text-xs text-slate-500">Mbps</p>
                    </div>
                    <div class="p-3 rounded-xl text-center lv-inset lv-tone-indigo">
                        <p class="text-xs text-slate-400 mb-1">Upload</p>
                        <p class="text-xl font-bold lv-text-tone dh-figure" id="upload-speed">--</p>
                        <p class="text-xs text-slate-500">Mbps</p>
                    </div>
                </div>
                <div class="space-y-2 mb-3">
                    <div class="flex justify-between items-center py-1 border-b border-slate-800/50">
                        <span class="text-xs text-slate-400">Latency</span>
                        <span class="text-xs text-white font-medium" id="latency-display">--</span>
                    </div>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs text-slate-400">Connection</span>
                        <span class="text-xs text-emerald-400 font-semibold" id="connection-type">Idle</span>
                    </div>
                </div>
                <div class="h-1 rounded-full bg-slate-800 overflow-hidden mb-3" id="speed-progress-wrap" style="display:none;">
                    <div class="h-full rounded-full progress-glow lv-meter" style="width:0%;" id="speed-progress-bar"></div>
                </div>
                <button onclick="runSpeedTest()" class="w-full py-2.5 px-4 rounded-full text-sm font-semibold flex items-center justify-center gap-2 border lv-btn lv-btn--tinted" id="speed-btn">
                    <x-live-icon name="speedometer" size="16" />
                    Run Speed Test
                </button>
            </div>

            <!-- Network Traffic / Active Nodes -->
            <div class="glass-card p-5">
                <h3 class="text-base text-white mb-4 lv-title dh-h">
                    Network Traffic
                </h3>
                <!-- Live traffic chart: bars shift left every 3.4 s, the newest bar drives Bandwidth -->
                <div class="flex items-end gap-1 h-32 mb-4 px-2 dh-bars" data-live="series" data-min="30" data-max="94" data-interval="3400" data-peak data-live-out="#dash-bandwidth" data-out-scale="0.03" data-out-decimals="1">
                    <div class="flex-1 rounded-t-md lv-bar lv-grow-y" style="height:45%; --d: 300ms;"></div>
                    <div class="flex-1 rounded-t-md lv-bar lv-grow-y" style="height:65%; --d: 340ms;"></div>
                    <div class="flex-1 rounded-t-md lv-bar lv-grow-y" style="height:35%; --d: 380ms;"></div>
                    <div class="flex-1 rounded-t-md lv-bar lv-grow-y" style="height:80%; --d: 420ms;"></div>
                    <div class="flex-1 rounded-t-md lv-bar lv-grow-y" style="height:55%; --d: 460ms;"></div>
                    <div class="flex-1 rounded-t-md lv-bar lv-grow-y" style="height:70%; --d: 500ms;"></div>
                    <div class="flex-1 rounded-t-md lv-bar lv-grow-y" style="height:40%; --d: 540ms;"></div>
                    <div class="flex-1 rounded-t-md lv-bar lv-grow-y" style="height:90%; --d: 580ms;"></div>
                    <div class="flex-1 rounded-t-md lv-bar lv-grow-y" style="height:60%; --d: 620ms;"></div>
                    <div class="flex-1 rounded-t-md lv-bar lv-grow-y" style="height:50%; --d: 660ms;"></div>
                    <div class="flex-1 rounded-t-md lv-bar lv-grow-y" style="height:75%; --d: 700ms;"></div>
                    <div class="flex-1 rounded-t-md lv-bar lv-grow-y" style="height:85%; --d: 740ms;"></div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 rounded-xl text-center border lv-inset">
                        <p class="text-xs text-slate-400 mb-1">Active Nodes</p>
                        <p class="text-2xl font-bold lv-text-tone lv-num dh-figure" data-live="value" data-min="41" data-max="53" data-decimals="0" data-interval="3000-6000">47</p>
                    </div>
                    <div class="p-3 rounded-xl text-center border lv-inset">
                        <p class="text-xs text-slate-400 mb-1">Bandwidth</p>
                        <p class="text-2xl font-bold lv-text-tone lv-num dh-figure" id="dash-bandwidth">2.4 <span class="text-sm font-semibold">GB/s</span></p>
                    </div>
                </div>
            </div>

            <!-- Threats Detected Summary -->
            <div class="glass-card p-5">
                <h3 class="text-base text-white mb-4 lv-title dh-h">
                    Threat Summary
                </h3>
                <div class="space-y-3 mb-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-400">Threats Blocked Today</span>
                        <span class="text-lg font-bold text-emerald-400 lv-num dh-figure" id="threats-blocked" data-live="counter" data-step="1-2" data-interval="5000-9000" data-max="9999" data-live-bar="#blocked-bar" data-bar-max="900">847</span>
                    </div>
                    <div class="h-1 rounded-full bg-slate-800"><div id="blocked-bar" class="h-full rounded-full lv-meter lv-tone-green dh-meter" style="width:94%;"></div></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-400">Malware Detected</span>
                        <span class="text-lg font-bold text-rose-400 lv-num dh-figure" data-live="value" data-min="8" data-max="17" data-decimals="0" data-interval="3000-6000" data-live-bar="#malware-bar" data-bar-max="100">12</span>
                    </div>
                    <div class="h-1 rounded-full bg-slate-800"><div id="malware-bar" class="h-full rounded-full lv-meter lv-tone-red dh-meter" style="width:12%;"></div></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-400">Suspicious IPs</span>
                        <span class="text-lg font-bold text-amber-400 lv-num dh-figure" data-live="value" data-min="17" data-max="30" data-decimals="0" data-interval="3000-6000" data-live-bar="#suspicious-bar" data-bar-max="100">23</span>
                    </div>
                    <div class="h-1 rounded-full bg-slate-800"><div id="suspicious-bar" class="h-full rounded-full lv-meter lv-tone-yellow dh-meter" style="width:23%;"></div></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-400">Protection Rate</span>
                        <span class="text-lg font-bold text-cyan-400 lv-num dh-figure" data-live="percent" data-min="99.6" data-max="99.9" data-interval="3000-6000" data-live-bar="#rate-bar">99.8%</span>
                    </div>
                    <div class="h-1 rounded-full bg-slate-800"><div id="rate-bar" class="h-full rounded-full lv-meter lv-tone-accent dh-meter" style="width:99.8%;"></div></div>
                </div>
            </div>
        </div>

        <!-- Action Buttons - Large and Accessible (every scan action is the same accent capsule; Refresh is secondary) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 dh-cta">
            <form method="POST" action="{{ route('firewall.quick-scan') }}">
                @csrf
                <button type="submit" class="w-full py-4 px-5 rounded-full text-base font-semibold text-white flex items-center justify-center gap-2 lv-btn">
                    <x-live-icon name="bolt" size="18" /> Quick Scan
                </button>
            </form>
            <form method="POST" action="{{ route('firewall.full-scan') }}">
                @csrf
                <button type="submit" class="w-full py-4 px-5 rounded-full text-base font-semibold text-white flex items-center justify-center gap-2 lv-btn">
                    <x-live-icon name="magnifier" size="18" /> Full Scan
                </button>
            </form>
            <form method="POST" action="{{ route('firewall.cleanup-scan') }}">
                @csrf
                <button type="submit" class="w-full py-4 px-5 rounded-full text-base font-semibold text-white flex items-center justify-center gap-2 lv-btn">
                    <x-live-icon name="sparkles" size="18" /> Clean Up
                </button>
            </form>
            <form method="POST" action="{{ route('firewall.junk-removal') }}">
                @csrf
                <button type="submit" class="w-full py-4 px-5 rounded-full text-base font-semibold text-white flex items-center justify-center gap-2 lv-btn">
                    <x-live-icon name="trash" size="18" /> Junk Removal
                </button>
            </form>
            <button onclick="fetchDeviceInfo()" class="w-full py-4 px-5 rounded-full text-base font-semibold text-white flex items-center justify-center gap-2 border lv-btn lv-btn--glass">
                <x-live-icon name="arrow.clockwise" size="18" /> Refresh
            </button>
        </div>
    </div>
</div>

<style>
    /* ==========================================================================
       Dashboard (live) page styles: dh-*. Tokens / lv-* parts come from resources/css/live (foundation).
       Frame rule: nothing here sets the size of a measured box, except the header (approved redesign).
       ========================================================================== */

    /* ---------- Header ---------- */
    .dh-head { flex-wrap: wrap; column-gap: 24px; row-gap: 16px; }
    .dh-brand { display: grid; grid-template-columns: auto minmax(0, 1fr); column-gap: 18px; align-items: center; }
    .dh-brand > .dh-emblem { grid-row: 1 / span 2; }
    .dh-brand > h1, .dh-brand > p { grid-column: 2; }
    .dh-title { font-size: 2.5rem; line-height: 2.5rem; color: var(--ink); letter-spacing: -0.02em; }   /* Apple semibold display (lv-display 650) */
    .dh-sub { font-size: 12.5px; line-height: 20px; font-weight: 600; letter-spacing: 0.08em; color: var(--ink2); }

    /* Emblem: the shared x-live-emblem component (styles in resources/css/live/components.css) at 64 px, the height of the
       title block, so the header keeps its height */
    .dh-emblem { --em: 64px; }

    /* Live status capsule */
    .dh-status {
        position: relative; overflow: hidden; isolation: isolate;
        color: var(--tone-text);
        background: rgb(var(--tone-rgb) / 0.12);
        border-color: rgb(var(--tone-rgb) / 0.30);
        box-shadow: inset 0 1px 0 rgb(255 255 255 / 0.10), 0 2px 8px rgb(0 0 0 / 0.05);      /* neutral lift, no coloured halo */
    }
    :root[data-theme="dark"] .dh-status { box-shadow: inset 0 1px 0 rgb(255 255 255 / 0.06), 0 2px 10px rgb(0 0 0 / 0.35); }
    .dh-status::after {
        content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none;
        background: linear-gradient(105deg, transparent 30%, rgb(var(--tone-rgb) / 0.22) 50%, transparent 70%);
        transform: translateX(-160%);
        animation: lvsheen 7s var(--ease-inout) 1.5s infinite backwards;
    }
    .dh-status__label { letter-spacing: 0.04em; }
    .dh-status__dot::before {                       /* second ripple ring (lv-dot--live draws the first) */
        content: ""; position: absolute; inset: 0; border-radius: inherit; background: var(--tone);
        animation: lvping 2.4s var(--ease-out) 1.2s infinite backwards;
    }
    .dh-status__sep { width: 1px; height: 14px; background: rgb(var(--tone-rgb) / 0.35); }
    .dh-status__tick { display: inline-block; width: 8.3em; font-size: 12px;   /* fits "Updated just now" (98 px in Inter); fixed so the capsule never jitters */ font-weight: 500; color: var(--ink2); font-variant-numeric: tabular-nums; white-space: nowrap; transition: opacity .3s var(--ease-out); }
    .dh-status__tick.is-sync { opacity: 0.6; }

    /* ---------- Status cards ---------- */
    .dh-card:hover { translate: 0 -2px; }
    .dh-value { font-weight: 700; letter-spacing: 0.01em; }
    .dh-card .lv-eyebrow { letter-spacing: 0.05em; }
    .dh-dot::after { animation-delay: var(--dd, 0s); }
    .dh-tile { border-radius: 14px; }
    .dh-tile > svg { overflow: visible; }
    /* breathing ring around each tile (staggered by --ring) */
    .dh-tile::after {
        content: ""; position: absolute; inset: 0; border-radius: inherit; pointer-events: none;
        border: 1.5px solid rgb(var(--tone-rgb) / 0.5);
        opacity: 0;
        animation: dhring 4.2s var(--ease-out) var(--ring, 1s) infinite;
    }
    /* glyph micro-motion */
    .dh-echo { transform-box: fill-box; transform-origin: 50% 50%; opacity: 0; animation: dhecho 3.6s var(--ease-out) 1.4s infinite; }
    .dh-shackle { animation: dhlock 5s var(--ease-pop) 1.2s infinite; }
    .dh-meridian { transform-box: fill-box; transform-origin: 50% 50%; animation: dhglobe 4.5s ease-in-out infinite; }
    .dh-wiggle { transform-box: fill-box; transform-origin: 50% 60%; animation: dhwiggle 5.5s ease-in-out 1.6s infinite; }
    .dh-turn { transform-box: fill-box; transform-origin: 50% 50%; animation: lvspin 16s linear infinite; }
    .dh-check { stroke-dasharray: 1; stroke-dashoffset: 0; animation: dhcheck 6s var(--ease-draw) 1.1s infinite backwards; }
    /* status bar: grows in on load, then a slow light sweep */
    .dh-meter { position: relative; overflow: hidden; box-shadow: 0 0 4px rgb(var(--tone-rgb) / 0.22); }
    .dh-meter::after {
        content: ""; position: absolute; inset: 0; border-radius: inherit; pointer-events: none;
        background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.55) 50%, transparent 100%);
        transform: translateX(-100%);
        animation: dhsweep 5.5s var(--ease-inout) 1.6s infinite;
    }

    /* ---------- Panels ---------- */
    .dh-h { font-size: 17px; }
    .dh-scroll { scrollbar-width: thin; scrollbar-color: rgb(var(--gray-rgb) / 0.4) transparent; }
    .dh-row { transition: background-color .3s var(--ease-out), border-color .3s var(--ease-out); }
    .dh-row:hover { background: rgb(var(--red-rgb) / 0.06); border-color: rgb(var(--red-rgb) / 0.18); }
    .dh-figure { letter-spacing: -0.02em; }
    .dh-badge { letter-spacing: 0.07em; }    /* keeps the 'Ready' pill at its old width (±1px) */
    /* "Foreign Address Blocked" live count: same pill as 'Ready', on the title line. The title never wraps (the h3
       keeps its 24 px height); the pill drops "today", then "blocked", as the card gets narrower (1024 px, phones). */
    .dh-h--count { container-type: inline-size; white-space: nowrap; }
    .dh-count { flex-shrink: 0; font-weight: 500; letter-spacing: 0.01em; color: var(--ink2); }
    .dh-count__n { font-weight: 700; color: var(--ink); font-variant-numeric: tabular-nums; }
    .dh-count.is-bump { animation: dhbump .9s var(--ease-pop); }
    .dh-count.is-bump .dh-count__n { animation: dhbumpn .9s var(--ease-out); }
    @container (max-width: 371px) { .dh-count__day { display: none; } }
    @container (max-width: 337px) { .dh-count__unit { display: none; } }
    @container (max-width: 289px) { .dh-count { font-size: 11px; padding-left: 5px; padding-right: 5px; } }
    .dh-bars .lv-bar { border-radius: 5px 5px 2px 2px; }

    /* Map: dotted world masked from the kit's map, soft spotlight, flowing links, depth nodes */
    .dh-map {
        background:
            radial-gradient(70% 80% at 55% 40%, rgb(var(--accent-rgb) / 0.07) 0%, transparent 70%),
            var(--inset);
    }
    .dh-map::before {
        content: ""; position: absolute; inset: 0; pointer-events: none;
        background: radial-gradient(circle, var(--dh-land) 0 1.05px, transparent 1.45px) 0 0 / calc(100% / 88) calc(100% / 60);
        -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 88 60' preserveAspectRatio='none'%3E%3Cpath d='M16 8h2v1h-2zM20 8h4v1h-4zM26 8h13v1h-13zM46 8h1v1h-1zM59 8h5v1h-5zM69 8h1v1h-1zM14 9h3v1h-3zM19 9h6v1h-6zM29 9h10v1h-10zM55 9h1v1h-1zM57 9h10v1h-10zM69 9h1v1h-1zM6 10h5v1h-5zM13 10h2v1h-2zM16 10h10v1h-10zM30 10h8v1h-8zM47 10h2v1h-2zM55 10h20v1h-20zM76 10h1v1h-1zM3 11h2v1h-2zM6 11h17v1h-17zM25 11h3v1h-3zM30 11h6v1h-6zM46 11h32v1h-32zM4 12h18v1h-18zM24 12h3v1h-3zM31 12h3v1h-3zM38 12h2v1h-2zM45 12h33v1h-33zM6 13h15v1h-15zM24 13h3v1h-3zM31 13h2v1h-2zM45 13h26v1h-26zM73 13h4v1h-4zM7 14h2v1h-2zM12 14h9v1h-9zM24 14h5v1h-5zM42 14h1v1h-1zM45 14h2v1h-2zM48 14h21v1h-21zM73 14h1v1h-1zM12 15h17v1h-17zM42 15h1v1h-1zM45 15h25v1h-25zM73 15h1v1h-1zM13 16h16v1h-16zM41 16h2v1h-2zM44 16h27v1h-27zM14 17h14v1h-14zM42 17h27v1h-27zM14 18h13v1h-13zM42 18h27v1h-27zM70 18h1v1h-1zM14 19h11v1h-11zM40 19h7v1h-7zM49 19h18v1h-18zM14 20h10v1h-10zM40 20h2v1h-2zM44 20h21v1h-21zM66 20h1v1h-1zM69 20h1v1h-1zM15 21h9v1h-9zM39 21h2v1h-2zM42 21h1v1h-1zM45 21h20v1h-20zM66 21h3v1h-3zM15 22h8v1h-8zM39 22h4v1h-4zM47 22h18v1h-18zM16 23h4v1h-4zM22 23h1v1h-1zM38 23h27v1h-27zM16 24h4v1h-4zM38 24h27v1h-27zM17 25h3v1h-3zM37 25h27v1h-27zM18 26h4v1h-4zM24 26h1v1h-1zM36 26h27v1h-27zM19 27h3v1h-3zM36 27h13v1h-13zM51 27h4v1h-4zM56 27h5v1h-5zM21 28h1v1h-1zM36 28h13v1h-13zM51 28h3v1h-3zM56 28h4v1h-4zM22 29h1v1h-1zM24 29h3v1h-3zM36 29h11v1h-11zM51 29h2v1h-2zM56 29h5v1h-5zM64 29h1v1h-1zM22 30h1v1h-1zM24 30h4v1h-4zM36 30h11v1h-11zM51 30h2v1h-2zM58 30h2v1h-2zM64 30h1v1h-1zM24 31h5v1h-5zM37 31h10v1h-10zM52 31h1v1h-1zM57 31h1v1h-1zM62 31h1v1h-1zM23 32h6v1h-6zM37 32h2v1h-2zM40 32h7v1h-7zM56 32h3v1h-3zM61 32h2v1h-2zM65 32h1v1h-1zM23 33h8v1h-8zM40 33h6v1h-6zM57 33h2v1h-2zM60 33h4v1h-4zM68 33h1v1h-1zM23 34h9v1h-9zM40 34h6v1h-6zM58 34h3v1h-3zM67 34h3v1h-3zM23 35h10v1h-10zM41 35h4v1h-4zM59 35h2v1h-2zM68 35h2v1h-2zM24 36h8v1h-8zM41 36h4v1h-4zM24 37h8v1h-8zM41 37h5v1h-5zM66 37h2v1h-2zM69 37h1v1h-1zM25 38h7v1h-7zM41 38h5v1h-5zM47 38h1v1h-1zM65 38h6v1h-6zM25 39h7v1h-7zM41 39h7v1h-7zM64 39h7v1h-7zM25 40h6v1h-6zM41 40h4v1h-4zM46 40h2v1h-2zM63 40h9v1h-9zM25 41h5v1h-5zM41 41h4v1h-4zM47 41h1v1h-1zM63 41h9v1h-9zM25 42h5v1h-5zM42 42h3v1h-3zM63 42h9v1h-9zM25 43h4v1h-4zM42 43h3v1h-3zM63 43h4v1h-4zM68 43h4v1h-4zM25 44h4v1h-4zM42 44h2v1h-2zM64 44h1v1h-1zM69 44h3v1h-3zM25 45h3v1h-3zM76 45h1v1h-1zM25 46h2v1h-2zM70 46h1v1h-1zM75 46h2v1h-2zM25 47h2v1h-2zM75 47h1v1h-1zM25 48h1v1h-1zM24 49h2v1h-2zM25 50h1v1h-1z'/%3E%3C/svg%3E") 0 0 / 100% 100% no-repeat;
        mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 88 60' preserveAspectRatio='none'%3E%3Cpath d='M16 8h2v1h-2zM20 8h4v1h-4zM26 8h13v1h-13zM46 8h1v1h-1zM59 8h5v1h-5zM69 8h1v1h-1zM14 9h3v1h-3zM19 9h6v1h-6zM29 9h10v1h-10zM55 9h1v1h-1zM57 9h10v1h-10zM69 9h1v1h-1zM6 10h5v1h-5zM13 10h2v1h-2zM16 10h10v1h-10zM30 10h8v1h-8zM47 10h2v1h-2zM55 10h20v1h-20zM76 10h1v1h-1zM3 11h2v1h-2zM6 11h17v1h-17zM25 11h3v1h-3zM30 11h6v1h-6zM46 11h32v1h-32zM4 12h18v1h-18zM24 12h3v1h-3zM31 12h3v1h-3zM38 12h2v1h-2zM45 12h33v1h-33zM6 13h15v1h-15zM24 13h3v1h-3zM31 13h2v1h-2zM45 13h26v1h-26zM73 13h4v1h-4zM7 14h2v1h-2zM12 14h9v1h-9zM24 14h5v1h-5zM42 14h1v1h-1zM45 14h2v1h-2zM48 14h21v1h-21zM73 14h1v1h-1zM12 15h17v1h-17zM42 15h1v1h-1zM45 15h25v1h-25zM73 15h1v1h-1zM13 16h16v1h-16zM41 16h2v1h-2zM44 16h27v1h-27zM14 17h14v1h-14zM42 17h27v1h-27zM14 18h13v1h-13zM42 18h27v1h-27zM70 18h1v1h-1zM14 19h11v1h-11zM40 19h7v1h-7zM49 19h18v1h-18zM14 20h10v1h-10zM40 20h2v1h-2zM44 20h21v1h-21zM66 20h1v1h-1zM69 20h1v1h-1zM15 21h9v1h-9zM39 21h2v1h-2zM42 21h1v1h-1zM45 21h20v1h-20zM66 21h3v1h-3zM15 22h8v1h-8zM39 22h4v1h-4zM47 22h18v1h-18zM16 23h4v1h-4zM22 23h1v1h-1zM38 23h27v1h-27zM16 24h4v1h-4zM38 24h27v1h-27zM17 25h3v1h-3zM37 25h27v1h-27zM18 26h4v1h-4zM24 26h1v1h-1zM36 26h27v1h-27zM19 27h3v1h-3zM36 27h13v1h-13zM51 27h4v1h-4zM56 27h5v1h-5zM21 28h1v1h-1zM36 28h13v1h-13zM51 28h3v1h-3zM56 28h4v1h-4zM22 29h1v1h-1zM24 29h3v1h-3zM36 29h11v1h-11zM51 29h2v1h-2zM56 29h5v1h-5zM64 29h1v1h-1zM22 30h1v1h-1zM24 30h4v1h-4zM36 30h11v1h-11zM51 30h2v1h-2zM58 30h2v1h-2zM64 30h1v1h-1zM24 31h5v1h-5zM37 31h10v1h-10zM52 31h1v1h-1zM57 31h1v1h-1zM62 31h1v1h-1zM23 32h6v1h-6zM37 32h2v1h-2zM40 32h7v1h-7zM56 32h3v1h-3zM61 32h2v1h-2zM65 32h1v1h-1zM23 33h8v1h-8zM40 33h6v1h-6zM57 33h2v1h-2zM60 33h4v1h-4zM68 33h1v1h-1zM23 34h9v1h-9zM40 34h6v1h-6zM58 34h3v1h-3zM67 34h3v1h-3zM23 35h10v1h-10zM41 35h4v1h-4zM59 35h2v1h-2zM68 35h2v1h-2zM24 36h8v1h-8zM41 36h4v1h-4zM24 37h8v1h-8zM41 37h5v1h-5zM66 37h2v1h-2zM69 37h1v1h-1zM25 38h7v1h-7zM41 38h5v1h-5zM47 38h1v1h-1zM65 38h6v1h-6zM25 39h7v1h-7zM41 39h7v1h-7zM64 39h7v1h-7zM25 40h6v1h-6zM41 40h4v1h-4zM46 40h2v1h-2zM63 40h9v1h-9zM25 41h5v1h-5zM41 41h4v1h-4zM47 41h1v1h-1zM63 41h9v1h-9zM25 42h5v1h-5zM42 42h3v1h-3zM63 42h9v1h-9zM25 43h4v1h-4zM42 43h3v1h-3zM63 43h4v1h-4zM68 43h4v1h-4zM25 44h4v1h-4zM42 44h2v1h-2zM64 44h1v1h-1zM69 44h3v1h-3zM25 45h3v1h-3zM76 45h1v1h-1zM25 46h2v1h-2zM70 46h1v1h-1zM75 46h2v1h-2zM25 47h2v1h-2zM75 47h1v1h-1zM25 48h1v1h-1zM24 49h2v1h-2zM25 50h1v1h-1z'/%3E%3C/svg%3E") 0 0 / 100% 100% no-repeat;
    }
    .dh-map { --dh-land: rgba(60,60,67,0.30); }
    :root[data-theme="dark"] .dh-map { --dh-land: rgba(235,235,245,0.24); }
    .dh-links { position: relative; }
    .dh-links path {
        fill: none; stroke: rgb(var(--accent-rgb) / 0.55); stroke-width: 1.25; stroke-linecap: round;
        stroke-dasharray: 3 4; vector-effect: non-scaling-stroke;
        animation: lvfade 1s var(--ease-out) 900ms both, dhflow 1.4s linear infinite;
    }
    .dh-node {
        position: relative;
        color: var(--tone);
        background: radial-gradient(circle at 35% 30%, rgba(255,255,255,0.75) 0%, rgba(255,255,255,0) 45%), linear-gradient(160deg, var(--tone) 0%, var(--tone-fill) 100%);
        box-shadow: 0 0 0 2px var(--card-solid), 0 2px 6px rgba(0,0,0,0.28);
    }
    .dh-node::before, .dh-node::after {             /* two pulse rings per node */
        content: ""; position: absolute; inset: -1px; border-radius: inherit; pointer-events: none;
        border: 1.5px solid currentColor; opacity: 0;
        animation: dhnode 2.8s var(--ease-out) var(--ping, 0s) infinite;
    }
    .dh-node::after { animation-delay: calc(var(--ping, 0s) + 1.4s); }
    .dh-node__label {
        font-size: 10px; line-height: 14px; font-weight: 600; letter-spacing: 0.01em;
        padding: 0 6px; border-radius: 7px;
        color: var(--ink);
        background: var(--card);
        -webkit-backdrop-filter: blur(8px); backdrop-filter: blur(8px);
        box-shadow: 0 0 0 0.5px var(--card-border), 0 2px 6px rgba(0,0,0,0.12);
    }

    /* Action buttons enter last, one after another */
    .dh-cta > * { animation: lvrise .8s var(--ease-out) both; }
    .dh-cta > :nth-child(1) { animation-delay: 620ms; }
    .dh-cta > :nth-child(2) { animation-delay: 680ms; }
    .dh-cta > :nth-child(3) { animation-delay: 740ms; }
    .dh-cta > :nth-child(4) { animation-delay: 800ms; }
    .dh-cta > :nth-child(5) { animation-delay: 860ms; }

    /* ---------- Keyframes ---------- */
    @keyframes dhring   { 0% { transform: scale(0.97); opacity: 0; } 12% { opacity: 0.7; } 65%, 100% { transform: scale(1.38); opacity: 0; } }
    @keyframes dhecho   { 0% { transform: scale(1); opacity: 0.75; } 60%, 100% { transform: scale(1.55); opacity: 0; } }
    @keyframes dhlock   { 0%, 64%, 100% { transform: translateY(0); } 72% { transform: translateY(-2.5px); } 80% { transform: translateY(0); } 86% { transform: translateY(-0.8px); } 92% { transform: translateY(0); } }
    @keyframes dhglobe  { 0%, 100% { transform: scaleX(1); } 50% { transform: scaleX(-1); } }
    @keyframes dhwiggle { 0%, 76%, 100% { transform: rotate(0); } 80% { transform: rotate(-9deg); } 85% { transform: rotate(8deg); } 90% { transform: rotate(-4deg); } 95% { transform: rotate(2deg); } }
    @keyframes dhcheck  { 0% { stroke-dashoffset: 1; } 22%, 100% { stroke-dashoffset: 0; } }
    @keyframes dhsweep  { 0% { transform: translateX(-100%); } 45%, 100% { transform: translateX(100%); } }
    @keyframes dhflow   { to { stroke-dashoffset: -14; } }
    @keyframes dhnode   { 0% { transform: scale(1); opacity: 0.8; } 100% { transform: scale(3.2); opacity: 0; } }
    @keyframes dhbump   { 0% { scale: 1; background-color: rgb(var(--red-rgb) / 0.22); } 30% { scale: 1.08; } 100% { scale: 1; } }
    @keyframes dhbumpn  { 0%, 35% { color: var(--red-text); } 100% { color: var(--ink); } }

    /* ---------- Mid widths: "Home Network Firewall Security" is longer than the old title; a slightly smaller
       title (same line box, so the header keeps its height) and no "Updated" ticker keep the header on one row ---------- */
    @media (min-width: 640px) and (max-width: 1149px) {
        .dh-title { font-size: 2.125rem; }
        .dh-status__sep, .dh-status__tick { display: none; }
    }

    /* ---------- Phone: header wraps (fixes the old horizontal overflow) and keeps its 164 px height ---------- */
    @media (max-width: 639px) {
        .dh-head { min-height: 164px; align-content: space-between; }
        .dh-brand { column-gap: 14px; }
        .dh-emblem { --em: 56px; }
        .dh-title { font-size: 1.75rem; line-height: 2.125rem; }
        .dh-sub { font-size: 11.5px; line-height: 16px; letter-spacing: 0.06em; }
        .dh-status__sep, .dh-status__tick { display: none; }
        .dh-card .lv-eyebrow { letter-spacing: 0.02em; }   /* "Spyware & Malware Protection" stays on one line */
    }

    /* ---------- Reduced motion: static, complete ---------- */
    @media (prefers-reduced-motion: reduce) {
        .dh-check { stroke-dashoffset: 0; }
        .dh-echo, .dh-tile::after { opacity: 0; }
        .dh-meter::after, .dh-status::after, .dh-status__dot::before, .dh-node::before, .dh-node::after { display: none; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        fetchDeviceInfo();
    });

    // Status capsule ticker: "Updated just now" → "Updated 12s ago" → a short "Syncing…" every 18-30 s
    (function () {
        var el = document.getElementById('dash-updated');
        if (!el) return;
        var last = Date.now(), wait = 18000 + Math.random() * 12000, syncing = false;
        function paint() {
            if (syncing) return;
            var s = Math.floor((Date.now() - last) / 1000);
            el.textContent = s < 5 ? 'Updated just now' : 'Updated ' + (s < 60 ? s + 's' : Math.floor(s / 60) + 'm') + ' ago';
        }
        setInterval(function () {
            if (document.hidden) return;
            if (!syncing && Date.now() - last > wait) {
                syncing = true;
                el.textContent = 'Syncing…';
                el.classList.add('is-sync');
                setTimeout(function () {
                    syncing = false;
                    last = Date.now();
                    wait = 18000 + Math.random() * 12000;
                    el.classList.remove('is-sync');
                    paint();
                }, 1200);
            }
            paint();
        }, 1000);
    })();

    // Blocked-count pill: a short pulse each time the feed adds a row (live-data commits +1 → live:change)
    (function () {
        var n = document.getElementById('foreign-blocked');
        if (!n) return;
        var pill = n.parentNode;
        n.addEventListener('live:change', function () {
            pill.classList.remove('is-bump');
            void pill.offsetWidth;
            pill.classList.add('is-bump');
        });
        pill.addEventListener('animationend', function (e) { if (e.target === pill) pill.classList.remove('is-bump'); });
    })();

    window.addEventListener('network-info-updated', function(e) {
        var d = e.detail;
        if (d.ip) document.getElementById('ip-display').textContent = d.ip;
        if (d.isp) document.getElementById('isp-display').textContent = d.isp;
        if (d.city) {
            var loc = [d.city, d.state].filter(Boolean).join(', ');
            document.getElementById('location-display').textContent = loc;
        }
        if (d.country) document.getElementById('country-display').textContent = d.country;
        if (d.latitude && d.latitude != 0) {
            document.getElementById('coords-display').textContent = parseFloat(d.latitude).toFixed(4) + ', ' + parseFloat(d.longitude).toFixed(4);
        }
    });

    window.addEventListener('geolocation-updated', function(e) {
        var d = e.detail;
        if (d.city) {
            var loc = [d.city, d.state].filter(Boolean).join(', ');
            document.getElementById('location-display').textContent = loc;
        }
        if (d.country) document.getElementById('country-display').textContent = d.country;
        if (d.latitude) document.getElementById('coords-display').textContent = d.latitude.toFixed(4) + ', ' + d.longitude.toFixed(4);
        document.getElementById('geo-source').innerHTML = liveIcon('pin', 12) + ' GPS';
    });

    function fetchDeviceInfo() {
        fetch('{{ route("api.device-info") }}')
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.ip) document.getElementById('ip-display').textContent = data.ip;
                if (data.isp) document.getElementById('isp-display').textContent = data.isp;
                if (data.city || data.state) {
                    var loc = [data.city, data.state].filter(Boolean).join(', ');
                    document.getElementById('location-display').textContent = loc;
                }
                if (data.country) document.getElementById('country-display').textContent = data.country;
                if (data.latitude && data.latitude != 0) {
                    document.getElementById('coords-display').textContent = parseFloat(data.latitude).toFixed(4) + ', ' + parseFloat(data.longitude).toFixed(4);
                }
                if (data.geo_source === 'browser') {
                    document.getElementById('geo-source').innerHTML = liveIcon('pin', 12) + ' GPS';
                }
            })
            .catch(function() {});
    }

    // Speed-status badge colour: swap the tone class (tokens work in both themes)
    function setSpeedTone(tone) {
        var s = document.getElementById('speed-status');
        s.classList.remove('lv-tone-accent', 'lv-tone-green', 'lv-tone-red');
        s.classList.add('lv-tone-' + tone);
    }

    function runSpeedTest() {
        var btn = document.getElementById('speed-btn');
        btn.disabled = true;
        btn.innerHTML = liveIcon('arrow.clockwise', 16, 2, 'lv-spin') + ' Testing...';

        var wrap = document.getElementById('speed-progress-wrap');
        var bar = document.getElementById('speed-progress-bar');
        wrap.style.display = 'block';
        bar.style.width = '0%';

        setSpeedTone('accent');
        document.getElementById('speed-status').textContent = 'Testing...';
        document.getElementById('connection-type').textContent = 'Measuring...';

        SpeedTracker.run({
            onLatency: function(lat) {
                document.getElementById('latency-display').textContent = lat + ' ms';
                bar.style.width = '33%';
            },
            onDownload: function(dl) {
                document.getElementById('download-speed').textContent = dl;
                bar.style.width = '66%';
            },
            onUpload: function(ul) {
                document.getElementById('upload-speed').textContent = ul;
                bar.style.width = '100%';
            },
            onComplete: function(results) {
                document.getElementById('speed-status').textContent = 'Complete';
                setSpeedTone('green');
                document.getElementById('connection-type').textContent = 'Measured';
                btn.disabled = false;
                btn.innerHTML = liveIcon('speedometer', 16) + ' Run Again';
            },
            onError: function() {
                document.getElementById('speed-status').textContent = 'Error';
                setSpeedTone('red');
                document.getElementById('connection-type').textContent = 'Failed';
                btn.disabled = false;
                btn.innerHTML = liveIcon('speedometer', 16) + ' Retry';
            }
        });
    }
</script>
@endsection
