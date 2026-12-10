@extends('layout')
@section('content')
{{--
    Overview (live version), Apple re-skin. Same sections and order as the live page:
    header · hero (emblem, title, subtitle) · action cards · feature tiles.
    Approved layout changes (user, 2026-11-03): the hero emblem is the new design's 3D security art
    (hexagon plate, shield badge, radar sweep, orbiting dots), larger than the old 112 px shield; the title is
    Apple display type in Title Case; the action grid is 6 columns so row 2's two cards each take half the row
    (equal row heights, buttons aligned at the bottom). Every action button is the same accent capsule (.lv-btn).
    Above the fold (user, later the same day): from 900 px the hero is a compact horizontal lockup (emblem left, title
    and writeup right) with tighter gaps, so card row 1 and its buttons show without scrolling (button bottoms at
    ~543 px on 1920x900, 1536x864, 1440x900, 1366x768 and 1366x657); below 900 px it stacks centred as before.
    Top bar (user, same day): the brand label ("Home Network Firewall") is a lockup with the dashboard header's emblem tile (copied
    from dashboard.blade.php .dh-emblem*, 40 px / 36 px / 32 px); the row keeps its 16 px height, nothing below moves.
    The tile is the shared x-live-emblem component (also the Dashboard header's).
    Page styles: the ix-* block at the end of this section. docs/live-reskin.md.
--}}
<div class="w-full h-full bg-grid overflow-auto relative">
    <!-- Background Effects -->
    <div class="fixed inset-0 pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-slate-500/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-slate-500/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 py-10 animate-enter ix-wrap">
        <!-- Header -->
        <div class="flex items-center justify-between mb-10 ix-head">
            {{-- Brand lockup (user, 2026-11-03): the Dashboard header's emblem, the shared x-live-emblem component (glossy blue plate,
                 shield badge, orbit with two moons, pulse, sheen) at 40 px (36 / 32 px on phones), beside the label in the
                 dashboard title's type. Negative block margins keep the top bar at its 16 px row height. --}}
            <div class="ix-brand">
                <x-live-emblem class="ix-mark" />
                <p class="ix-brand__label">Home Network Firewall</p>
            </div>
            {{-- Live status pill: green tint capsule, pinging dot, light sweep (bold but calm; same spot, row height kept) --}}
            <div class="flex items-center gap-2 text-xs font-semibold ix-status">
                <span class="w-2 h-2 rounded-full inline-block lv-dot lv-dot--live lv-tone-green"></span>
                System Active
            </div>
        </div>

        <!-- Hero Section: compact horizontal lockup from 900 px (emblem left, title + writeup right), stacked and centred below -->
        <div class="ix-hero">
            <!-- Shield emblem: 3D hexagon plate + shield badge, radar sweep, orbiting dots (static under reduced motion) -->
            <div class="relative inline-block ix-hero__art">
                <div class="ix-emblem" aria-hidden="true">
                    <div class="ix-emblem__art">
                        <div class="ix-glow"></div>
                        <div class="ix-floor"></div>

                        {{-- Sonar: two soft rings travelling out from the plate ("actively protecting") --}}
                        <span class="ix-sonar"></span>
                        <span class="ix-sonar" style="--d: 1.7s"></span>

                        <div class="ix-radar">
                            <span class="ix-radar__ring ix-radar__ring--outer"></span>
                            <span class="ix-radar__ring ix-radar__ring--inner"></span>
                            <span class="ix-radar__sweep"></span>
                        </div>

                        <div class="ix-persp">
                            <div class="ix-enter">
                                <div class="ix-sway">
                                    {{-- Orbit A: solid track, green arc, green + cyan dots --}}
                                    <div class="ix-ringin" style="--d: 350ms">
                                        <div class="ix-orbit ix-orbit--a">
                                            <div class="ix-orbit__track">
                                                <div class="ix-orbit__arc"></div>
                                                <div class="ix-pin" style="--x: 100%; --y: 50%"><div class="ix-planet"><span class="ix-ball ix-ball--green"></span></div></div>
                                                <div class="ix-pin" style="--x: 3.02%; --y: 32.9%"><div class="ix-planet ix-planet--sm"><span class="ix-ball ix-ball--cyan"></span></div></div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Hexagon plate (extruded, glossy) with a slowly turning inner hexagon --}}
                                    <div class="ix-plate">
                                        <svg width="132" height="132" viewBox="0 0 132 132">
                                            <defs>
                                                <linearGradient id="ixFace" x1="0.15" y1="0" x2="0.6" y2="1">
                                                    <stop offset="0" stop-color="#4FB3FF"/>
                                                    <stop offset="0.38" stop-color="#0A7CFF"/>
                                                    <stop offset="0.78" stop-color="#0058C2"/>
                                                    <stop offset="1" stop-color="#0B3A9E"/>
                                                </linearGradient>
                                                <linearGradient id="ixBevel" x1="0" y1="0" x2="0" y2="1">
                                                    <stop offset="0" stop-color="#FFFFFF" stop-opacity="0.75"/>
                                                    <stop offset="0.5" stop-color="#FFFFFF" stop-opacity="0.12"/>
                                                    <stop offset="1" stop-color="#FFFFFF" stop-opacity="0"/>
                                                </linearGradient>
                                                <radialGradient id="ixGloss" cx="0.32" cy="0.18" r="0.62">
                                                    <stop offset="0" stop-color="#FFFFFF" stop-opacity="0.42"/>
                                                    <stop offset="1" stop-color="#FFFFFF" stop-opacity="0"/>
                                                </radialGradient>
                                                <pattern id="ixDots" width="8" height="8" patternUnits="userSpaceOnUse">
                                                    <circle cx="4" cy="4" r="0.8" fill="#FFFFFF" fill-opacity="0.22"/>
                                                </pattern>
                                                <clipPath id="ixHexClip"><path d="M66 8 112.77 35v54L66 116 19.23 89V35Z"/></clipPath>
                                            </defs>
                                            <path class="ix-plate__side" d="M66 15 112.77 42v54L66 123 19.23 96V42Z" stroke-width="10" stroke-linejoin="round"/>
                                            <path d="M66 8 112.77 35v54L66 116 19.23 89V35Z" fill="url(#ixFace)" stroke="url(#ixFace)" stroke-width="10" stroke-linejoin="round"/>
                                            <g clip-path="url(#ixHexClip)">
                                                <rect width="132" height="132" fill="url(#ixDots)"/>
                                                <rect width="132" height="132" fill="url(#ixGloss)"/>
                                                <g transform="rotate(18 66 62)"><rect class="ix-plate__sheen" x="30" y="-10" width="18" height="150" fill="#FFFFFF" fill-opacity="0.22"/></g>
                                            </g>
                                            <path d="M66 5 115.36 33.5v57L66 119 16.64 90.5v-57Z" fill="none" stroke="url(#ixBevel)" stroke-width="1.5" stroke-linejoin="round"/>
                                            <g class="ix-plate__inner">
                                                <path d="M66 22 100.64 42v40L66 102 31.36 82V42Z" fill="#FFFFFF" fill-opacity="0.07" stroke="#FFFFFF" stroke-opacity="0.38" stroke-width="1" stroke-dasharray="3 4"/>
                                            </g>
                                        </svg>
                                    </div>

                                    {{-- Orbit B: dashed track, accent arc, pulsing accent dot + green dot (turns the other way) --}}
                                    <div class="ix-ringin" style="--d: 450ms">
                                        <div class="ix-orbit ix-orbit--b">
                                            <div class="ix-orbit__track">
                                                <div class="ix-orbit__arc"></div>
                                                <div class="ix-pin" style="--x: 75%; --y: 93.3%"><div class="ix-planet"><span class="ix-planet__pulse"></span><span class="ix-ball ix-ball--accent"></span></div></div>
                                                <div class="ix-pin" style="--x: 32.9%; --y: 3.02%"><div class="ix-planet ix-planet--sm"><span class="ix-ball ix-ball--green"></span></div></div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Shield badge in front --}}
                                    <div class="ix-shield">
                                        <div class="ix-shield__float">
                                            <div class="ix-shield__pop lv-pop" style="--d: 750ms">
                                                <svg width="62" height="72" viewBox="0 0 24 28" class="ix-shield__svg">
                                                    <defs>
                                                        <clipPath id="ixShieldClip"><path d="M12 2.5 4.5 5.5v6c0 4.6 3.2 8.6 7.5 10 4.3-1.4 7.5-5.4 7.5-10v-6Z"/></clipPath>
                                                        <linearGradient id="ixShieldFace" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#F6FAFF"/><stop offset="1" stop-color="#C9DEFF"/></linearGradient>
                                                    </defs>
                                                    <path d="M12 3.6 4.9 6.6v6c0 4.6 3.2 8.6 7.5 10 4.3-1.4 7.5-5.4 7.5-10v-6Z" fill="#5C8FE6" transform="translate(0.5 1.2)"/>
                                                    <path d="M12 2.5 4.5 5.5v6c0 4.6 3.2 8.6 7.5 10 4.3-1.4 7.5-5.4 7.5-10v-6Z" fill="#FFFFFF"/>
                                                    <path d="M12 4.3 6.2 6.6v4.9c0 3.7 2.5 6.9 5.8 8.1 3.3-1.2 5.8-4.4 5.8-8.1V6.6Z" fill="url(#ixShieldFace)"/>
                                                    <g clip-path="url(#ixShieldClip)"><rect class="ix-shield__sheen" x="2" y="0" width="5" height="26" fill="#FFFFFF" fill-opacity="0.85"/></g>
                                                    <path class="lv-draw" style="--d: 1150ms" pathLength="1" d="M8.6 12.2l2.3 2.3 4.5-4.7" fill="none" stroke="#0058C2" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <span class="ix-particle" style="--x: 38%; --y: 74%; --size: 2px; --d: 1.8s; --dur: 6s"></span>
                        <span class="ix-particle" style="--x: 47%; --y: 80%; --size: 3px; --d: 3.2s; --dur: 6.6s"></span>
                        <span class="ix-particle" style="--x: 57%; --y: 76%; --size: 2px; --d: 4.4s; --dur: 5.6s"></span>
                        <span class="ix-particle" style="--x: 63%; --y: 82%; --size: 2px; --d: 2.6s; --dur: 7s"></span>
                        <span class="ix-particle" style="--x: 43%; --y: 86%; --size: 2px; --d: 5.4s; --dur: 6.2s"></span>
                    </div>
                </div>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold lv-display ix-title lv-rise" style="--d: 120ms">
                <span>Network Security</span>
                <br>
                <span class="ix-title__accent">Firewall</span>
            </h1>
            <p class="text-slate-400 text-base ix-sub lv-rise" style="--d: 220ms">
                Advanced threat detection and network scanning powered by Cisco security intelligence
            </p>
        </div>

        <!-- Action Cards: 6-column grid (row 1: three cards × 2 columns, row 2: two cards × 3 columns), equal row heights -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 md:auto-rows-fr gap-6 mb-10">
            <!-- Quick Scan -->
            <div class="glass-card p-7 cursor-pointer group flex flex-col lg:col-span-2" onclick="startQuickScan()">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-4 lv-tile lv-tone-accent lv-pop" style="--d: 260ms">
                    <x-live-icon name="bolt" size="28" />
                </div>
                <h3 class="text-xl font-bold text-white mb-2 ix-card-title">Quick Scan</h3>
                <p class="text-sm text-slate-400 mb-5">Fast network vulnerability assessment (~20s)</p>
                <button type="button" class="mt-auto w-full py-3 px-6 rounded-full text-base font-semibold lv-btn">
                    <x-live-icon name="bolt" size="18" /> Run Quick Scan
                </button>
            </div>

            <!-- Full Scan -->
            <div class="glass-card p-7 cursor-pointer group flex flex-col lg:col-span-2" onclick="startFullScan()">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-4 lv-tile lv-tone-indigo lv-pop" style="--d: 320ms">
                    <x-live-icon name="magnifier" size="28" />
                </div>
                <h3 class="text-xl font-bold text-white mb-2 ix-card-title">Full Scan</h3>
                <p class="text-sm text-slate-400 mb-5">Deep security analysis and threat detection (~45s)</p>
                <button type="button" class="mt-auto w-full py-3 px-6 rounded-full text-base font-semibold lv-btn">
                    <x-live-icon name="magnifier" size="18" /> Run Full Scan
                </button>
            </div>

            <!-- Clean Up Tool -->
            <div class="glass-card p-7 cursor-pointer group flex flex-col lg:col-span-2" onclick="startCleanupScan()">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-4 lv-tile lv-tone-purple lv-pop" style="--d: 380ms">
                    <x-live-icon name="sparkles" size="28" />
                </div>
                <h3 class="text-xl font-bold text-white mb-2 ix-card-title">Clean Up Tool</h3>
                <p class="text-sm text-slate-400 mb-5">System cleanup and optimization scan (~35s)</p>
                <button type="button" class="mt-auto w-full py-3 px-6 rounded-full text-base font-semibold lv-btn">
                    <x-live-icon name="sparkles" size="18" /> Run Cleanup
                </button>
            </div>

            <!-- PC Junk Removal -->
            <div class="glass-card p-7 cursor-pointer group flex flex-col lg:col-span-3" onclick="startJunkRemoval()">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-4 lv-tile lv-tone-red lv-pop" style="--d: 440ms">
                    <x-live-icon name="trash" size="28" />
                </div>
                <h3 class="text-xl font-bold text-white mb-2 ix-card-title">PC Junk Removal</h3>
                <p class="text-sm text-slate-400 mb-5">Remove junk files and free up space (~35s)</p>
                <button type="button" class="mt-auto w-full py-3 px-6 rounded-full text-base font-semibold lv-btn">
                    <x-live-icon name="trash" size="18" /> Remove Junk
                </button>
            </div>

            <!-- Dashboard -->
            <div class="glass-card p-7 cursor-pointer group flex flex-col md:col-span-2 lg:col-span-3" onclick="navigateTo('{{ route('firewall.dashboard') }}')">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-4 lv-tile lv-tone-teal lv-pop" style="--d: 500ms">
                    <x-live-icon name="square.grid" size="28" />
                </div>
                <h3 class="text-xl font-bold text-white mb-2 ix-card-title">Dashboard</h3>
                <p class="text-sm text-slate-400 mb-5">View network status and security overview</p>
                <button type="button" class="mt-auto w-full py-3 px-6 rounded-full text-base font-semibold lv-btn">
                    <x-live-icon name="square.grid" size="18" /> Open Dashboard
                </button>
            </div>
        </div>

        <!-- Features -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center py-5 px-3 rounded-2xl border ix-feature">
                <div class="text-xs font-medium mb-1 ix-feature__label">Real-time</div>
                <div class="text-base font-semibold text-white">Threat Monitoring</div>
            </div>
            <div class="text-center py-5 px-3 rounded-2xl border ix-feature">
                <div class="text-xs font-medium mb-1 ix-feature__label">Advanced</div>
                <div class="text-base font-semibold text-white">IP Detection</div>
            </div>
            <div class="text-center py-5 px-3 rounded-2xl border ix-feature">
                <div class="text-xs font-medium mb-1 ix-feature__label">Intelligent</div>
                <div class="text-base font-semibold text-white">Speed Analysis</div>
            </div>
            <div class="text-center py-5 px-3 rounded-2xl border ix-feature">
                <div class="text-xs font-medium mb-1 ix-feature__label">System</div>
                <div class="text-base font-semibold text-white">Optimization</div>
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

<style>
    /* ==========================================================================
       Overview (live) · page styles. Scoped with the ix- prefix. Tokens: resources/css/live/tokens.css.
       Emblem adapted from the new design's board-02 hero art (sec/pages/overview.css): same orbit
       geometry and counter-rotation, hexagon plate and shield badge, re-coloured to sit on the page
       (light and dark) instead of the dark blue hero panel. Motion: kit easings; static under reduced motion.
       ========================================================================== */

    /* Theme colours of the emblem (light = default theme) */
    .ix-emblem {
        --ix-orbit: rgb(var(--accent-rgb) / 0.30);
        --ix-ring: rgb(var(--accent-rgb) / 0.16);
        --ix-glow: rgb(var(--accent-rgb) / 0.16);
        --ix-floor: rgba(0, 30, 90, 0.26);
        --ix-plate-shadow: rgba(0, 50, 140, 0.30);
        --ix-side: #08307F;
        --ix-particle: rgb(var(--accent-rgb) / 0.55);
        --ix-sonar: rgb(var(--accent-rgb) / 0.42);
        --ix-sonar-fill: rgb(var(--accent-rgb) / 0.08);
    }
    :root[data-theme="dark"] .ix-emblem {
        --ix-orbit: rgba(255, 255, 255, 0.22);
        --ix-ring: rgba(255, 255, 255, 0.09);
        --ix-glow: rgb(var(--accent-rgb) / 0.22);
        --ix-floor: rgb(var(--accent-rgb) / 0.20);
        --ix-plate-shadow: rgba(0, 0, 0, 0.55);
        --ix-side: #062463;
        --ix-particle: rgba(207, 246, 255, 0.75);
        --ix-sonar: rgb(var(--accent-rgb) / 0.50);
        --ix-sonar-fill: rgb(var(--accent-rgb) / 0.10);
    }

    /* Box: 286 × 220 (the 260 × 200 art at 1.1; phones: 244 × 188 at 0.94; horizontal hero: 220 × 168 at 0.84) */
    .ix-emblem { position: relative; width: 286px; height: 220px; }
    .ix-emblem__art { position: absolute; left: 50%; top: 0; width: 260px; height: 200px; margin-left: -130px; transform-origin: 50% 0; transform: scale(1.1); }
    @media (max-width: 767px) {
        .ix-emblem { width: 244px; height: 188px; }
        .ix-emblem__art { transform: scale(0.94); }
    }
    /* Small phones (< 345 px): the swaying 3D orbits and the soft glow reach past the screen edge; clip them there
       (the wrap is the full screen width at these sizes) so the page never scrolls sideways */
    @media (max-width: 479px) { .ix-wrap { overflow-x: clip; } }

    /* Hero layout (user, 2026-11-03: the first card row and its buttons must be visible without scrolling).
       Below 900 px: stacked and centred, as before (emblem, title, writeup).
       900-1279 px: a centred lockup, emblem on the left, title with the writeup under it, left-aligned, centred on the emblem.
       1280 px and up: one band across the content width: emblem, title, then the writeup on the right behind a hairline,
       its right edge on the card grid's right edge. Vertical gaps tighten so row 1 ends ~550 px from the top. */
    .ix-hero { text-align: center; margin-bottom: 56px; }
    .ix-hero__art { margin-bottom: 24px; }
    .ix-title { margin-bottom: 16px; line-height: 1.07; letter-spacing: -0.016em; }
    .ix-sub { max-width: 32rem; margin-inline: auto; }
    @media (min-width: 900px) {
        .ix-wrap { padding-top: 36px; }
        .ix-head { margin-bottom: 34px; }
        .ix-hero {
            display: grid; justify-content: center; align-items: center; text-align: left; column-gap: 40px; margin-bottom: 44px;
            grid-template-columns: auto auto;
            grid-template-rows: 1fr auto auto 1fr;
            grid-template-areas: "art ." "art title" "art sub" "art .";
        }
        .ix-hero__art { grid-area: art; margin: 0; }
        .ix-emblem { width: 220px; height: 168px; }
        /* art 6 px lower in its box: the plate centres on the title block and clears the top-bar brand tile */
        .ix-emblem__art { transform: translateY(6px) scale(0.84); }
        .ix-title { grid-area: title; margin: 0 0 12px; font-size: 2.75rem; line-height: 1.06; letter-spacing: -0.018em; }
        .ix-sub { grid-area: sub; margin: 0; max-width: 27.5rem; font-size: 1.0625rem; line-height: 1.5; letter-spacing: -0.008em; text-wrap: pretty; }
    }
    @media (min-width: 1280px) {
        .ix-hero {
            justify-content: stretch; column-gap: 44px;
            grid-template-columns: auto auto minmax(0, 1fr);
            grid-template-rows: auto;
            grid-template-areas: "art title sub";
        }
        .ix-title { margin: 0; font-size: 3.25rem; }
        .ix-sub { justify-self: end; max-width: 22.5rem; padding-left: 28px; border-left: 1px solid var(--line); }
    }

    /* Sonar rings from the plate: hairline accent circles that grow and fade, staggered */
    .ix-sonar { position: absolute; left: 50%; top: 90px; width: 136px; height: 136px; margin: -68px 0 0 -68px; border-radius: 50%;
        border: 1.5px solid var(--ix-sonar); background: radial-gradient(closest-side, transparent 70%, var(--ix-sonar-fill));
        opacity: 0; animation: ix-sonar 3.4s var(--ease-out) var(--d, 0s) infinite backwards; pointer-events: none; }

    /* Soft light behind the plate, floor shadow under it (breathes with the shield's float) */
    .ix-glow { position: absolute; left: 50%; top: 90px; width: 300px; height: 300px; margin: -150px 0 0 -150px; border-radius: 50%;
        background: radial-gradient(circle at center, var(--ix-glow) 0%, transparent 62%); animation: ix-breathe 8s ease-in-out infinite; }
    .ix-floor { position: absolute; left: 50%; bottom: 0; width: 150px; height: 20px; margin-left: -75px; border-radius: 50%;
        background: radial-gradient(closest-side, var(--ix-floor), transparent); animation: ix-floor 6s ease-in-out infinite; }

    /* Radar: two hairline rings and a sweep turning on the outer one (scanning) */
    .ix-radar { position: absolute; left: 50%; top: 90px; width: 184px; height: 184px; margin: -92px 0 0 -92px; animation: ix-ringin 1.5s var(--ease-out) 200ms both, lvfade 1s var(--ease-out) 200ms both; }
    .ix-radar__ring { position: absolute; border-radius: 50%; border: 1px solid var(--ix-ring); }
    .ix-radar__ring--outer { inset: 0; }
    .ix-radar__ring--inner { inset: 22px; border-style: dashed; }
    .ix-radar__sweep { position: absolute; inset: -1px; border-radius: 50%;
        background: conic-gradient(from 0deg, rgb(var(--accent-rgb) / 0) 0deg 270deg, rgb(var(--accent-rgb) / 0.85) 352deg, rgb(var(--accent-rgb) / 0) 360deg);
        -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 3px), #000 calc(100% - 2.5px));
        mask: radial-gradient(farthest-side, transparent calc(100% - 3px), #000 calc(100% - 2.5px));
        animation: ix-spin 4s linear infinite; }

    /* 3D stage: perspective, entrance, slow sway */
    .ix-persp, .ix-enter, .ix-sway, .ix-ringin { position: absolute; inset: 0; }
    .ix-persp { perspective: 1000px; perspective-origin: 50% 90px; animation: lvfade 1s var(--ease-out) 150ms both; }
    .ix-enter, .ix-sway, .ix-ringin { transform-style: preserve-3d; }
    .ix-enter { animation: ix-orbin 1.6s var(--ease-out) 150ms both; }
    .ix-sway { animation: ix-sway 16s ease-in-out infinite; }
    .ix-ringin { animation: ix-ringin 1.5s var(--ease-out) var(--d) both; }

    /* Hexagon plate */
    .ix-plate { position: absolute; left: 50%; top: 90px; width: 132px; height: 132px; margin: -62px 0 0 -66px; }
    .ix-plate > svg { display: block; overflow: visible; filter: drop-shadow(0 16px 22px var(--ix-plate-shadow)); }
    .ix-plate__side { fill: var(--ix-side); stroke: var(--ix-side); }
    .ix-plate__inner { transform-box: view-box; transform-origin: 66px 62px; animation: ix-spinr 40s linear infinite; }
    .ix-plate__sheen { transform-box: fill-box; transform: translateX(-300%); animation: ix-sheen 7s var(--ease-inout) 2.8s infinite backwards; }

    /* Orbits: a tilted plane, the turning track with its arc, and dots that counter-rotate to face the viewer */
    .ix-orbit { position: absolute; left: 50%; top: 90px; transform-style: preserve-3d; }
    .ix-orbit--a { width: 244px; height: 244px; margin: -122px 0 0 -122px; transform: rotateZ(-16deg) rotateX(72deg); }
    .ix-orbit--b { width: 204px; height: 204px; margin: -102px 0 0 -102px; transform: rotateZ(24deg) rotateX(66deg); }
    .ix-orbit__track { position: absolute; inset: 0; border-radius: 50%; transform-style: preserve-3d; }
    .ix-orbit--a .ix-orbit__track { box-shadow: inset 0 0 0 1.2px var(--ix-orbit); animation: ix-orbA 15s linear infinite; }
    .ix-orbit--b .ix-orbit__track { box-sizing: border-box; border: 1.2px dashed var(--ix-orbit); animation: ix-orbB 21s linear infinite; }
    .ix-orbit__arc { position: absolute; inset: 0; border-radius: 50%;
        -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 2.6px), #000 calc(100% - 2px));
        mask: radial-gradient(farthest-side, transparent calc(100% - 2.6px), #000 calc(100% - 2px)); }
    .ix-orbit--a .ix-orbit__arc { background: conic-gradient(from 90deg, rgb(var(--green-rgb) / 0) 0deg 250deg, rgb(var(--green-rgb) / 0.9) 360deg); }
    .ix-orbit--b .ix-orbit__arc { inset: -1.2px; background: conic-gradient(from 150deg, rgb(var(--accent-rgb) / 0.9) 0deg, rgb(var(--accent-rgb) / 0) 100deg, rgb(var(--accent-rgb) / 0) 360deg); }
    .ix-pin { position: absolute; left: var(--x); top: var(--y); width: 0; height: 0; transform-style: preserve-3d; }
    .ix-planet { position: absolute; left: -6px; top: -6px; width: 12px; height: 12px; }
    .ix-planet--sm { left: -4.5px; top: -4.5px; width: 9px; height: 9px; }
    .ix-orbit--a .ix-planet { transform: rotateX(-72deg) rotateZ(16deg); animation: ix-cntA 15s linear infinite; }
    .ix-orbit--b .ix-planet { transform: rotateX(-66deg) rotateZ(-24deg); animation: ix-cntB 21s linear infinite; }
    .ix-ball { position: relative; display: block; width: 100%; height: 100%; border-radius: 50%;
        background: radial-gradient(circle at 35% 30%, var(--hi), var(--c) 55%, var(--lo));
        box-shadow: 0 2px 5px rgba(0, 20, 60, 0.25), 0 0 8px var(--soft); }
    .ix-ball--green  { --hi: #DFFFE9; --c: #30D158; --lo: #157A33; --soft: rgba(48, 209, 88, 0.45); }
    .ix-ball--cyan   { --hi: #E8FBFF; --c: #3CD3FE; --lo: #0A86B0; --soft: rgba(60, 211, 254, 0.45); }
    .ix-ball--accent { --hi: #DCEEFF; --c: #0A84FF; --lo: #0050A8; --soft: rgba(10, 132, 255, 0.45); }
    .ix-planet__pulse { position: absolute; inset: -4px; border-radius: 50%; background: rgb(var(--accent-rgb) / 0.45); opacity: 0; animation: ix-pulse 2.4s ease-out infinite; }

    /* Shield badge (in front of the plate) */
    .ix-shield { position: absolute; left: 50%; top: 90px; width: 62px; height: 72px; margin: -30px 0 0 -31px; transform: translateZ(44px); }
    .ix-shield__float, .ix-shield__pop { width: 100%; height: 100%; }
    .ix-shield__float { animation: ix-float 6s ease-in-out infinite; }
    .ix-shield__svg { display: block; overflow: visible; filter: drop-shadow(0 10px 16px rgba(0, 16, 60, 0.42)); }
    .ix-shield__sheen { transform-box: fill-box; transform: translateX(-160%); animation: ix-sheen 6s var(--ease-inout) 2.4s infinite backwards; }

    /* Particles rising from the plate */
    .ix-particle { position: absolute; left: var(--x); top: var(--y); width: var(--size); height: var(--size); border-radius: 50%;
        background: var(--ix-particle); opacity: 0; animation: ix-part var(--dur) linear var(--d) infinite backwards; }

    @keyframes ix-spin    { to { transform: rotate(360deg); } }
    @keyframes ix-spinr   { to { transform: rotate(-360deg); } }
    @keyframes ix-orbin   { from { transform: translate3d(0, 30px, -140px) rotateX(40deg) scale(0.7); } to { transform: none; } }
    @keyframes ix-ringin  { from { transform: scale(0.35); } to { transform: none; } }
    @keyframes ix-sway    { 0%, 100% { transform: rotateX(8deg) rotateY(-12deg); } 50% { transform: rotateX(2deg) rotateY(12deg); } }
    @keyframes ix-float   { 0%, 100% { transform: translate3d(0, 0, 0); } 50% { transform: translate3d(0, -7px, 0); } }
    @keyframes ix-floor   { 0%, 100% { transform: scale(1); opacity: 1; } 50% { transform: scale(0.82); opacity: 0.6; } }
    @keyframes ix-breathe { 0%, 100% { transform: scale(0.94); opacity: 0.85; } 50% { transform: scale(1.04); opacity: 1; } }
    @keyframes ix-sheen   { 0% { transform: translateX(-300%); } 50%, 100% { transform: translateX(500%); } }
    @keyframes ix-sonar   { 0% { transform: scale(0.92); opacity: 0; } 12% { opacity: 1; } 100% { transform: scale(1.95); opacity: 0; } }
    @keyframes ix-pulse   { 0% { transform: scale(0.6); opacity: 0.9; } 100% { transform: scale(2.6); opacity: 0; } }
    @keyframes ix-part    { 0% { transform: translate3d(0, 0, 0) scale(1); opacity: 0; } 15% { opacity: 1; } 100% { transform: translate3d(0, -96px, 0) scale(0.4); opacity: 0; } }
    @keyframes ix-orbA    { to { transform: rotateZ(360deg); } }
    @keyframes ix-cntA    { from { transform: rotateZ(0deg) rotateX(-72deg) rotateZ(16deg); } to { transform: rotateZ(-360deg) rotateX(-72deg) rotateZ(16deg); } }
    @keyframes ix-orbB    { to { transform: rotateZ(-360deg); } }
    @keyframes ix-cntB    { from { transform: rotateZ(0deg) rotateX(-66deg) rotateZ(-24deg); } to { transform: rotateZ(360deg) rotateX(-66deg) rotateZ(-24deg); } }

    /* Header status pill: green tint over card material, hairline edge, soft depth; a light sweep crosses it every 5 s.
       Padding is cancelled by negative block margins so the header row keeps its 16 px height. */
    .ix-status {
        position: relative; isolation: isolate; overflow: hidden;
        padding: 6px 12px 6px 10px; margin: -7px 0; border-radius: 999px;
        color: var(--green-text); letter-spacing: 0.01em; white-space: nowrap; flex: none;
        border: 1px solid rgb(var(--green-rgb) / 0.30);
        background: linear-gradient(180deg, rgb(var(--green-rgb) / 0.16), rgb(var(--green-rgb) / 0.07)), var(--card-solid);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.6), 0 1px 2px rgba(0, 0, 0, 0.05), 0 4px 12px rgba(0, 0, 0, 0.06);   /* neutral lift, no green halo */
        animation: lvfade 1s var(--ease-out) 300ms both;
    }
    :root[data-theme="dark"] .ix-status {
        background: linear-gradient(180deg, rgb(var(--green-rgb) / 0.20), rgb(var(--green-rgb) / 0.09)), var(--card-solid);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08), 0 6px 18px rgba(0, 0, 0, 0.4);
    }
    .ix-status::after {
        content: ""; position: absolute; inset: 0; z-index: -1; pointer-events: none;
        background: linear-gradient(105deg, transparent 30%, rgb(255 255 255 / 0.55) 50%, transparent 70%);
        transform: translateX(-130%); animation: ix-pill-sheen 5s var(--ease-inout) 1.6s infinite backwards;
    }
    :root[data-theme="dark"] .ix-status::after { background: linear-gradient(105deg, transparent 30%, rgb(255 255 255 / 0.14) 50%, transparent 70%); }
    .ix-status .lv-dot { flex-shrink: 0; }
    @keyframes ix-pill-sheen { 0% { transform: translateX(-130%); } 40%, 100% { transform: translateX(130%); } }

    /* Top-bar brand lockup: the shared x-live-emblem component (same art, depth and motion as the Dashboard header; styles in
       resources/css/live/components.css) at 40 px, and the label in the dashboard title's type, scaled down. The tile's
       negative block margins keep the row at the label's 16 px, so the hero and the cards do not move. */
    .ix-brand { display: flex; align-items: center; gap: 14px; min-width: 0; }
    .ix-brand__label { font-family: var(--font-display); font-optical-sizing: auto; font-size: 17px; line-height: 16px; font-weight: 700;
        letter-spacing: -0.02em; color: var(--ink); white-space: nowrap; }
    .ix-mark { --em: 40px; margin-block: -12px; }
    .ix-mark .lv-emblem__check { stroke-width: 2.4; }
    /* Phones: 36 px tile; the label scales with the width (15 px at 390, 13 px at 360) so the lockup and the
       one-line "System Active" capsule always share the row (the row stays 16 px) */
    @media (max-width: 639px) {
        .ix-brand { gap: 12px; }
        .ix-brand__label { font-size: clamp(11px, calc(6.667vw - 11px), 15px); letter-spacing: -0.015em; }
        .ix-mark { --em: 36px; margin-block: -10px; }
    }
    @media (max-width: 374px) {
        .ix-brand { gap: 11px; }
        .ix-mark { --em: 32px; margin-block: -8px; }
    }
    @media (max-width: 339px) {
        .ix-status { padding-inline: 8px 9px; gap: 6px; font-size: 11px; }
    }

    /* Title (user, 2026-11-03: professional, not heavy): Apple semibold display (lv-display 650, -0.018em), line 1 in
       deep ink, line 2 in Apple's blue → indigo gradient text (#0071E3 → #5E5CE6 light, #2997FF → #7D7AFF dark). No glow. */
    .ix-title { color: var(--ink); }
    .ix-title__accent {
        background: var(--brand-text); -webkit-background-clip: text; background-clip: text;
        color: transparent; -webkit-text-fill-color: transparent;
    }
    .ix-sub { color: var(--ink2); }
    .ix-card-title { font-family: var(--font-display); font-optical-sizing: auto; letter-spacing: -0.016em; }

    /* Feature tiles: the card surface and floating shadow (were a dark translucent panel with a cyan border) */
    .ix-feature {
        background: var(--card-surface);
        border-color: var(--card-border);
        box-shadow: var(--card-shadow);
    }
    .ix-feature__label { color: var(--accent-text); }

    /* Reduced motion: motion.css stops every animation; keep the art complete and still */
    @media (prefers-reduced-motion: reduce) {
        .ix-particle, .ix-planet__pulse, .ix-plate__sheen, .ix-shield__sheen, .ix-sonar, .ix-status::after { display: none; }
    }
</style>
@endsection
