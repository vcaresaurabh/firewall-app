<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>{{ $message->title }} · Home Network Firewall</title>
    <link rel="icon" type="image/png" sizes="192x192" href="/images/push/icon-192.png">
    <link rel="manifest" href="/manifest.webmanifest">
    @include('partials.live-head')
    @vite(['resources/css/live-standalone.css'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { min-height: 100%; font-family: var(--font-ui); color: var(--ink); }
        body { background: var(--page-bg), var(--bg-end); background-repeat: no-repeat; background-attachment: fixed; padding: 28px 16px 60px; }
        .wrap { max-width: 720px; margin: 0 auto; }
        .brand { display: flex; align-items: center; gap: 10px; margin-bottom: 18px; color: var(--ink2); font-size: 14px; font-weight: 600; }
        .brand img { width: 32px; height: 32px; border-radius: 9px; }
        .card { background: var(--card-surface); border: 1px solid var(--card-border); border-radius: 22px; box-shadow: var(--card-shadow), 0 24px 60px rgba(0, 30, 90, .08); overflow: hidden; }
        .hero { display: block; width: 100%; max-height: 360px; object-fit: cover; background: var(--fill); }
        .inner { padding: 26px 28px 30px; }
        h1 { font-size: 26px; line-height: 1.25; font-weight: 750; letter-spacing: -0.02em; }
        .when { font-size: 13px; color: var(--ink2); margin: 6px 0 18px; }
        .rich { font-size: 16.5px; line-height: 1.65; color: var(--ink); }
        .rich p, .rich ul, .rich h3 { margin: 0 0 14px; }
        .rich h3 { font-size: 19px; font-weight: 700; margin-top: 6px; }
        .rich ul { padding-left: 22px; }
        .rich a { color: var(--accent-text); font-weight: 600; text-decoration: underline; text-underline-offset: 2px; }
        .rich mark { background: #FFE58A; color: #1d1d1f; padding: 0 3px; border-radius: 4px; }
        .pm-c-red { color: #E5352B; } .pm-c-orange { color: #E67700; } .pm-c-green { color: #1E9E4A; }
        .pm-c-blue { color: #0A6CDE; } .pm-c-purple { color: #8A3FD1; } .pm-c-gray { color: #6E6E73; }
        .cta { display: inline-flex; align-items: center; gap: 8px; margin-top: 10px; height: 46px; padding: 0 20px; border-radius: 13px; font-weight: 650; color: #fff; background: linear-gradient(180deg, var(--accent-fill), var(--accent-fill-2)); text-decoration: none; }
        .buttons { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 8px; }
        .btn2 { display: inline-flex; align-items: center; height: 46px; padding: 0 18px; border-radius: 13px; font-weight: 600; color: var(--ink); background: var(--fill); text-decoration: none; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="brand"><img src="/images/push/icon-192.png" alt=""> Home Network Firewall</div>
    <article class="card">
        @if($message->image)
            <img class="hero" src="{{ $message->image }}" alt="">
        @endif
        <div class="inner">
            <h1>{{ $message->title }}</h1>
            <p class="when" data-ts="{{ optional($message->sent_at)->toIso8601String() }}">{{ optional($message->sent_at)->format('d M Y, H:i') }} UTC</p>
            <div class="rich">{!! $html !!}</div>
            @php
                // One button per destination: the notification's own page first, then its buttons, then the dashboard
                $links = [];
                if ($message->url && $message->url !== '/') {
                    $links[$message->url] = ['title' => 'Continue', 'primary' => true];
                }
                foreach ($message->actions ?? [] as $a) {
                    $links[$a['url']] ??= ['title' => $a['title'], 'primary' => false];
                }
                $links['/dashboard'] ??= ['title' => 'Open dashboard', 'primary' => false];
            @endphp
            <div class="buttons">
                @foreach($links as $href => $l)
                    <a class="{{ $l['primary'] ? 'cta' : 'btn2' }}" href="{{ $href }}" @if(str_starts_with($href, 'https://')) target="_blank" rel="noopener noreferrer" @endif>{{ $l['title'] }}</a>
                @endforeach
            </div>
        </div>
    </article>
</div>
<script>
document.querySelectorAll('[data-ts]').forEach(function (el) {
    var d = new Date(el.dataset.ts);
    if (!isNaN(d)) el.textContent = d.toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' });
});
</script>
</body>
</html>
