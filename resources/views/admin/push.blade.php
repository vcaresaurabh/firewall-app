<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>Push notifications · Wwwebtech Admin</title>
    <link rel="icon" type="image/png" sizes="192x192" href="/images/push/icon-192.png">
    @include('partials.live-head')
    @vite(['resources/css/live-standalone.css'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { min-height: 100%; font-family: var(--font-ui); color: var(--ink); }
        body { background: var(--page-bg), var(--bg-end); background-repeat: no-repeat; background-attachment: fixed; }
        .wrap { max-width: 1120px; margin: 0 auto; padding: 28px 20px 60px; }
        a { color: var(--accent-text); text-decoration: none; }

        .top { display: flex; align-items: center; gap: 14px; margin-bottom: 26px; }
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
        .btn--sm { height: 32px; padding: 0 11px; font-size: 13px; border-radius: 9px; }
        .btn--danger { color: var(--red-text, #D70015); }

        .card {
            background: var(--card-surface); border: 1px solid var(--card-border); border-radius: 20px;
            box-shadow: var(--card-shadow), 0 18px 50px rgba(0, 30, 90, 0.06); padding: 22px;
        }
        .card h2 { font-size: 17px; font-weight: 700; margin-bottom: 4px; }
        .card .hint { font-size: 13px; color: var(--ink2); margin-bottom: 16px; }

        .notice { border-radius: 14px; padding: 12px 16px; font-size: 14px; margin-bottom: 18px; }
        .notice--ok { background: rgb(var(--green-rgb) / 0.12); color: var(--green-text); }
        .notice--warn { background: rgb(var(--orange-rgb) / 0.14); color: var(--orange-text); }
        .notice code { font-family: ui-monospace, Menlo, monospace; font-size: 13px; }

        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 18px; }
        .stat { padding: 16px 18px; }
        .stat b { display: block; font-size: 28px; font-weight: 750; letter-spacing: -0.02em; }
        .stat span { font-size: 13px; color: var(--ink2); }

        .grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 18px; margin-bottom: 18px; }

        .field { margin-bottom: 14px; }
        .field label { display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; color: var(--ink2); margin-bottom: 6px; }
        .field input, .field textarea, .field select {
            width: 100%; padding: 11px 13px; font: inherit; font-size: 15px; color: var(--ink);
            background: var(--field); border: 1px solid var(--line); border-radius: 12px; outline: none;
        }
        .field textarea { min-height: 92px; resize: vertical; }
        .field input:focus, .field textarea:focus, .field select:focus { border-color: var(--accent); box-shadow: 0 0 0 4px rgb(var(--accent-rgb) / 0.16); }
        .field .err { font-size: 12px; color: var(--red-text, #D70015); margin-top: 5px; }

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
        #device-pick { margin-top: 10px; }

        .send-row { display: flex; align-items: center; gap: 12px; margin-top: 6px; }
        .send-row small { color: var(--ink2); font-size: 13px; }

        /* Notification preview */
        .preview { border-radius: 16px; padding: 14px; background: var(--inset); box-shadow: var(--inset-shadow); }
        .preview + .preview { margin-top: 12px; }
        .preview__label { font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: var(--ink3-text); margin-bottom: 8px; }
        .note { display: grid; grid-template-columns: 40px 1fr; gap: 12px; background: var(--card-solid); border-radius: 14px; padding: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.08); }
        .note img { width: 40px; height: 40px; border-radius: 10px; }
        .note__app { font-size: 11px; color: var(--ink2); }
        .note__title { font-size: 14px; font-weight: 650; margin-top: 1px; word-break: break-word; }
        .note__body { font-size: 13px; color: var(--ink2); margin-top: 2px; word-break: break-word; }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; font-size: 12px; font-weight: 600; color: var(--ink2); padding: 0 10px 10px; border-bottom: 1px solid var(--line); }
        td { padding: 12px 10px; border-bottom: 1px solid var(--line); vertical-align: middle; }
        tr:last-child td { border-bottom: 0; }
        .dev { display: flex; align-items: center; gap: 10px; }
        .dev svg { flex: none; color: var(--accent-text); }
        .dev b { font-weight: 600; }
        .dev small { display: block; color: var(--ink2); font-size: 12px; }
        .badge { display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 999px; background: rgb(var(--accent-rgb) / 0.12); color: var(--accent-text); }
        .muted { color: var(--ink2); }
        .actions { display: flex; gap: 6px; justify-content: flex-end; }
        .actions form { display: inline; }
        .table-scroll { overflow-x: auto; }
        .empty { padding: 26px 10px; text-align: center; color: var(--ink2); font-size: 14px; }
        .steps { font-size: 14px; color: var(--ink2); padding-left: 18px; line-height: 1.6; }
        .steps b { color: var(--ink); }

        @media (max-width: 900px) {
            .grid { grid-template-columns: 1fr; }
            .stats { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 560px) {
            .top h1 { font-size: 20px; }
            .top .site { display: none; }
            th.hide-sm, td.hide-sm { display: none; }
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
    $oldTarget = old('target', 'all');
@endphp
<div class="wrap">
    <header class="top">
        <img src="/images/push/icon-192.png" alt="">
        <div>
            <h1>Push notifications</h1>
            <p>Wwwebtech Admin · Chrome on phones and computers</p>
        </div>
        <span class="spacer"></span>
        <a class="btn site" href="{{ $siteUrl }}" target="_blank" rel="noopener">Open site</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn" type="submit">Log out</button></form>
    </header>

    @if($problem)
        <div class="notice notice--warn"><b>Sending is not set up yet.</b> <code>{{ $problem }}</code></div>
    @endif
    @if(session('status'))
        <div class="notice notice--ok">{{ session('status') }}</div>
    @endif
    @error('send')
        <div class="notice notice--warn">{{ $message }}</div>
    @enderror

    <section class="stats">
        <div class="card stat"><b>{{ $counts['all'] }}</b><span>Devices with notifications on</span></div>
        <div class="card stat"><b>{{ $counts['mobile'] }}</b><span>Phones</span></div>
        <div class="card stat"><b>{{ $counts['desktop'] }}</b><span>Computers</span></div>
        <div class="card stat"><b>{{ $counts['installed'] }}</b><span>Opened from a Chrome shortcut</span></div>
    </section>

    <section class="grid">
        <form class="card" method="POST" action="{{ route('admin.push.send') }}" id="send-form">
            @csrf
            <h2>Send a notification</h2>
            <p class="hint">Shows up in Chrome's notifications on each device, even when the site is closed.</p>

            <div class="field">
                <label for="title">Title <span id="title-count"></span></label>
                <input id="title" name="title" maxlength="80" required value="{{ old('title') }}" placeholder="e.g. New feature on your dashboard">
                @error('title')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="body">Message <span id="body-count"></span></label>
                <textarea id="body" name="body" maxlength="240" required placeholder="What should people know?">{{ old('body') }}</textarea>
                @error('body')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="url">Page to open on click</label>
                <input id="url" name="url" value="{{ old('url', '/') }}" placeholder="/dashboard">
                @error('url')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label>Send to</label>
                <div class="chips">
                    @foreach($targets as $value => [$label, $n])
                        <input type="radio" name="target" id="t-{{ $value }}" value="{{ $value }}" data-count="{{ $n ?? 1 }}" @checked($oldTarget === $value)>
                        <label for="t-{{ $value }}">{{ $label }}@if(!is_null($n)) <small>{{ $n }}</small>@endif</label>
                    @endforeach
                </div>
                <select name="device_id" id="device-pick" @if($oldTarget !== 'device') hidden @endif>
                    @forelse($devices as $d)
                        <option value="{{ $d->id }}" @selected((string) old('device_id') === (string) $d->id)>
                            #{{ $d->id }} · {{ $d->browser ?? 'Chrome' }} on {{ $d->os ?? 'Unknown' }}{{ $d->installed ? ' · shortcut' : '' }} · seen {{ optional($d->last_seen_at)->diffForHumans() ?? 'never' }}
                        </option>
                    @empty
                        <option value="">No devices yet</option>
                    @endforelse
                </select>
                @error('target')<p class="err">{{ $message }}</p>@enderror
                @error('device_id')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="tag">Replace earlier notification with the same tag (optional)</label>
                <input id="tag" name="tag" maxlength="40" value="{{ old('tag') }}" placeholder="e.g. maintenance">
                @error('tag')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="send-row">
                <button class="btn btn--primary" type="submit" id="send-btn" @disabled($problem)>Send notification</button>
                <small id="send-note"></small>
            </div>
        </form>

        <div class="card">
            <h2>Preview</h2>
            <p class="hint">Roughly how it appears. Each system draws it in its own style.</p>
            <div class="preview">
                <p class="preview__label">Android phone</p>
                <div class="note">
                    <img src="/images/push/icon-192.png" alt="">
                    <div>
                        <p class="note__app">Chrome · {{ parse_url($siteUrl, PHP_URL_HOST) }}</p>
                        <p class="note__title" data-preview="title">Notification title</p>
                        <p class="note__body" data-preview="body">Your message appears here.</p>
                    </div>
                </div>
            </div>
            <div class="preview">
                <p class="preview__label">Computer</p>
                <div class="note">
                    <img src="/images/push/icon-192.png" alt="">
                    <div>
                        <p class="note__title" data-preview="title">Notification title</p>
                        <p class="note__body" data-preview="body">Your message appears here.</p>
                        <p class="note__app">Google Chrome · {{ parse_url($siteUrl, PHP_URL_HOST) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="card" style="margin-bottom: 18px;">
        <h2>Devices</h2>
        <p class="hint">Every Chrome browser that clicked <b>Allow</b>. Opening the site from a Chrome shortcut or installed app marks it as <span class="badge">Shortcut</span>.</p>
        @if($devices->isEmpty())
            <div class="empty">No devices yet. Open <a href="{{ $siteUrl }}" target="_blank" rel="noopener">the site</a> in Chrome and click <b>Allow</b> on the notification card.</div>
        @else
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>Device</th>
                            <th class="hide-sm">Notifications on since</th>
                            <th class="hide-sm">Last opened</th>
                            <th class="hide-sm">Last notified</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($devices as $d)
                        <tr>
                            <td>
                                <div class="dev">
                                    {!! $devIcon($d->platform === 'mobile') !!}
                                    <div>
                                        <b>{{ $d->browser ?? 'Chrome' }} on {{ $d->os ?? 'Unknown' }}</b>
                                        @if($d->installed) <span class="badge">Shortcut</span>@endif
                                        <small>#{{ $d->id }} · {{ $d->platform === 'mobile' ? 'Phone' : 'Computer' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td class="hide-sm muted">{{ $d->created_at?->format('d M Y, H:i') }}</td>
                            <td class="hide-sm muted">{{ optional($d->last_seen_at)->diffForHumans() ?? '—' }}</td>
                            <td class="hide-sm muted">{{ optional($d->last_sent_at)->diffForHumans() ?? '—' }}</td>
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

    <section class="grid">
        <div class="card">
            <h2>Sent</h2>
            <p class="hint">Last 25 notifications.</p>
            @if($messages->isEmpty())
                <div class="empty">Nothing sent yet.</div>
            @else
                <div class="table-scroll">
                    <table>
                        <thead><tr><th>Notification</th><th>To</th><th>Result</th><th class="hide-sm">When</th></tr></thead>
                        <tbody>
                        @foreach($messages as $m)
                            <tr>
                                <td><b>{{ $m->title }}</b><br><span class="muted">{{ \Illuminate\Support\Str::limit($m->body, 70) }}</span></td>
                                <td class="muted">{{ str_starts_with($m->target, 'device:') ? 'Device #'.substr($m->target, 7) : ($targets[$m->target][0] ?? $m->target) }}</td>
                                <td class="muted">{{ $m->sent }} sent{{ $m->failed ? ", {$m->failed} failed" : '' }}{{ $m->removed ? ", {$m->removed} removed" : '' }}</td>
                                <td class="hide-sm muted">{{ $m->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card">
            <h2>Adding a device</h2>
            <p class="hint">Works in Chrome on Android, Windows, macOS, Linux and ChromeOS.</p>
            <ol class="steps">
                <li>Open <a href="{{ $siteUrl }}" target="_blank" rel="noopener">{{ parse_url($siteUrl, PHP_URL_HOST) }}</a> in Chrome.</li>
                <li>Click <b>Allow</b> on the "Turn on notifications" card, then <b>Allow</b> in Chrome's prompt.</li>
                <li>For a shortcut: Chrome menu <b>⋮</b> → <b>Add to Home screen</b> (phone) or <b>Cast, save and share → Install page as app</b> (computer), then open the site from it once.</li>
                <li>The device appears in the list above. Use <b>Test</b> to check it.</li>
            </ol>
        </div>
    </section>
</div>

<script>
(function () {
    var form = document.getElementById('send-form');
    var title = document.getElementById('title'), body = document.getElementById('body');
    var pick = document.getElementById('device-pick'), note = document.getElementById('send-note');

    function preview() {
        document.querySelectorAll('[data-preview="title"]').forEach(function (el) { el.textContent = title.value || 'Notification title'; });
        document.querySelectorAll('[data-preview="body"]').forEach(function (el) { el.textContent = body.value || 'Your message appears here.'; });
        document.getElementById('title-count').textContent = title.value.length + ' / 80';
        document.getElementById('body-count').textContent = body.value.length + ' / 240';
    }

    function target() { return form.querySelector('input[name="target"]:checked'); }

    function updateTarget() {
        var t = target();
        pick.hidden = !t || t.value !== 'device';
        var n = t ? parseInt(t.dataset.count, 10) : 0;
        note.textContent = n === 0 ? 'No devices in this group yet.' : 'Goes to ' + n + ' device' + (n === 1 ? '' : 's') + '.';
    }

    title.addEventListener('input', preview);
    body.addEventListener('input', preview);
    form.querySelectorAll('input[name="target"]').forEach(function (r) { r.addEventListener('change', updateTarget); });

    form.addEventListener('submit', function (e) {
        var t = target(), n = t ? parseInt(t.dataset.count, 10) : 0;
        if (n > 1 && !confirm('Send this notification to ' + n + ' devices?')) { e.preventDefault(); return; }
        document.getElementById('send-btn').disabled = true;
    });

    preview();
    updateTarget();
})();
</script>
</body>
</html>
