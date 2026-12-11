<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>Push notifications · Home Network Firewall Admin</title>
    <link rel="icon" type="image/png" sizes="192x192" href="/images/push/icon-192.png">
    @include('partials.live-head')
    @vite(['resources/css/live-standalone.css'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { min-height: 100%; font-family: var(--font-ui); color: var(--ink); }
        body { background: var(--page-bg), var(--bg-end); background-repeat: no-repeat; background-attachment: fixed; }
        .wrap { max-width: 1180px; margin: 0 auto; padding: 28px 20px 60px; }
        a { color: var(--accent-text); text-decoration: none; }

        .top { display: flex; align-items: center; gap: 14px; margin-bottom: 22px; }
        .top img { width: 46px; height: 46px; border-radius: 13px; }
        .top h1 { font-size: 24px; font-weight: 750; letter-spacing: -0.02em; }
        .top p { font-size: 13px; color: var(--ink2); margin-top: 2px; }
        .top .spacer { flex: 1; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            height: 38px; padding: 0 14px; border-radius: 11px; cursor: pointer; white-space: nowrap;
            font: inherit; font-size: 14px; font-weight: 600; color: var(--ink);
            background: var(--fill); border: 1px solid transparent;
        }
        .btn:hover { filter: brightness(0.97); }
        .btn--primary { color: #fff; background: linear-gradient(180deg, var(--accent-fill), var(--accent-fill-2)); }
        .btn--primary:disabled { opacity: .5; cursor: not-allowed; }
        .btn--sm { height: 30px; padding: 0 10px; font-size: 12.5px; border-radius: 9px; }
        .btn--danger { color: var(--red-text, #D70015); }
        .btn--lg { height: 46px; padding: 0 22px; font-size: 15px; border-radius: 13px; }

        .card {
            background: var(--card-surface); border: 1px solid var(--card-border); border-radius: 20px;
            box-shadow: var(--card-shadow), 0 18px 50px rgba(0, 30, 90, 0.06); padding: 22px;
        }
        .card h2 { font-size: 17px; font-weight: 700; margin-bottom: 4px; }
        .card .hint { font-size: 13px; color: var(--ink2); margin-bottom: 16px; line-height: 1.5; }

        .notice { border-radius: 14px; padding: 12px 16px; font-size: 14px; margin-bottom: 14px; line-height: 1.5; }
        .notice--ok { background: rgb(var(--green-rgb) / 0.12); color: var(--green-text); }
        .notice--warn { background: rgb(var(--orange-rgb) / 0.14); color: var(--orange-text); }
        .notice code { font-family: ui-monospace, Menlo, monospace; font-size: 12.5px; }

        .stats { display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; margin-bottom: 18px; }
        .stat { padding: 16px 18px; }
        .stat b { display: block; font-size: 26px; font-weight: 750; letter-spacing: -0.02em; }
        .stat span { font-size: 13px; color: var(--ink2); }
        .stat .dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 6px; vertical-align: middle; }
        .dot--on { background: var(--green-text, #1E9E4A); } .dot--off { background: var(--orange-text, #C35A00); }
        .stat b.small { font-size: 16px; padding: 6px 0 4px; }

        .grid { display: grid; grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr); gap: 18px; margin-bottom: 18px; align-items: start; }
        .sticky { position: sticky; top: 16px; }

        .section { border-top: 1px solid var(--line); padding-top: 16px; margin-top: 16px; }
        .section:first-of-type { border-top: 0; margin-top: 0; padding-top: 0; }
        .section-title { display: flex; align-items: baseline; gap: 8px; font-size: 14px; font-weight: 700; margin-bottom: 10px; }
        .section-title small { font-weight: 500; color: var(--ink2); font-size: 12.5px; }

        .field { margin-bottom: 12px; }
        .field > label, .label { display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; color: var(--ink2); margin-bottom: 6px; }
        .field input[type=text], .field input[type=url], .field input[type=datetime-local], .field textarea, .field select {
            width: 100%; padding: 10px 12px; font: inherit; font-size: 15px; color: var(--ink);
            background: var(--field); border: 1px solid var(--line); border-radius: 12px; outline: none;
        }
        .field textarea { min-height: 80px; resize: vertical; line-height: 1.5; }
        .field textarea.tall { min-height: 130px; font-family: ui-monospace, Menlo, Consolas, monospace; font-size: 13.5px; }
        .field input:focus, .field textarea:focus, .field select:focus { border-color: var(--accent); box-shadow: 0 0 0 4px rgb(var(--accent-rgb) / 0.16); }
        .field .err { font-size: 12px; color: var(--red-text, #D70015); margin-top: 5px; }
        .field .note { font-size: 12px; color: var(--ink2); margin-top: 5px; line-height: 1.45; }
        .row2 { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .row-btn { display: grid; grid-template-columns: 0.8fr 1.2fr; gap: 8px; margin-bottom: 8px; }

        .tools { display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 6px; }
        .tool { height: 28px; min-width: 30px; padding: 0 8px; border-radius: 8px; border: 1px solid var(--line); background: var(--card-solid); cursor: pointer; font: inherit; font-size: 13px; color: var(--ink); }
        .tool:hover { background: var(--fill); }
        .tool--emoji { font-size: 15px; padding: 0 5px; border-color: transparent; background: transparent; }
        .swatch { width: 22px; min-width: 22px; padding: 0; border-radius: 50%; border: 2px solid var(--card-solid); box-shadow: 0 0 0 1px var(--line); }

        .chips { display: flex; flex-wrap: wrap; gap: 8px; }
        .chips input { position: absolute; opacity: 0; pointer-events: none; }
        .chips label {
            display: inline-flex; align-items: center; gap: 6px; height: 34px; padding: 0 13px; border-radius: 999px; cursor: pointer;
            font-size: 13px; font-weight: 600; color: var(--ink); background: var(--fill); margin: 0;
        }
        .chips label small { font-weight: 500; color: var(--ink2); }
        .chips input:checked + label { color: #fff; background: var(--accent-fill); }
        .chips input:checked + label small { color: rgba(255,255,255,.8); }
        .chips input:focus-visible + label { box-shadow: 0 0 0 3px rgb(var(--accent-rgb) / 0.35); }

        .checks { display: grid; gap: 8px; margin-bottom: 12px; }
        .check { display: flex; gap: 10px; align-items: flex-start; font-size: 14px; cursor: pointer; }
        .check input { margin-top: 3px; width: 16px; height: 16px; accent-color: var(--accent-fill); }
        .check small { display: block; color: var(--ink2); font-size: 12.5px; }
        details.adv summary { cursor: pointer; font-size: 14px; font-weight: 700; list-style: none; }
        details.adv summary::-webkit-details-marker { display: none; }
        details.adv summary::before { content: '▸ '; color: var(--ink2); }
        details.adv[open] summary::before { content: '▾ '; }
        details.adv .inner { padding-top: 12px; }

        .img-pick { display: flex; gap: 12px; align-items: center; }
        .img-thumb { width: 96px; height: 48px; border-radius: 10px; object-fit: cover; background: var(--fill); display: none; }
        .img-thumb.on { display: block; }
        input[type=file] { font: inherit; font-size: 13px; color: var(--ink2); max-width: 100%; }

        .send-row { display: flex; align-items: center; gap: 12px; margin-top: 18px; flex-wrap: wrap; }
        .send-row small { color: var(--ink2); font-size: 13px; }

        /* Preview */
        .preview { border-radius: 16px; padding: 14px; background: var(--inset); box-shadow: var(--inset-shadow); }
        .preview + .preview { margin-top: 12px; }
        .preview__label { font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--ink3-text); margin-bottom: 8px; }
        .note { background: var(--card-solid); border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,.08); overflow: hidden; }
        .note__row { display: grid; grid-template-columns: 40px 1fr; gap: 12px; padding: 12px; }
        .note__row img { width: 40px; height: 40px; border-radius: 10px; }
        .note__app { font-size: 11px; color: var(--ink2); }
        .note__title { font-size: 14px; font-weight: 650; margin-top: 1px; word-break: break-word; }
        .note__body { font-size: 13px; color: var(--ink2); margin-top: 2px; word-break: break-word; white-space: pre-line; }
        .note__img { display: none; width: 100%; aspect-ratio: 2 / 1; object-fit: cover; background: var(--fill); }
        .note__img.on { display: block; }
        .note__btns { display: none; border-top: 1px solid var(--line); }
        .note__btns.on { display: flex; }
        .note__btns span { flex: 1; text-align: center; padding: 9px 6px; font-size: 13px; font-weight: 600; color: var(--accent-text); }
        .note__btns span + span { border-left: 1px solid var(--line); }
        .rich-prev { display: none; margin-top: 12px; background: var(--card-solid); border-radius: 14px; padding: 14px 16px; font-size: 14px; line-height: 1.6; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        .rich-prev.on { display: block; }
        .rich-prev p, .rich-prev ul, .rich-prev h3 { margin: 0 0 8px; }
        .rich-prev ul { padding-left: 20px; }
        .rich-prev h3 { font-size: 16px; }
        .rich-prev a { color: var(--accent-text); text-decoration: underline; }
        .rich-prev mark { background: #FFE58A; color: #1d1d1f; padding: 0 3px; border-radius: 4px; }
        .pm-c-red { color: #E5352B; } .pm-c-orange { color: #E67700; } .pm-c-green { color: #1E9E4A; }
        .pm-c-blue { color: #0A6CDE; } .pm-c-purple { color: #8A3FD1; } .pm-c-gray { color: #6E6E73; }
        .flags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; font-size: 12px; font-weight: 600; color: var(--ink2); padding: 0 10px 10px; border-bottom: 1px solid var(--line); }
        td { padding: 11px 10px; border-bottom: 1px solid var(--line); vertical-align: middle; }
        tr:last-child td { border-bottom: 0; }
        .dev { display: flex; align-items: center; gap: 10px; }
        .dev svg { flex: none; color: var(--accent-text); }
        .dev b { font-weight: 600; }
        .dev small, .sub { display: block; color: var(--ink2); font-size: 12px; }
        .badge { display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 999px; background: rgb(var(--accent-rgb) / 0.12); color: var(--accent-text); white-space: nowrap; }
        .badge--ok { background: rgb(var(--green-rgb) / 0.14); color: var(--green-text); }
        .badge--warn { background: rgb(var(--orange-rgb) / 0.16); color: var(--orange-text); }
        .badge--muted { background: var(--fill); color: var(--ink2); }
        .muted { color: var(--ink2); }
        .num { font-variant-numeric: tabular-nums; white-space: nowrap; }
        .actions { display: flex; gap: 6px; justify-content: flex-end; flex-wrap: wrap; }
        .actions form { display: inline; }
        .table-scroll { overflow-x: auto; }
        .empty { padding: 26px 10px; text-align: center; color: var(--ink2); font-size: 14px; }
        .steps { font-size: 14px; color: var(--ink2); padding-left: 18px; line-height: 1.6; }
        .steps b { color: var(--ink); }
        .msg-thumb { width: 44px; height: 22px; object-fit: cover; border-radius: 5px; vertical-align: middle; margin-right: 6px; background: var(--fill); }
        [hidden] { display: none !important; }

        @media (max-width: 980px) {
            .grid { grid-template-columns: 1fr; }
            .sticky { position: static; }
            .stats { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 560px) {
            .top h1 { font-size: 20px; }
            .top .site { display: none; }
            th.hide-sm, td.hide-sm { display: none; }
            .row2, .row-btn { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
@php
    $devIcon = fn ($mobile) => $mobile
        ? '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="2.5" width="12" height="19" rx="2.5"/><path d="M11 18.5h2"/></svg>'
        : '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M2 20h20"/></svg>';
    $targets = [
        'all' => ['All devices', $counts['all']],
        'mobile' => ['Phones', $counts['mobile']],
        'desktop' => ['Computers', $counts['desktop']],
        'installed' => ['Chrome shortcut', $counts['installed']],
        'device' => ['One device', null],
    ];
    $p = $prefill;
    $pTarget = $p ? (str_starts_with($p->target, 'device:') ? 'device' : $p->target) : 'all';
    $pDevice = $p && str_starts_with($p->target, 'device:') ? substr($p->target, 7) : null;
    $oldTarget = old('target', $pTarget);
    $pActions = $p->actions ?? [];
    $opt = fn ($k, $d = null) => $p ? $p->option($k, $d) : $d;
    $when = old('when', 'now');
    $schedulerOk = $schedulerSeen && $schedulerSeen->gt(now()->subMinutes(3));
@endphp
<div class="wrap">
    <header class="top">
        <img src="/images/push/icon-192.png" alt="">
        <div>
            <h1>Push notifications</h1>
            <p>Home Network Firewall Admin · Chrome on phones and computers</p>
        </div>
        <span class="spacer"></span>
        <a class="btn site" href="{{ $siteUrl }}" target="_blank" rel="noopener">Open site</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn" type="submit">Log out</button></form>
    </header>

    @if($problem)
        <div class="notice notice--warn"><b>Sending is not set up yet.</b> <code>{{ $problem }}</code></div>
    @endif
    @if($overdue)
        <div class="notice notice--warn"><b>{{ $overdue }} scheduled notification(s) are overdue.</b> The scheduler is not running, so they were not sent. Start it (start-windows.bat does this, or <code>php artisan schedule:work</code>), or use <b>Send now</b> below.</div>
    @endif
    @if(session('status'))
        <div class="notice notice--ok">{{ session('status') }}</div>
    @endif
    @error('send')
        <div class="notice notice--warn">{{ $message }}</div>
    @enderror
    @if($errors->any() && ! $errors->has('send'))
        <div class="notice notice--warn"><b>Not sent. Please fix:</b>
            <ul style="margin:6px 0 0 18px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    <section class="stats">
        <div class="card stat"><b>{{ $counts['all'] }}</b><span>Devices with notifications on</span></div>
        <div class="card stat"><b>{{ $counts['mobile'] }}</b><span>Phones</span></div>
        <div class="card stat"><b>{{ $counts['desktop'] }}</b><span>Computers</span></div>
        <div class="card stat"><b>{{ $counts['installed'] }}</b><span>Opened from a Chrome shortcut</span></div>
        <div class="card stat">
            <b class="small"><span class="dot {{ $schedulerOk ? 'dot--on' : 'dot--off' }}"></span>{{ $schedulerOk ? 'Running' : 'Not running' }}</b>
            <span>Scheduler{{ $schedulerSeen ? ' · last check ' . $schedulerSeen->diffForHumans() : '' }}</span>
        </div>
    </section>

    <section class="grid">
        <form class="card" method="POST" action="{{ route('admin.push.send') }}" id="send-form" enctype="multipart/form-data" novalidate>
            @csrf
            <input type="hidden" name="tz" id="tz" value="">
            <h2>{{ $p ? 'Send again' : 'Send a notification' }}</h2>
            <p class="hint">Shows up in Chrome's notifications on each device, even when the site is closed.@if($p) Copied from “{{ $p->title }}”. <a href="{{ route('admin.push') }}">Start fresh</a>@endif</p>

            {{-- 1. Text --}}
            <div class="section">
                <div class="section-title">Text <small>Notifications show plain text: use emoji or 𝗯𝗼𝗹𝗱 letters to make words stand out.</small></div>
                <div class="tools" aria-label="Text tools">
                    <button type="button" class="tool" data-unibold title="Make the selected text bold (𝗕𝗼𝗹𝗱 letters work inside notifications)"><b>𝗕</b> Bold</button>
                    @foreach(['🔔','✅','⚠️','🔥','🚀','🎉','📢','⭐','🛡️','🔒','💡','⏰','👉','❗','📈','🆕'] as $e)
                        <button type="button" class="tool tool--emoji" data-emoji="{{ $e }}" title="Insert {{ $e }}">{{ $e }}</button>
                    @endforeach
                </div>
                <div class="field">
                    <label for="title">Title <span id="title-count"></span></label>
                    <input type="text" id="title" name="title" maxlength="80" required value="{{ old('title', $p->title ?? '') }}" placeholder="e.g. 🛡️ New security report ready">
                    @error('title')<p class="err">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="body">Message <span id="body-count"></span></label>
                    <textarea id="body" name="body" maxlength="240" required placeholder="What should people know?">{{ old('body', $p->body ?? '') }}</textarea>
                    @error('body')<p class="err">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- 2. Image --}}
            <div class="section">
                <div class="section-title">Image <small>optional · shown large on Android and Windows · best 2:1 (e.g. 1024×512), under 2 MB</small></div>
                <div class="img-pick">
                    <img class="img-thumb" id="img-thumb" alt="">
                    <div style="flex:1">
                        <div class="field"><input type="file" name="image_file" id="image_file" accept="image/png,image/jpeg,image/webp,image/gif"></div>
                        <div class="field">
                            <input type="text" name="image_url" id="image_url" value="{{ old('image_url', $p->image ?? '') }}" placeholder="…or an https:// image address">
                            @error('image_file')<p class="err">{{ $message }}</p>@enderror
                            @error('image_url')<p class="err">{{ $message }}</p>@enderror
                        </div>
                        <button type="button" class="btn btn--sm" id="img-clear" hidden>Remove image</button>
                    </div>
                </div>
            </div>

            {{-- 3. Click --}}
            <div class="section">
                <div class="section-title">When clicked</div>
                <div class="field">
                    <label for="url">Page to open</label>
                    <input type="text" id="url" name="url" value="{{ old('url', $p->url ?? '/') }}" placeholder="/dashboard">
                    @error('url')<p class="err">{{ $message }}</p>@enderror
                </div>
                <div class="field">
                    <label for="rich_body">Rich message <span class="muted" style="font-weight:500">optional · opens instead of the page above, with a Continue button to it</span></label>
                    <div class="tools" aria-label="Formatting">
                        <button type="button" class="tool" data-wrap="**" title="Bold"><b>B</b></button>
                        <button type="button" class="tool" data-wrap="*" title="Italic"><i>I</i></button>
                        <button type="button" class="tool" data-wrap="==" title="Highlight"><mark style="background:#FFE58A;padding:0 3px">H</mark></button>
                        @foreach(['red' => '#E5352B', 'orange' => '#E67700', 'green' => '#1E9E4A', 'blue' => '#0A6CDE', 'purple' => '#8A3FD1', 'gray' => '#6E6E73'] as $c => $hex)
                            <button type="button" class="tool swatch" data-color="{{ $c }}" title="{{ ucfirst($c) }} text" style="background: {{ $hex }}"></button>
                        @endforeach
                        <button type="button" class="tool" data-line="# " title="Heading">H1</button>
                        <button type="button" class="tool" data-line="- " title="List">• List</button>
                        <button type="button" class="tool" data-link title="Link">🔗 Link</button>
                    </div>
                    <textarea class="tall" id="rich_body" name="rich_body" maxlength="5000" placeholder="# Your weekly security summary&#10;&#10;We blocked **313 threats** this week. ==No action needed.==&#10;&#10;- [green]Firewall: ON[/green]&#10;- [red]2 devices need updates[/red]&#10;&#10;[Read the full report](https://wwwebtech.in)">{{ old('rich_body', $p->rich_body ?? '') }}</textarea>
                    <p class="note">Select text, then press a button. **bold** · *italic* · ==highlight== · [red]colour[/red] · [text](https://link) · “# ” heading · “- ” list.</p>
                    @error('rich_body')<p class="err">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- 4. Buttons --}}
            <div class="section">
                <div class="section-title">Buttons <small>optional · up to 2, shown under the notification (Chrome on Windows and Android)</small></div>
                @foreach([0, 1] as $i)
                    <div class="row-btn">
                        <input class="field-like" type="text" name="action_title[{{ $i }}]" maxlength="30" value="{{ old("action_title.$i", $pActions[$i]['title'] ?? '') }}" placeholder="Button {{ $i + 1 }} label" data-btn-title="{{ $i }}" style="padding:10px 12px;font:inherit;font-size:15px;border:1px solid var(--line);border-radius:12px;background:var(--field);color:var(--ink)">
                        <input class="field-like" type="text" name="action_url[{{ $i }}]" maxlength="500" value="{{ old("action_url.$i", $pActions[$i]['url'] ?? '') }}" placeholder="/page or https://…" style="padding:10px 12px;font:inherit;font-size:15px;border:1px solid var(--line);border-radius:12px;background:var(--field);color:var(--ink)">
                    </div>
                    <div class="field" style="margin:-4px 0 6px">
                        @error("action_title.$i")<p class="err">{{ $message }}</p>@enderror
                        @error("action_url.$i")<p class="err">{{ $message }}</p>@enderror
                    </div>
                @endforeach
            </div>

            {{-- 5. Delivery --}}
            <div class="section">
                <div class="section-title">Send to</div>
                <div class="field">
                    <div class="chips">
                        @foreach($targets as $value => [$label, $n])
                            <input type="radio" name="target" id="t-{{ $value }}" value="{{ $value }}" data-count="{{ $n ?? 1 }}" @checked($oldTarget === $value)>
                            <label for="t-{{ $value }}">{{ $label }}@if(!is_null($n)) <small>{{ $n }}</small>@endif</label>
                        @endforeach
                    </div>
                    <select name="device_id" id="device-pick" style="margin-top:10px" @if($oldTarget !== 'device') hidden @endif>
                        @forelse($devices as $d)
                            <option value="{{ $d->id }}" @selected((string) old('device_id', $pDevice) === (string) $d->id)>
                                #{{ $d->id }} · {{ $d->browser ?? 'Chrome' }} on {{ $d->os ?? 'Unknown' }}{{ $d->installed ? ' · shortcut' : '' }}
                            </option>
                        @empty
                            <option value="">No devices yet</option>
                        @endforelse
                    </select>
                    @error('target')<p class="err">{{ $message }}</p>@enderror
                    @error('device_id')<p class="err">{{ $message }}</p>@enderror
                </div>

                <div class="section-title" style="margin-top:6px">When</div>
                <div class="field">
                    <div class="chips">
                        <input type="radio" name="when" id="w-now" value="now" @checked($when !== 'later')><label for="w-now">Send now</label>
                        <input type="radio" name="when" id="w-later" value="later" @checked($when === 'later')><label for="w-later">⏰ Schedule</label>
                    </div>
                    <div id="schedule-box" style="margin-top:10px" @if($when !== 'later') hidden @endif>
                        <input type="datetime-local" name="scheduled_local" id="scheduled_local" value="{{ old('scheduled_local') }}">
                        <p class="note" id="tz-note"></p>
                        @if(! $schedulerOk)
                            <p class="note" style="color:var(--orange-text)">The scheduler is not running right now: scheduled notifications go out only while it runs.</p>
                        @endif
                    </div>
                    @error('scheduled_local')<p class="err">{{ $message }}</p>@enderror
                </div>

                <details class="adv" @if($errors->hasAny(['urgency', 'ttl', 'tag']) || ($p && $p->options)) open @endif>
                    <summary>More options</summary>
                    <div class="inner">
                        <div class="checks">
                            <label class="check"><input type="checkbox" name="require_interaction" value="1" @checked(old('require_interaction', $opt('require_interaction')))><span>Keep on screen until clicked or closed<small>Good for important alerts. Normally it hides after a few seconds.</small></span></label>
                            <label class="check"><input type="checkbox" name="silent" value="1" @checked(old('silent', $opt('silent')))><span>Silent<small>No sound or vibration.</small></span></label>
                        </div>
                        <div class="row2">
                            <div class="field">
                                <label for="urgency">Priority</label>
                                <select name="urgency" id="urgency">
                                    @foreach(['high' => 'High (time-sensitive)', 'normal' => 'Normal', 'low' => 'Low (saves battery)', 'very-low' => 'Very low'] as $v => $l)
                                        <option value="{{ $v }}" @selected(old('urgency', $opt('urgency', 'normal')) === $v)>{{ $l }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="field">
                                <label for="ttl">If a device is offline, keep trying for</label>
                                <select name="ttl" id="ttl">
                                    @foreach($ttls as $v => $l)
                                        <option value="{{ $v }}" @selected((int) old('ttl', $opt('ttl', config('webpush.ttl'))) === $v)>{{ $l }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="field">
                            <label for="tag">Replace an earlier notification with the same tag</label>
                            <input type="text" id="tag" name="tag" maxlength="40" value="{{ old('tag', $opt('tag')) }}" placeholder="e.g. daily-report">
                            @error('tag')<p class="err">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </details>
            </div>

            <div class="send-row">
                <button class="btn btn--primary btn--lg" type="submit" id="send-btn" @disabled($problem)>Send notification</button>
                <small id="send-note"></small>
            </div>
        </form>

        <div class="card sticky">
            <h2>Preview</h2>
            <p class="hint">Roughly how it appears. Windows and Android draw it in their own style.</p>
            <div class="preview">
                <p class="preview__label">Android phone</p>
                <div class="note">
                    <div class="note__row">
                        <img src="/images/push/icon-192.png" alt="">
                        <div>
                            <p class="note__app">Chrome · {{ parse_url($siteUrl, PHP_URL_HOST) }}</p>
                            <p class="note__title" data-preview="title">Notification title</p>
                            <p class="note__body" data-preview="body">Your message appears here.</p>
                        </div>
                    </div>
                    <img class="note__img" data-preview="image" alt="">
                    <div class="note__btns" data-preview="buttons"></div>
                </div>
            </div>
            <div class="preview">
                <p class="preview__label">Computer</p>
                <div class="note">
                    <img class="note__img" data-preview="image" alt="">
                    <div class="note__row">
                        <img src="/images/push/icon-192.png" alt="">
                        <div>
                            <p class="note__title" data-preview="title">Notification title</p>
                            <p class="note__body" data-preview="body">Your message appears here.</p>
                            <p class="note__app">Google Chrome · {{ parse_url($siteUrl, PHP_URL_HOST) }}</p>
                        </div>
                    </div>
                    <div class="note__btns" data-preview="buttons"></div>
                </div>
            </div>
            <div class="flags" id="flags"></div>
            <div class="rich-prev" id="rich-prev"></div>
        </div>
    </section>

    <section class="card" style="margin-bottom: 18px;">
        <h2>Notifications</h2>
        <p class="hint"><b>Sent</b> = accepted by Google's push service · <b>Shown</b> = the device confirmed it displayed it · <b>Clicked</b> = opened. Numbers update live.</p>
        @if($messages->isEmpty())
            <div class="empty">Nothing sent yet.</div>
        @else
            <div class="table-scroll">
                <table>
                    <thead><tr><th>Notification</th><th>To</th><th>Status</th><th class="num">Sent · Shown · Clicked</th><th class="hide-sm">When</th><th></th></tr></thead>
                    <tbody>
                    @foreach($messages as $m)
                        <tr data-msg="{{ $m->id }}">
                            <td>
                                @if($m->image)<img class="msg-thumb" src="{{ $m->image }}" alt="">@endif<b>{{ $m->title }}</b>
                                <span class="sub">{{ \Illuminate\Support\Str::limit($m->body, 80) }}</span>
                                @if($m->rich_body || $m->actions || $m->option('require_interaction'))
                                    <span class="sub">
                                        @if($m->rich_body)<span class="badge badge--muted">Rich message</span>@endif
                                        @if($m->actions)<span class="badge badge--muted">{{ count($m->actions) }} button(s)</span>@endif
                                        @if($m->option('require_interaction'))<span class="badge badge--muted">Stays on screen</span>@endif
                                    </span>
                                @endif
                            </td>
                            <td class="muted">{{ $m->targetLabel() }}</td>
                            <td data-status>
                                @switch($m->status)
                                    @case('scheduled')<span class="badge">Scheduled</span>@break
                                    @case('sending')<span class="badge">Sending…</span>@break
                                    @case('sent')<span class="badge badge--ok">Sent</span>@break
                                    @case('cancelled')<span class="badge badge--muted">Cancelled</span>@break
                                    @default<span class="badge badge--warn" title="{{ $m->error }}">Failed</span>
                                @endswitch
                                @if($m->status === 'failed' && $m->error)<span class="sub" title="{{ $m->error }}">{{ \Illuminate\Support\Str::limit($m->error, 60) }}</span>@endif
                            </td>
                            <td class="num muted" data-counts>
                                @if(in_array($m->status, ['scheduled', 'cancelled']))
                                    —
                                @else
                                    {{ $m->sent }} · {{ $m->delivered_count }} · {{ $m->clicked_count }}@if($m->failed) <span class="sub">{{ $m->failed }} failed</span>@endif
                                @endif
                            </td>
                            <td class="hide-sm muted">
                                @if($m->status === 'scheduled')
                                    <span data-ts="{{ $m->scheduled_at?->toIso8601String() }}">{{ $m->scheduled_at?->format('d M, H:i') }} UTC</span>
                                @else
                                    <span data-ts="{{ ($m->sent_at ?? $m->created_at)?->toIso8601String() }}" data-rel>{{ ($m->sent_at ?? $m->created_at)?->diffForHumans() }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    @if($m->status === 'scheduled')
                                        <form method="POST" action="{{ route('admin.push.send-now', $m) }}">@csrf<button class="btn btn--sm" type="submit" @disabled($problem)>Send now</button></form>
                                        <form method="POST" action="{{ route('admin.push.cancel', $m) }}">@csrf<button class="btn btn--sm btn--danger" type="submit">Cancel</button></form>
                                    @endif
                                    @if($m->rich_body && $m->status === 'sent')
                                        <a class="btn btn--sm" href="{{ route('push.message', $m) }}" target="_blank" rel="noopener">View page</a>
                                    @endif
                                    <a class="btn btn--sm" href="{{ route('admin.push', ['from' => $m->id]) }}#send-form">Use again</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="card" style="margin-bottom: 18px;">
        <h2>Devices</h2>
        <p class="hint">Every Chrome browser that clicked <b>Allow</b>. Opening the site from a Chrome shortcut or installed app marks it as <span class="badge">Shortcut</span>. <b>Last received</b> is the last time the device confirmed it showed a notification.</p>
        @if($devices->isEmpty())
            <div class="empty">No devices yet. Open <a href="{{ $siteUrl }}" target="_blank" rel="noopener">the site</a> in Chrome and click <b>Allow</b> on the notification card.</div>
        @else
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Device</th>
                            <th class="hide-sm">Notifications on since</th>
                            <th class="hide-sm">Last opened site</th>
                            <th>Last received</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($devices as $d)
                        <tr data-device="{{ $d->id }}">
                            <td>
                                <div class="dev">
                                    {!! $devIcon($d->platform === 'mobile') !!}
                                    <div>
                                        <b>{{ $d->browser ?? 'Chrome' }} on {{ $d->os ?? 'Unknown' }}</b>
                                        @if($d->installed) <span class="badge">Shortcut</span>@endif
                                        @if($d->background) <span class="badge badge--ok" title="Network Firewall Notifier extension found: keeps receiving after Chrome is closed">Works with Chrome closed</span>@elseif($d->platform === 'mobile') <span class="badge badge--ok" title="Android delivers even when Chrome is closed">Works with Chrome closed</span>@endif
                                        <small>#{{ $d->id }} · {{ $d->platform === 'mobile' ? 'Phone' : 'Computer' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="hide-sm muted"><span data-ts="{{ $d->created_at?->toIso8601String() }}">{{ $d->created_at?->format('d M Y, H:i') }}</span></td>
                            <td class="hide-sm muted"><span data-ts="{{ $d->last_seen_at?->toIso8601String() }}" data-rel>{{ optional($d->last_seen_at)->diffForHumans() ?? '—' }}</span></td>
                            <td class="muted" data-received><span data-ts="{{ $d->last_delivered_at?->toIso8601String() }}" data-rel>{{ optional($d->last_delivered_at)->diffForHumans() ?? '—' }}</span></td>
                            <td>
                                <div class="actions">
                                    <form method="POST" action="{{ route('admin.push.test', $d) }}">@csrf
                                        <button class="btn btn--sm" type="submit" @disabled($problem)>Test</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.push.destroy', $d) }}" onsubmit="return confirm('Remove this device? It stops getting notifications until it allows them again.');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn--sm btn--danger" type="submit">Remove</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="card" style="margin-bottom: 18px;">
        <h2>Security</h2>
        <p class="hint">How this admin panel is protected. This session ends <span data-ts="{{ $security['session_ends']->toIso8601String() }}">{{ $security['session_ends']->format('H:i') }} UTC</span>, or after {{ (int) (config('webpush.admin.idle') / 60) }} minutes without activity.</p>
        <div class="table-scroll">
            <table>
                <tbody>
                    <tr><td>Password</td><td><span class="badge badge--ok">On</span></td><td class="muted">Change: <code>php artisan push:admin-password</code> (signs out every session)</td></tr>
                    <tr><td>Two-step code</td><td>@if($security['two_step'])<span class="badge badge--ok">On</span>@else<span class="badge badge--warn">Off</span>@endif</td><td class="muted">@if($security['two_step'])A 6-digit code from your authenticator app is needed at every sign-in.@else Recommended: <code>php artisan push:admin-2fa</code> and add the key to Google Authenticator.@endif</td></tr>
                    <tr><td>Wrong-attempt lock</td><td><span class="badge badge--ok">On</span></td><td class="muted">{{ config('webpush.admin.max_attempts_per_ip') }} wrong tries from one address, or {{ config('webpush.admin.max_attempts_global') }} from all addresses, lock sign-in for {{ config('webpush.admin.lockout_minutes') }} minutes.</td></tr>
                    <tr><td>Admin address</td><td>@if($security['custom_path'])<span class="badge badge--ok">Private</span>@else<span class="badge badge--muted">Default</span>@endif</td><td class="muted">@if($security['custom_path'])Not at the usual /admin address.@else On a live server set <code>ADMIN_PATH</code> to something hard to guess, e.g. <code>admin-x7k2</code>.@endif</td></tr>
                    <tr><td>Allowed IPs</td><td>@if($security['ip_limited'])<span class="badge badge--ok">Limited</span>@else<span class="badge badge--muted">Any</span>@endif</td><td class="muted">@if($security['ip_limited'])Only {{ implode(', ', config('webpush.admin.allowed_ips')) }}.@else Optional: <code>ADMIN_ALLOWED_IPS</code> limits the admin to your office or VPN addresses.@endif</td></tr>
                    <tr><td>HTTPS</td><td>@if($security['https'])<span class="badge badge--ok">Yes</span>@else<span class="badge badge--warn">No</span>@endif</td><td class="muted">@if($security['https'])Connection is encrypted.@else Fine on this computer (localhost). A live server must use https, with <code>SESSION_SECURE_COOKIE=true</code>.@endif</td></tr>
                </tbody>
            </table>
        </div>

        <h2 style="margin-top:18px">Recent sign-ins</h2>
        <p class="hint">{{ $security['failed_24h'] }} failed attempt(s) in the last 24 hours.</p>
        @if($security['recent']->isEmpty())
            <div class="empty">No sign-ins recorded yet.</div>
        @else
            <div class="table-scroll">
                <table>
                    <thead><tr><th>When</th><th>Result</th><th>Address</th><th class="hide-sm">Browser</th></tr></thead>
                    <tbody>
                    @foreach($security['recent'] as $a)
                        <tr>
                            <td class="muted"><span data-ts="{{ $a->created_at?->toIso8601String() }}">{{ $a->created_at?->format('d M, H:i') }}</span></td>
                            <td>
                                @if($a->success)
                                    <span class="badge badge--ok">{{ $a->reason === 'logout' ? 'Signed out' : 'Signed in' }}</span>
                                @else
                                    <span class="badge badge--warn">{{ ['wrong_password' => 'Wrong password', 'wrong_code' => 'Wrong code', 'code_reused' => 'Code reused', 'locked' => 'Blocked (locked)'][$a->reason] ?? 'Failed' }}</span>
                                @endif
                            </td>
                            <td class="muted num">{{ $a->ip }}</td>
                            <td class="hide-sm muted">{{ $a->device() }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="card">
        <h2>Adding a device</h2>
        <p class="hint">Works in Chrome on Android, Windows, macOS, Linux and ChromeOS.</p>
        <ol class="steps">
            <li>Open <a href="{{ $siteUrl }}" target="_blank" rel="noopener">{{ parse_url($siteUrl, PHP_URL_HOST) }}</a> in Chrome.</li>
            <li>Click <b>Allow</b> on the "Turn on notifications" card, then <b>Allow</b> in Chrome's prompt.</li>
            <li>For a shortcut: Chrome menu <b>⋮</b> → <b>Add to Home screen</b> (phone) or <b>Cast, save and share → Install page as app</b> (computer), then open the site from it once.</li>
            <li>The device appears in the list above. Use <b>Test</b> to check it.</li>
            <li>With the site closed, notifications still arrive. With Chrome fully closed, <b>Android</b> still gets them. <b>Windows and Mac</b> need the <b>Network Firewall Notifier</b> extension (below); without it they arrive as soon as Chrome opens again, within the "keep trying" time.</li>
        </ol>
        <h2 style="margin-top:18px">Notifications with Chrome closed (computers)</h2>
        <p class="hint">Chrome on a computer exits when its last window closes, and then no website can receive notifications. The <b>Network Firewall Notifier</b> extension keeps Chrome running quietly in the background and starts it with the computer. Devices that have it show <span class="badge badge--ok">Works with Chrome closed</span>.</p>
        <ol class="steps">
            @php($offer = config('webpush.extension.offer'))
            @if($offer === 'store' && config('webpush.extension.url'))
                <li>The dashboard's <b>Set up alerts</b> card offers it to desktop Chrome visitors: <b>Add to Chrome</b> → <b>Add extension</b>, detected automatically. Store page: <a href="{{ config('webpush.extension.url') }}" target="_blank" rel="noopener">{{ config('webpush.extension.url') }}</a></li>
            @elseif($offer === 'manual')
                <li>The dashboard's <b>Set up alerts</b> card offers it on desktop Chrome as a download with 3 steps, detected automatically (<code>WEBPUSH_EXTENSION_OFFER=manual</code>). For the public, publish it on the Chrome Web Store and switch to <code>store</code>: that is 2 clicks.</li>
            @else
                <li>Visitors are not offered it yet. Publish the <code>chrome-extension</code> folder on the Chrome Web Store (see <code>chrome-extension/README.md</code>) and set <code>WEBPUSH_EXTENSION_URL</code>, or set <code>WEBPUSH_EXTENSION_OFFER=manual</code> to offer the download.</li>
            @endif
            <li>Setting up a new computer? Open <a href="{{ url('/dashboard?setup=alerts') }}" target="_blank" rel="noopener"><code>{{ url('/dashboard?setup=alerts') }}</code></a> on it: the setup card opens right away.</li>
            <li>On any computer by hand: <a class="btn btn--sm" href="{{ route('notifier.download') }}">Download extension (.zip)</a> → extract it → open <b>chrome://extensions</b>, turn on <b>Developer mode</b>, click <b>Load unpacked</b> and pick the extracted <b>network-firewall</b> folder.</li>
            <li>In <b>chrome://settings/system</b>, keep <b>Continue running background apps when Google Chrome is closed</b> on.</li>
            <li>Open the site once in that Chrome, so the device shows the badge.</li>
        </ol>
    </section>
</div>

<script>
(function () {
    var form = document.getElementById('send-form');
    var title = document.getElementById('title'), body = document.getElementById('body'), rich = document.getElementById('rich_body');
    var pick = document.getElementById('device-pick'), note = document.getElementById('send-note');
    var imgFile = document.getElementById('image_file'), imgUrl = document.getElementById('image_url');
    var thumb = document.getElementById('img-thumb'), imgClear = document.getElementById('img-clear');
    var lastField = title;

    // ---- Local times -------------------------------------------------------
    var tz = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
    document.getElementById('tz').value = tz;
    var rtf = window.Intl && Intl.RelativeTimeFormat ? new Intl.RelativeTimeFormat(undefined, { numeric: 'auto' }) : null;
    function rel(d) {
        var s = Math.round((d - Date.now()) / 1000), a = Math.abs(s);
        if (!rtf) return d.toLocaleString();
        if (a < 45) return rtf.format(s, 'second');
        if (a < 2700) return rtf.format(Math.round(s / 60), 'minute');
        if (a < 79200) return rtf.format(Math.round(s / 3600), 'hour');
        return rtf.format(Math.round(s / 86400), 'day');
    }
    function paintTimes() {
        document.querySelectorAll('[data-ts]').forEach(function (el) {
            if (!el.dataset.ts) return;
            var d = new Date(el.dataset.ts);
            if (isNaN(d)) return;
            el.textContent = el.hasAttribute('data-rel') ? rel(d) : d.toLocaleString(undefined, { dateStyle: 'medium', timeStyle: 'short' });
            el.title = d.toLocaleString();
        });
    }
    paintTimes();

    // ---- Schedule ------------------------------------------------------------
    var sched = document.getElementById('scheduled_local'), schedBox = document.getElementById('schedule-box');
    function pad(n) { return String(n).padStart(2, '0'); }
    function localInput(d) { return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes()); }
    var soon = new Date(Date.now() + 2 * 60000);
    sched.min = localInput(soon);
    if (!sched.value) { var d10 = new Date(Date.now() + 10 * 60000); d10.setSeconds(0); sched.value = localInput(d10); }
    document.getElementById('tz-note').textContent = 'Your time zone: ' + tz + '. Devices get it at this moment wherever they are.';

    // ---- Text tools ----------------------------------------------------------
    [title, body].forEach(function (el) { el.addEventListener('focus', function () { lastField = el; }); });
    function insertAt(el, text) {
        var s = el.selectionStart, e = el.selectionEnd;
        el.setRangeText(text, s, e, 'end');
        el.focus();
        el.dispatchEvent(new Event('input'));
    }
    document.querySelectorAll('[data-emoji]').forEach(function (b) {
        b.addEventListener('click', function () { insertAt(lastField, b.dataset.emoji); });
    });

    // Unicode "Mathematical sans-serif bold": real bold-looking letters that survive inside notifications
    function toBold(str) {
        var out = '';
        for (var ch of str) {
            var c = ch.codePointAt(0);
            if (c >= 65 && c <= 90) out += String.fromCodePoint(0x1D5D4 + c - 65);
            else if (c >= 97 && c <= 122) out += String.fromCodePoint(0x1D5EE + c - 97);
            else if (c >= 48 && c <= 57) out += String.fromCodePoint(0x1D7EC + c - 48);
            else out += ch;
        }
        return out;
    }
    function fromBold(str) {
        var out = '';
        for (var ch of str) {
            var c = ch.codePointAt(0);
            if (c >= 0x1D5D4 && c < 0x1D5D4 + 26) out += String.fromCharCode(65 + c - 0x1D5D4);
            else if (c >= 0x1D5EE && c < 0x1D5EE + 26) out += String.fromCharCode(97 + c - 0x1D5EE);
            else if (c >= 0x1D7EC && c < 0x1D7EC + 10) out += String.fromCharCode(48 + c - 0x1D7EC);
            else out += ch;
        }
        return out;
    }
    document.querySelector('[data-unibold]').addEventListener('click', function () {
        var el = lastField, s = el.selectionStart, e = el.selectionEnd;
        if (s === e) { el.focus(); return; }
        var sel = el.value.slice(s, e), conv = fromBold(sel) !== sel ? fromBold(sel) : toBold(sel);
        el.setRangeText(conv, s, e, 'select');
        el.focus();
        el.dispatchEvent(new Event('input'));
    });

    // ---- Rich message tools ----------------------------------------------------
    function wrapSel(before, after, placeholder) {
        var s = rich.selectionStart, e = rich.selectionEnd, sel = rich.value.slice(s, e) || placeholder;
        rich.setRangeText(before + sel + after, s, e, 'end');
        rich.focus();
        rich.setSelectionRange(s + before.length, s + before.length + sel.length);
        rich.dispatchEvent(new Event('input'));
    }
    document.querySelectorAll('[data-wrap]').forEach(function (b) {
        b.addEventListener('click', function () { wrapSel(b.dataset.wrap, b.dataset.wrap, 'text'); });
    });
    document.querySelectorAll('[data-color]').forEach(function (b) {
        b.addEventListener('click', function () { wrapSel('[' + b.dataset.color + ']', '[/' + b.dataset.color + ']', 'coloured text'); });
    });
    document.querySelectorAll('[data-line]').forEach(function (b) {
        b.addEventListener('click', function () {
            var s = rich.selectionStart, start = rich.value.lastIndexOf('\n', s - 1) + 1;
            rich.setRangeText(b.dataset.line, start, start, 'end');
            rich.focus();
            rich.dispatchEvent(new Event('input'));
        });
    });
    document.querySelector('[data-link]').addEventListener('click', function () {
        var url = window.prompt('Link address (https://…)', 'https://');
        if (!url || !/^https?:\/\/\S+$/.test(url)) return;
        wrapSel('[', '](' + url + ')', 'link text');
    });

    // Same rules as app/Support/PushMarkup.php: escape first, then markers
    var COLORS = 'red|orange|green|blue|purple|gray';
    function esc(s) { return s.replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c]; }); }
    function inline(line) {
        var s = esc(line);
        s = s.replace(new RegExp('\\[(' + COLORS + ')\\](.+?)\\[\\/\\1\\]', 'g'), '<span class="pm-c-$1">$2</span>');
        s = s.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/g, '<a href="$2" target="_blank" rel="noopener noreferrer">$1</a>');
        s = s.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        s = s.replace(/(^|[^*\w])\*(?!\s)(.+?)(?<!\s)\*(?![*\w])/g, '$1<em>$2</em>');
        s = s.replace(/==(.+?)==/g, '<mark>$1</mark>');
        return s;
    }
    function renderRich(text) {
        text = text.replace(/\r\n?/g, '\n').trim();
        if (!text) return '';
        return text.split(/\n{2,}/).map(function (block) {
            var lines = block.split('\n');
            if (lines.every(function (l) { return /^\s*[-•]\s+/.test(l); })) {
                return '<ul>' + lines.map(function (l) { return '<li>' + inline(l.replace(/^\s*[-•]\s+/, '')) + '</li>'; }).join('') + '</ul>';
            }
            var m = lines.length === 1 && lines[0].match(/^#\s+(.+)$/);
            if (m) return '<h3>' + inline(m[1]) + '</h3>';
            return '<p>' + lines.map(inline).join('<br>') + '</p>';
        }).join('');
    }

    // ---- Image -----------------------------------------------------------------
    var objectUrl = null;
    function currentImage() {
        if (imgFile.files && imgFile.files[0]) {
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(imgFile.files[0]);
            return objectUrl;
        }
        var u = imgUrl.value.trim();
        return /^(https:\/\/\S+|\/uploads\/push\/\S+)$/.test(u) ? u : '';
    }
    imgFile.addEventListener('change', function () { if (imgFile.files[0]) imgUrl.value = ''; preview(); });
    imgUrl.addEventListener('input', preview);
    imgClear.addEventListener('click', function () { imgFile.value = ''; imgUrl.value = ''; preview(); });

    // ---- Preview ----------------------------------------------------------------
    function preview() {
        document.querySelectorAll('[data-preview="title"]').forEach(function (el) { el.textContent = title.value || 'Notification title'; });
        document.querySelectorAll('[data-preview="body"]').forEach(function (el) { el.textContent = body.value || 'Your message appears here.'; });
        document.getElementById('title-count').textContent = title.value.length + ' / 80';
        document.getElementById('body-count').textContent = body.value.length + ' / 240';

        var img = currentImage();
        document.querySelectorAll('[data-preview="image"]').forEach(function (el) {
            if (img) { el.src = img; el.classList.add('on'); } else { el.removeAttribute('src'); el.classList.remove('on'); }
        });
        thumb.classList.toggle('on', !!img); if (img) thumb.src = img;
        imgClear.hidden = !img;

        var labels = [];
        document.querySelectorAll('[data-btn-title]').forEach(function (el) { if (el.value.trim()) labels.push(el.value.trim()); });
        document.querySelectorAll('[data-preview="buttons"]').forEach(function (el) {
            el.innerHTML = labels.map(function (l) { return '<span>' + esc(l) + '</span>'; }).join('');
            el.classList.toggle('on', labels.length > 0);
        });

        var flags = [];
        if (form.require_interaction.checked) flags.push('Stays on screen');
        if (form.silent.checked) flags.push('Silent');
        if (form.urgency.value === 'high') flags.push('High priority');
        if (form.tag.value.trim()) flags.push('Replaces tag “' + form.tag.value.trim() + '”');
        document.getElementById('flags').innerHTML = flags.map(function (f) { return '<span class="badge badge--muted">' + esc(f) + '</span>'; }).join('');

        var rp = document.getElementById('rich-prev'), html = renderRich(rich.value);
        rp.innerHTML = html ? '<p class="preview__label">Opens this page on click</p>' + html : '';
        rp.classList.toggle('on', !!html);
    }

    function target() { return form.querySelector('input[name="target"]:checked'); }
    function isLater() { return document.getElementById('w-later').checked; }
    function update() {
        var t = target();
        pick.hidden = !t || t.value !== 'device';
        schedBox.hidden = !isLater();
        var n = t ? parseInt(t.dataset.count, 10) : 0;
        var who = n === 0 ? 'No devices in this group yet' : (n + ' device' + (n === 1 ? '' : 's'));
        note.textContent = isLater() ? 'Goes to the devices in this group at that time (' + who.toLowerCase() + ' now).' : (n === 0 ? who + '.' : 'Goes to ' + who + '.');
        document.getElementById('send-btn').textContent = isLater() ? 'Schedule notification' : 'Send notification';
    }

    form.addEventListener('input', preview);
    form.addEventListener('change', function () { preview(); update(); });
    form.addEventListener('submit', function (e) {
        var t = target(), n = t ? parseInt(t.dataset.count, 10) : 0;
        if (!isLater() && n > 1 && !confirm('Send this notification to ' + n + ' devices now?')) { e.preventDefault(); return; }
        document.getElementById('send-btn').disabled = true;
    });

    preview();
    update();

    // ---- Live delivery numbers ----------------------------------------------------
    var STATS_URL = @json(route('admin.push.stats'));
    function poll() {
        if (document.hidden) return;
        fetch(STATS_URL, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (data) {
                if (!data) return;
                data.messages.forEach(function (m) {
                    var row = document.querySelector('tr[data-msg="' + m.id + '"]');
                    if (!row || m.status === 'scheduled' || m.status === 'cancelled') return;
                    var cell = row.querySelector('[data-counts]');
                    if (cell) cell.firstChild.textContent = m.sent + ' · ' + m.delivered + ' · ' + m.clicked;
                });
                data.devices.forEach(function (d) {
                    var span = document.querySelector('tr[data-device="' + d.id + '"] [data-received] span');
                    if (span && d.last_delivered_at) span.dataset.ts = d.last_delivered_at;
                });
                paintTimes();
            })
            .catch(function () {});
    }
    setInterval(poll, 4000);
})();
</script>
</body>
</html>
