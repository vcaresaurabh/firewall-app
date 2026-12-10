{{--
    LIVE-VERSION brand emblem: the new design's security tile (glossy blue plate with a dot texture, white shield
    badge with a drawn check, dashed orbit with two moons, pulse ring, light sweep). One component for the
    Dashboard header and the Overview top bar (user, 2026-11-03).

    <x-live-emblem class="dh-emblem" />      size comes from the page CSS: .dh-emblem { --em: 64px; }
    Every part scales with --em (default 64px); the page sets the tile's placement (grid row, margins).
    Styles: .lv-emblem* in resources/css/live/components.css; static and complete under reduced motion.
--}}
@php
    $GLOBALS['__lv_emblem_n'] = ($GLOBALS['__lv_emblem_n'] ?? 0) + 1;
    $lvEm = 'lvEm' . $GLOBALS['__lv_emblem_n'];
@endphp
<div {{ $attributes->merge(['class' => 'lv-emblem', 'aria-hidden' => 'true']) }}>
    <span class="lv-emblem__halo"></span>
    <span class="lv-emblem__orbit"><i class="lv-emblem__moon"></i><i class="lv-emblem__moon lv-emblem__moon--b"></i></span>
    <span class="lv-emblem__plate lv-pop" style="--d: 120ms">
        <svg class="lv-emblem__shield" viewBox="0 0 24 28" focusable="false">
            <defs>
                <clipPath id="{{ $lvEm }}Clip"><path d="M12 2.5 4.5 5.5v6c0 4.6 3.2 8.6 7.5 10 4.3-1.4 7.5-5.4 7.5-10v-6Z"/></clipPath>
                <linearGradient id="{{ $lvEm }}Face" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#F6FAFF"/><stop offset="1" stop-color="#C9DEFF"/></linearGradient>
            </defs>
            <path d="M12 3.6 4.9 6.6v6c0 4.6 3.2 8.6 7.5 10 4.3-1.4 7.5-5.4 7.5-10v-6Z" fill="#0B3A9E" fill-opacity="0.55" transform="translate(0.5 1.2)"/>
            <path d="M12 2.5 4.5 5.5v6c0 4.6 3.2 8.6 7.5 10 4.3-1.4 7.5-5.4 7.5-10v-6Z" fill="#FFFFFF"/>
            <path d="M12 4.3 6.2 6.6v4.9c0 3.7 2.5 6.9 5.8 8.1 3.3-1.2 5.8-4.4 5.8-8.1V6.6Z" fill="url(#{{ $lvEm }}Face)"/>
            <g clip-path="url(#{{ $lvEm }}Clip)"><rect class="lv-emblem__glint" x="2" y="0" width="5" height="26" fill="#FFFFFF" fill-opacity="0.85"/></g>
            <path class="lv-emblem__check lv-draw" style="--d: 700ms" pathLength="1" d="M8.6 12.2l2.3 2.3 4.5-4.7" fill="none" stroke="#0058C2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </span>
</div>
