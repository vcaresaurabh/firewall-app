{{--
    LIVE-VERSION head: theme before first paint + Apple font stack.
    Include FIRST inside <head>, before any stylesheet:  @include('partials.live-head')
    (layout.blade.php does; gate.blade.php can include it too.)

    Theme: LIGHT ONLY (user's choice, 2026-11-04): always <html data-theme="light">; ?theme= and saved choices
    are ignored. window.LiveTheme.get()/resolved() → 'light'; .set() does nothing.
--}}
<meta name="color-scheme" content="light">
<meta name="theme-color" content="#F2F2F7" id="lv-theme-color">
<script>
// Light theme only (user's choice, 2026-11-04). The dark tokens stay in the CSS but are never applied;
// a dark choice saved by earlier review builds (localStorage 'live-theme') is cleared.
(function () {
    var root = document.documentElement;
    try { localStorage.removeItem('live-theme'); } catch (e) {}
    root.setAttribute('data-theme', 'light');
    root.classList.remove('dark');
    root.style.colorScheme = 'light';
    window.LiveTheme = {
        get: function () { return 'light'; },
        resolved: function () { return 'light'; },
        set: function () {}
    };
})();
</script>
{{-- SF Pro on Apple devices (system font, nothing downloaded); Inter (optical sizes 14–32) everywhere else --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400..900&display=swap" rel="stylesheet">
