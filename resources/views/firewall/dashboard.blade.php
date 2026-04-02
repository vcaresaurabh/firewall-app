@extends('layout')
@section('content')
<div class="w-full h-full bg-grid overflow-auto relative">
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-20 right-20 w-72 h-72 bg-cyan-500/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 left-20 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 py-8 animate-enter">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-4xl font-black tracking-wider uppercase" style="font-size:2.5rem; color:#00c8ff; text-shadow: 0 0 40px rgba(0,200,255,0.5), 0 0 80px rgba(0,200,255,0.2); font-family: 'Courier New', monospace; letter-spacing: 0.15em;">CISCO SECURE NETWORK</h1>
                <p class="text-sm tracking-widest mt-1" style="color: rgba(0,200,255,0.6); font-family: 'Courier New', monospace;">REAL-TIME NETWORK SECURITY MONITORING</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2 px-4 py-2 rounded-lg" style="border: 1px solid rgba(34,197,94,0.5); background: rgba(34,197,94,0.08);">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400" style="box-shadow: 0 0 8px rgba(34,197,94,0.8); animation: pulse 2s infinite;"></span>
                    <span class="text-sm font-bold text-emerald-400 tracking-wide" style="font-family: 'Courier New', monospace;">STATUS: ACTIVE</span>
                </div>
                <button onclick="navigateTo('{{ route('firewall.index') }}')" class="px-5 py-2.5 rounded-xl text-sm font-bold text-white transition-all" style="background: rgba(0,200,255,0.15); border: 1px solid rgba(0,200,255,0.3);" onmouseover="this.style.background='rgba(0,200,255,0.25)'" onmouseout="this.style.background='rgba(0,200,255,0.15)'">Home</button>
            </div>
        </div>

        <!-- Top Row: Security Status Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
            <!-- Firewall ENABLED -->
            <div class="glass-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: rgba(0,200,255,0.1);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#00c8ff" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wider" style="font-family: 'Courier New', monospace;">Firewall</p>
                            <p class="text-lg font-extrabold text-emerald-400">ENABLED</p>
                        </div>
                    </div>
                    <span class="w-3 h-3 rounded-full bg-emerald-400" style="box-shadow: 0 0 10px rgba(34,197,94,0.7);"></span>
                </div>
                <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full bg-emerald-400" style="width:100%;"></div></div>
            </div>

            <!-- Encryption AES-256 -->
            <div class="glass-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: rgba(59,130,246,0.1);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wider" style="font-family: 'Courier New', monospace;">Encryption</p>
                            <p class="text-lg font-extrabold text-blue-400">AES-256</p>
                        </div>
                    </div>
                    <span class="w-3 h-3 rounded-full bg-blue-400" style="box-shadow: 0 0 10px rgba(59,130,246,0.7);"></span>
                </div>
                <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full bg-blue-400" style="width:100%;"></div></div>
            </div>

            <!-- VPN Connected -->
            <div class="glass-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: rgba(139,92,246,0.1);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#8b5cf6" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wider" style="font-family: 'Courier New', monospace;">VPN Status</p>
                            <p class="text-lg font-extrabold text-violet-400">CONNECTED</p>
                        </div>
                    </div>
                    <span class="w-3 h-3 rounded-full bg-violet-400" style="box-shadow: 0 0 10px rgba(139,92,246,0.7);"></span>
                </div>
                <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full bg-violet-400" style="width:100%;"></div></div>
            </div>
        </div>

        <!-- Protection Status Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-6">
            <!-- Spyware & Malware Protection -->
            <div class="glass-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: rgba(34,197,94,0.1);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wider" style="font-family: 'Courier New', monospace;">Spyware & Malware Protection</p>
                            <p class="text-lg font-extrabold text-emerald-400">ON</p>
                        </div>
                    </div>
                    <span class="w-3 h-3 rounded-full bg-emerald-400" style="box-shadow: 0 0 10px rgba(34,197,94,0.7);"></span>
                </div>
                <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full bg-emerald-400" style="width:100%;"></div></div>
            </div>

            <!-- Virus Protection -->
            <div class="glass-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: rgba(34,197,94,0.1);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/><path d="M4.93 4.93l2.83 2.83"/><path d="M16.24 16.24l2.83 2.83"/><path d="M4.93 19.07l2.83-2.83"/><path d="M16.24 7.76l2.83-2.83"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wider" style="font-family: 'Courier New', monospace;">Virus Protection</p>
                            <p class="text-lg font-extrabold text-emerald-400">ON</p>
                        </div>
                    </div>
                    <span class="w-3 h-3 rounded-full bg-emerald-400" style="box-shadow: 0 0 10px rgba(34,197,94,0.7);"></span>
                </div>
                <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full bg-emerald-400" style="width:100%;"></div></div>
            </div>

            <!-- Trojan Protection -->
            <div class="glass-card p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-lg flex items-center justify-center" style="background: rgba(34,197,94,0.1);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 01-.67 0C7.5 20.5 4 18 4 13V6a1 1 0 01.5-.87l7-4a1 1 0 011 0l7 4A1 1 0 0120 6z"/><path d="M9 12l2 2 4-4"/></svg>
                        </div>
                        <div>
                            <p class="text-xs text-slate-400 uppercase tracking-wider" style="font-family: 'Courier New', monospace;">Trojan Protection</p>
                            <p class="text-lg font-extrabold text-emerald-400">ON</p>
                        </div>
                    </div>
                    <span class="w-3 h-3 rounded-full bg-emerald-400" style="box-shadow: 0 0 10px rgba(34,197,94,0.7);"></span>
                </div>
                <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full bg-emerald-400" style="width:100%;"></div></div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
            <!-- Threat Log (Left Column) -->
            <div class="glass-card p-5">
                <h3 class="text-base font-extrabold text-white mb-4 flex items-center gap-2 uppercase tracking-wider" style="font-family: 'Courier New', monospace;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f43f5e" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    Foreign Address Blocked
                </h3>
                <div class="space-y-2 max-h-64 overflow-y-auto" style="scrollbar-width: thin; scrollbar-color: rgba(0,200,255,0.3) transparent;">
                    <div class="flex items-center justify-between py-2 px-3 rounded-lg" style="background: rgba(244,63,94,0.05); border: 1px solid rgba(244,63,94,0.1);">
                        <div>
                            <p class="text-xs text-slate-400" style="font-family: 'Courier New', monospace;">14:23:01</p>
                            <p class="text-xs text-white font-bold">DDoS Attack</p>
                            <p class="text-xs text-slate-500 font-mono">192.168.1.105</p>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded" style="background: rgba(244,63,94,0.15); color: #f43f5e;">BLOCKED</span>
                    </div>
                    <div class="flex items-center justify-between py-2 px-3 rounded-lg" style="background: rgba(244,63,94,0.05); border: 1px solid rgba(244,63,94,0.1);">
                        <div>
                            <p class="text-xs text-slate-400" style="font-family: 'Courier New', monospace;">14:21:45</p>
                            <p class="text-xs text-white font-bold">SQL Injection</p>
                            <p class="text-xs text-slate-500 font-mono">10.0.0.42</p>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded" style="background: rgba(244,63,94,0.15); color: #f43f5e;">BLOCKED</span>
                    </div>
                    <div class="flex items-center justify-between py-2 px-3 rounded-lg" style="background: rgba(244,63,94,0.05); border: 1px solid rgba(244,63,94,0.1);">
                        <div>
                            <p class="text-xs text-slate-400" style="font-family: 'Courier New', monospace;">14:19:33</p>
                            <p class="text-xs text-white font-bold">Port Scanning</p>
                            <p class="text-xs text-slate-500 font-mono">172.16.0.88</p>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded" style="background: rgba(244,63,94,0.15); color: #f43f5e;">BLOCKED</span>
                    </div>
                    <div class="flex items-center justify-between py-2 px-3 rounded-lg" style="background: rgba(244,63,94,0.05); border: 1px solid rgba(244,63,94,0.1);">
                        <div>
                            <p class="text-xs text-slate-400" style="font-family: 'Courier New', monospace;">14:17:12</p>
                            <p class="text-xs text-white font-bold">Brute Force</p>
                            <p class="text-xs text-slate-500 font-mono">203.0.113.55</p>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded" style="background: rgba(244,63,94,0.15); color: #f43f5e;">BLOCKED</span>
                    </div>
                    <div class="flex items-center justify-between py-2 px-3 rounded-lg" style="background: rgba(244,63,94,0.05); border: 1px solid rgba(244,63,94,0.1);">
                        <div>
                            <p class="text-xs text-slate-400" style="font-family: 'Courier New', monospace;">14:15:08</p>
                            <p class="text-xs text-white font-bold">XSS Attack</p>
                            <p class="text-xs text-slate-500 font-mono">198.51.100.23</p>
                        </div>
                        <span class="text-xs font-bold px-2 py-1 rounded" style="background: rgba(244,63,94,0.15); color: #f43f5e;">BLOCKED</span>
                    </div>
                </div>
            </div>

            <!-- Global IP Address Map (Center) -->
            <div class="glass-card p-5">
                <h3 class="text-base font-extrabold text-white mb-4 flex items-center gap-2 uppercase tracking-wider" style="font-family: 'Courier New', monospace;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#00c8ff" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                    Global IP Map
                </h3>
                <div class="relative rounded-xl overflow-hidden" style="background: rgba(0,20,40,0.6); border: 1px solid rgba(0,200,255,0.1); height: 240px;">
                    <!-- Simplified world map with dots -->
                    <svg viewBox="0 0 400 200" class="w-full h-full" style="opacity:0.4;">
                        <path d="M60,60 Q120,30 180,50 Q240,40 300,55 Q340,50 360,60 L360,80 Q300,70 240,75 Q180,65 120,70 Q80,75 60,80 Z" fill="none" stroke="rgba(0,200,255,0.3)" stroke-width="0.5"/>
                        <path d="M100,90 Q150,80 200,85 Q250,80 280,90 L280,130 Q250,120 200,125 Q150,120 100,130 Z" fill="none" stroke="rgba(0,200,255,0.3)" stroke-width="0.5"/>
                        <path d="M300,80 Q330,75 350,85 L350,110 Q330,105 300,110 Z" fill="none" stroke="rgba(0,200,255,0.3)" stroke-width="0.5"/>
                        <path d="M200,130 Q220,135 230,150 Q220,170 210,180 L200,175 Q195,160 200,130 Z" fill="none" stroke="rgba(0,200,255,0.3)" stroke-width="0.5"/>
                    </svg>
                    <!-- Active nodes -->
                    <div class="absolute" style="top:30%; left:25%;"><div class="w-3 h-3 rounded-full bg-cyan-400" style="box-shadow: 0 0 10px #00c8ff; animation: pulse 2s infinite;"></div><span class="text-xs text-cyan-400 ml-1 absolute whitespace-nowrap" style="font-family:'Courier New',monospace; font-size:9px; top:-2px; left:14px;">New York</span></div>
                    <div class="absolute" style="top:25%; left:48%;"><div class="w-3 h-3 rounded-full bg-cyan-400" style="box-shadow: 0 0 10px #00c8ff; animation: pulse 2s infinite 0.5s;"></div><span class="text-xs text-cyan-400 ml-1 absolute whitespace-nowrap" style="font-family:'Courier New',monospace; font-size:9px; top:-2px; left:14px;">London</span></div>
                    <div class="absolute" style="top:32%; left:78%;"><div class="w-3 h-3 rounded-full bg-cyan-400" style="box-shadow: 0 0 10px #00c8ff; animation: pulse 2s infinite 1s;"></div><span class="text-xs text-cyan-400 ml-1 absolute whitespace-nowrap" style="font-family:'Courier New',monospace; font-size:9px; top:-2px; left:14px;">Tokyo</span></div>
                    <div class="absolute" style="top:70%; left:80%;"><div class="w-3 h-3 rounded-full bg-emerald-400" style="box-shadow: 0 0 10px #22c55e; animation: pulse 2s infinite 1.5s;"></div><span class="text-xs text-emerald-400 ml-1 absolute whitespace-nowrap" style="font-family:'Courier New',monospace; font-size:9px; top:-2px; left:14px;">Sydney</span></div>
                    <div class="absolute" style="top:45%; left:55%;"><div class="w-3 h-3 rounded-full bg-violet-400" style="box-shadow: 0 0 10px #8b5cf6; animation: pulse 2s infinite 0.7s;"></div><span class="text-xs text-violet-400 ml-1 absolute whitespace-nowrap" style="font-family:'Courier New',monospace; font-size:9px; top:-2px; left:14px;">Mumbai</span></div>
                </div>
            </div>

            <!-- Network Information (Right Column) -->
            <div class="glass-card p-5">
                <h3 class="text-base font-extrabold text-white mb-4 flex items-center gap-2 uppercase tracking-wider" style="font-family: 'Courier New', monospace;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#00c8ff" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                    Network Info
                </h3>
                <div class="space-y-2">
                    <div class="flex justify-between items-center py-2 border-b border-slate-800/50">
                        <span class="text-xs text-slate-400">Private IP</span>
                        <span class="text-xs font-mono text-white" id="ip-display">{{ $ip ?? 'Detecting...' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-800/50">
                        <span class="text-xs text-slate-400">ISP</span>
                        <span class="text-xs text-white" id="isp-display">{{ $isp ?? 'Detecting...' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-800/50">
                        <span class="text-xs text-slate-400">Location</span>
                        <span class="text-xs text-white" id="location-display">{{ $city ?? '' }}{{ $city && $state ? ', ' : '' }}{{ $state ?? '' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-800/50">
                        <span class="text-xs text-slate-400">Country</span>
                        <span class="text-xs text-white" id="country-display">{{ $country ?? 'Detecting...' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-slate-800/50">
                        <span class="text-xs text-slate-400">Coordinates</span>
                        <span class="text-xs font-mono text-slate-400" id="coords-display">{{ ($latitude ?? 0) != 0 ? number_format($latitude, 4) . ', ' . number_format($longitude, 4) : 'Pending...' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-xs text-slate-400">Source</span>
                        <span class="text-xs font-medium" id="geo-source" style="color:#00c8ff">{{ ($geo_source ?? '') === 'browser' ? '📍 GPS' : '🌐 IP-based' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Row: Speed Test + Stats -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
            <!-- Speedtest Tracker -->
            <div class="glass-card p-5">
                <h3 class="text-base font-extrabold text-white mb-4 flex items-center gap-2 uppercase tracking-wider" style="font-family: 'Courier New', monospace;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#00c8ff" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    Speed Test
                    <span class="text-xs px-2 py-0.5 rounded-full ml-auto" style="background: rgba(0,200,255,0.1); color:#00c8ff;" id="speed-status">Ready</span>
                </h3>
                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div class="p-3 rounded-xl text-center" style="background: rgba(0,200,255,0.05);">
                        <p class="text-xs text-slate-400 mb-1">Download</p>
                        <p class="text-xl font-extrabold" style="color:#00c8ff" id="download-speed">--</p>
                        <p class="text-xs text-slate-500">Mbps</p>
                    </div>
                    <div class="p-3 rounded-xl text-center" style="background: rgba(139,92,246,0.05);">
                        <p class="text-xs text-slate-400 mb-1">Upload</p>
                        <p class="text-xl font-extrabold text-violet-400" id="upload-speed">--</p>
                        <p class="text-xs text-slate-500">Mbps</p>
                    </div>
                </div>
                <div class="space-y-2 mb-3">
                    <div class="flex justify-between items-center py-1 border-b border-slate-800/50">
                        <span class="text-xs text-slate-400">Latency</span>
                        <span class="text-xs text-white" id="latency-display">--</span>
                    </div>
                    <div class="flex justify-between items-center py-1">
                        <span class="text-xs text-slate-400">Connection</span>
                        <span class="text-xs text-emerald-400 font-medium" id="connection-type">Idle</span>
                    </div>
                </div>
                <div class="h-1 rounded-full bg-slate-800 overflow-hidden mb-3" id="speed-progress-wrap" style="display:none;">
                    <div class="h-full rounded-full progress-glow transition-all duration-500" style="width:0%; background: linear-gradient(90deg, #00c8ff, #0099cc);" id="speed-progress-bar"></div>
                </div>
                <button onclick="runSpeedTest()" class="w-full py-2.5 px-4 rounded-xl text-sm font-bold text-white flex items-center justify-center gap-2 transition-all" style="background: rgba(0,200,255,0.15); border: 1px solid rgba(0,200,255,0.3);" id="speed-btn" onmouseover="this.style.background='rgba(0,200,255,0.25)'" onmouseout="this.style.background='rgba(0,200,255,0.15)'">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    Run Speed Test
                </button>
            </div>

            <!-- Network Traffic / Active Nodes -->
            <div class="glass-card p-5">
                <h3 class="text-base font-extrabold text-white mb-4 uppercase tracking-wider" style="font-family: 'Courier New', monospace;">
                    Network Traffic
                </h3>
                <!-- Simulated traffic chart -->
                <div class="flex items-end gap-1 h-32 mb-4 px-2">
                    <div class="flex-1 rounded-t" style="height:45%; background: linear-gradient(to top, rgba(0,200,255,0.3), rgba(0,200,255,0.1));"></div>
                    <div class="flex-1 rounded-t" style="height:65%; background: linear-gradient(to top, rgba(0,200,255,0.3), rgba(0,200,255,0.1));"></div>
                    <div class="flex-1 rounded-t" style="height:35%; background: linear-gradient(to top, rgba(0,200,255,0.3), rgba(0,200,255,0.1));"></div>
                    <div class="flex-1 rounded-t" style="height:80%; background: linear-gradient(to top, rgba(0,200,255,0.4), rgba(0,200,255,0.1));"></div>
                    <div class="flex-1 rounded-t" style="height:55%; background: linear-gradient(to top, rgba(0,200,255,0.3), rgba(0,200,255,0.1));"></div>
                    <div class="flex-1 rounded-t" style="height:70%; background: linear-gradient(to top, rgba(0,200,255,0.3), rgba(0,200,255,0.1));"></div>
                    <div class="flex-1 rounded-t" style="height:40%; background: linear-gradient(to top, rgba(0,200,255,0.3), rgba(0,200,255,0.1));"></div>
                    <div class="flex-1 rounded-t" style="height:90%; background: linear-gradient(to top, rgba(0,200,255,0.5), rgba(0,200,255,0.1));"></div>
                    <div class="flex-1 rounded-t" style="height:60%; background: linear-gradient(to top, rgba(0,200,255,0.3), rgba(0,200,255,0.1));"></div>
                    <div class="flex-1 rounded-t" style="height:50%; background: linear-gradient(to top, rgba(0,200,255,0.3), rgba(0,200,255,0.1));"></div>
                    <div class="flex-1 rounded-t" style="height:75%; background: linear-gradient(to top, rgba(0,200,255,0.4), rgba(0,200,255,0.1));"></div>
                    <div class="flex-1 rounded-t" style="height:85%; background: linear-gradient(to top, rgba(0,200,255,0.4), rgba(0,200,255,0.1));"></div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3 rounded-xl text-center" style="background: rgba(0,200,255,0.05); border: 1px solid rgba(0,200,255,0.1);">
                        <p class="text-xs text-slate-400 mb-1">Active Nodes</p>
                        <p class="text-2xl font-extrabold" style="color:#00c8ff;">47</p>
                    </div>
                    <div class="p-3 rounded-xl text-center" style="background: rgba(0,200,255,0.05); border: 1px solid rgba(0,200,255,0.1);">
                        <p class="text-xs text-slate-400 mb-1">Bandwidth</p>
                        <p class="text-2xl font-extrabold" style="color:#00c8ff;">2.4 <span class="text-sm">GB/s</span></p>
                    </div>
                </div>
            </div>

            <!-- Threats Detected Summary -->
            <div class="glass-card p-5">
                <h3 class="text-base font-extrabold text-white mb-4 uppercase tracking-wider" style="font-family: 'Courier New', monospace;">
                    Threat Summary
                </h3>
                <div class="space-y-3 mb-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-400">Threats Blocked Today</span>
                        <span class="text-lg font-extrabold text-emerald-400">847</span>
                    </div>
                    <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full bg-emerald-400" style="width:94%;"></div></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-400">Malware Detected</span>
                        <span class="text-lg font-extrabold text-rose-400">12</span>
                    </div>
                    <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full bg-rose-400" style="width:12%;"></div></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-400">Suspicious IPs</span>
                        <span class="text-lg font-extrabold text-amber-400">23</span>
                    </div>
                    <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full bg-amber-400" style="width:23%;"></div></div>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-400">Protection Rate</span>
                        <span class="text-lg font-extrabold text-cyan-400">99.8%</span>
                    </div>
                    <div class="h-1 rounded-full bg-slate-800"><div class="h-full rounded-full" style="width:99.8%; background: #00c8ff;"></div></div>
                </div>
            </div>
        </div>

        <!-- Action Buttons - Large and Accessible -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <form method="POST" action="{{ route('firewall.quick-scan') }}">
                @csrf
                <button type="submit" class="w-full py-4 px-5 rounded-xl text-base font-bold text-white flex items-center justify-center gap-2 transition-all duration-200" style="background: linear-gradient(135deg, #00c8ff, #0090cc); box-shadow: 0 0 20px rgba(0,200,255,0.3);" onmouseover="this.style.boxShadow='0 0 30px rgba(0,200,255,0.5)'" onmouseout="this.style.boxShadow='0 0 20px rgba(0,200,255,0.3)'">
                    ⚡ Quick Scan
                </button>
            </form>
            <form method="POST" action="{{ route('firewall.full-scan') }}">
                @csrf
                <button type="submit" class="w-full py-4 px-5 rounded-xl text-base font-bold text-white flex items-center justify-center gap-2 transition-all duration-200" style="background: linear-gradient(135deg, #22c55e, #16a34a); box-shadow: 0 0 20px rgba(34,197,94,0.3);" onmouseover="this.style.boxShadow='0 0 30px rgba(34,197,94,0.5)'" onmouseout="this.style.boxShadow='0 0 20px rgba(34,197,94,0.3)'">
                    🔍 Full Scan
                </button>
            </form>
            <form method="POST" action="{{ route('firewall.cleanup-scan') }}">
                @csrf
                <button type="submit" class="w-full py-4 px-5 rounded-xl text-base font-bold text-white flex items-center justify-center gap-2 transition-all duration-200" style="background: linear-gradient(135deg, #f97316, #ea580c); box-shadow: 0 0 20px rgba(249,115,22,0.3);" onmouseover="this.style.boxShadow='0 0 30px rgba(249,115,22,0.5)'" onmouseout="this.style.boxShadow='0 0 20px rgba(249,115,22,0.3)'">
                    🧹 Clean Up
                </button>
            </form>
            <form method="POST" action="{{ route('firewall.junk-removal') }}">
                @csrf
                <button type="submit" class="w-full py-4 px-5 rounded-xl text-base font-bold text-white flex items-center justify-center gap-2 transition-all duration-200" style="background: linear-gradient(135deg, #f43f5e, #e11d48); box-shadow: 0 0 20px rgba(244,63,94,0.3);" onmouseover="this.style.boxShadow='0 0 30px rgba(244,63,94,0.5)'" onmouseout="this.style.boxShadow='0 0 20px rgba(244,63,94,0.3)'">
                    🗑️ Junk Removal
                </button>
            </form>
            <button onclick="fetchDeviceInfo()" class="w-full py-4 px-5 rounded-xl text-base font-bold text-white flex items-center justify-center gap-2 transition-all duration-200" style="background: rgba(0,200,255,0.12); border: 1px solid rgba(0,200,255,0.3);" onmouseover="this.style.background='rgba(0,200,255,0.22)'" onmouseout="this.style.background='rgba(0,200,255,0.12)'">
                🔄 Refresh
            </button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        fetchDeviceInfo();
    });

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
        document.getElementById('geo-source').innerHTML = '📍 GPS';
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
                    document.getElementById('geo-source').innerHTML = '📍 GPS';
                }
            })
            .catch(function() {});
    }

    function runSpeedTest() {
        var btn = document.getElementById('speed-btn');
        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg> Testing...';

        var wrap = document.getElementById('speed-progress-wrap');
        var bar = document.getElementById('speed-progress-bar');
        wrap.style.display = 'block';
        bar.style.width = '0%';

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
                document.getElementById('speed-status').style.background = 'rgba(34,197,94,0.1)';
                document.getElementById('speed-status').style.color = '#22c55e';
                document.getElementById('connection-type').textContent = 'Measured';
                btn.disabled = false;
                btn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg> Run Again';
            },
            onError: function() {
                document.getElementById('speed-status').textContent = 'Error';
                document.getElementById('connection-type').textContent = 'Failed';
                btn.disabled = false;
                btn.innerHTML = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg> Retry';
            }
        });
    }
</script>
@endsection
