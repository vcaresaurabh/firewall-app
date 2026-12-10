{{--
    LIVE-VERSION icon (24x24 stroke glyph, round caps, stroke = currentColor).

    <x-live-icon name="bolt" />                               18px, stroke 2 (button default)
    <x-live-icon name="magnifier" size="20" stroke="2.2" />
    <x-live-icon name="pin" size="12" aria-label="GPS" />     labelled: role="img" instead of aria-hidden

    Use it where an emoji sat in a button (same spot, size ≈ the emoji's font size: text-base → 18,
    text-sm → 16, text-xs → 13). The glyph takes the text colour: white on .lv-btn, tone on
    .lv-tile--soft, accent on .lv-btn--glass. Inline (non-flex) buttons: the .lv-icon class aligns it
    to the text without growing the line box.
    In JavaScript (innerHTML): liveIcon('pin', 12) returns the same <svg> markup (layout head).
    Names: resources/views/partials/live-icons.php (list in docs/live-reskin.md › Icons).
--}}
@props(['name', 'size' => 18, 'stroke' => 2, 'filled' => null])
@php
    $lvPaths = $GLOBALS['__live_icon_paths'] ??= require resource_path('views/partials/live-icons.php');
    if (! isset($lvPaths[$name]) && config('app.debug')) {
        throw new \InvalidArgumentException("Unknown live icon [{$name}].");
    }
    $lvD = $lvPaths[$name] ?? $lvPaths['info.circle'];
    $lvFilled = $filled === null ? (str_ends_with($name, '.fill') || $name === 'sparkle') : (bool) $filled;
    $lvA11y = $attributes->has('aria-label') ? ['role' => 'img'] : ['aria-hidden' => 'true'];
@endphp
<svg {{ $attributes->merge(['class' => 'lv-icon'])->merge($lvA11y) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" focusable="false" @if ($lvFilled) fill="currentColor" stroke="none" @else fill="none" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round" @endif><path d="{{ $lvD }}"/></svg>
