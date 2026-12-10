<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <title>Vault access</title>
    @include('partials.live-head')
    @vite(['resources/css/live-standalone.css'])
    {{-- Vault gate (live version), Apple re-skin: tokens + lv-* parts from live-standalone.css (no Tailwind).
         Same frame as before: 400px card, 4 × 56px key boxes, 50px button; same flow, messages and script. --}}
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { min-height: 100%; font-family: var(--font-ui); color: var(--ink); }
        body {
            min-height: 100vh; display: grid; place-items: center; padding: 24px 16px;
            background: var(--page-bg), var(--bg-end);      /* neutral Apple grey gradient, no grid, no blue wash */
            background-repeat: no-repeat; background-attachment: fixed;
        }
        .card {
            position: relative; z-index: 1;      /* above the fixed grid / network backdrop (body.lv-backdrop) */
            width: 100%; max-width: 400px; padding: 40px 34px 34px;
            background: var(--card-surface); border: 1px solid var(--card-border); border-radius: 22px;
            box-shadow: var(--card-shadow), 0 30px 70px rgba(0, 30, 90, 0.10);
            animation: lvrise .85s var(--ease-out) both;
        }
        :root[data-theme="dark"] .card { box-shadow: var(--card-shadow), 0 30px 70px rgba(0, 0, 0, 0.45); }

        /* Lock: depth tile (lv-tile) with a light sweep and a soft pulse ring */
        .mark { position: relative; width: 52px; height: 52px; margin: 0 auto 22px; border-radius: 15px; display: grid; place-items: center; }
        .mark::after {
            content: ""; position: absolute; inset: 0; border-radius: inherit; pointer-events: none;
            border: 1.5px solid rgb(var(--accent-rgb) / 0.45);
            animation: lvhalo 2.8s var(--ease-out) 1.2s infinite backwards;
        }
        .mark .mark__sheen {
            position: absolute; inset: 0; border-radius: inherit; overflow: hidden; pointer-events: none;
        }
        .mark .mark__sheen::before {
            content: ""; position: absolute; inset: 0;
            background: linear-gradient(105deg, transparent 30%, rgba(255,255,255,0.32) 50%, transparent 70%);
            animation: lvsheen 6s var(--ease-inout) 2s infinite backwards;
        }
        h1 { text-align: center; font-family: var(--font-display); font-optical-sizing: auto; font-size: 1.35rem; font-weight: 650; letter-spacing: -0.018em; color: var(--ink); margin-bottom: 26px; }

        .keyrow { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 20px; }
        .keyrow input {
            width: 100%; height: 56px; text-align: center; font: 600 1.25rem var(--font-ui); font-optical-sizing: none; letter-spacing: .18em; padding-left: .18em;
            color: var(--ink); background: var(--field); border: 1px solid var(--line); border-radius: 12px; outline: none;
            transition: border-color .2s var(--ease-out), box-shadow .25s var(--ease-out), background-color .2s var(--ease-out);
        }
        .keyrow input::placeholder { color: var(--ink3); letter-spacing: .12em; }
        .keyrow input:focus { border-color: var(--accent); background: var(--card-solid); box-shadow: 0 0 0 4px rgb(var(--accent-rgb) / 0.16); }
        .keyrow input.filled { border-color: rgb(var(--accent-rgb) / 0.45); background: rgb(var(--accent-rgb) / 0.07); }
        .invalid .keyrow input { border-color: rgb(var(--red-rgb) / 0.6); animation: shake .4s; }

        .error { color: var(--red-text); font-size: 0.84rem; font-weight: 500; margin: 0 0 14px; text-align: center; animation: shake .4s; }
        @keyframes shake { 20%,60% { transform: translateX(-4px); } 40%,80% { transform: translateX(4px); } }

        /* Unlock: the standard accent capsule (.lv-btn: fill, white label, depth, hover lift + sheen) */
        button.submit {
            width: 100%; height: 50px; margin-top: 4px; border: 0; border-radius: 980px; cursor: pointer;
            font: 600 0.95rem var(--font-ui); font-optical-sizing: none;
        }
        button.submit[disabled] { cursor: progress; opacity: .75; }
        @media (max-width: 380px) { .card { padding: 32px 20px 28px; } .keyrow { gap: 7px; } .keyrow input { height: 50px; font-size: 1.1rem; } }
        @media (prefers-reduced-motion: reduce) { * { animation: none !important; transition: none !important; } .mark .mark__sheen, .mark::after { display: none; } }
    </style>
</head>
<body class="lv-backdrop">
    <form class="card @if($errors->any()) invalid @endif" method="POST" action="{{ route('gate.attempt') }}" id="f" novalidate>
        @csrf
        <div class="mark lv-tile lv-tone-accent lv-pop" style="--d: 250ms">
            {{-- The new design's lock glyph (vault tile: 26 px, stroke 2) --}}
            <x-live-icon name="lock" size="26" stroke="2" />
            <span class="mark__sheen" aria-hidden="true"></span>
        </div>
        <h1>Enter vault security key</h1>

        <div class="keyrow" id="keyrow" role="group" aria-label="16-digit security key">
            @for ($i = 1; $i <= 4; $i++)
                <input type="password" inputmode="numeric" pattern="[0-9]*" maxlength="4" autocomplete="off"
                       aria-label="Digits {{ ($i - 1) * 4 + 1 }} to {{ $i * 4 }}" placeholder="••••" @if($i === 1) autofocus @endif>
            @endfor
        </div>
        <input type="hidden" name="password" id="pw">

        @if ($errors->any())<p class="error" role="alert">{{ $errors->first() }}</p>@endif

        <button class="submit lv-btn" type="submit" id="b">Unlock</button>
    </form>
    <script>
        (function () {
            var f = document.getElementById('f'), pw = document.getElementById('pw'), b = document.getElementById('b');
            var boxes = Array.prototype.slice.call(document.querySelectorAll('#keyrow input'));

            function mark(x) { x.classList.toggle('filled', x.value.length === 4); }
            function firstIncomplete() { return boxes.filter(function (x) { return x.value.length < 4; })[0]; }
            function fill(start, digits) {
                for (var i = start; i < boxes.length && digits.length; i++) {
                    boxes[i].value = digits.slice(0, 4); digits = digits.slice(4); mark(boxes[i]);
                }
                (firstIncomplete() || boxes[3]).focus();
            }

            boxes.forEach(function (x, i) {
                x.addEventListener('input', function () {
                    var d = x.value.replace(/\D/g, '');
                    x.value = d.slice(0, 4); mark(x);
                    if (d.length > 4) fill(i + 1, d.slice(4));
                    else if (d.length === 4 && boxes[i + 1]) boxes[i + 1].focus();
                });
                x.addEventListener('keydown', function (e) {
                    var prev = boxes[i - 1], next = boxes[i + 1];
                    if (e.key === 'Backspace' && !x.value && prev) {
                        e.preventDefault(); prev.focus(); prev.value = prev.value.slice(0, -1); mark(prev);
                    } else if (e.key === 'ArrowLeft' && x.selectionStart === 0 && prev) {
                        e.preventDefault(); prev.focus();
                    } else if (e.key === 'ArrowRight' && x.selectionStart === x.value.length && next) {
                        e.preventDefault(); next.focus();
                    }
                });
                x.addEventListener('paste', function (e) {
                    var d = ((e.clipboardData || window.clipboardData).getData('text') || '').replace(/\D/g, '');
                    if (!d) return;
                    e.preventDefault(); fill(0, d.slice(0, 16));
                });
            });

            f.onsubmit = function (e) {
                pw.value = boxes.map(function (x) { return x.value; }).join('');
                if (!/^\d{16}$/.test(pw.value)) { e.preventDefault(); (firstIncomplete() || boxes[0]).focus(); return; }
                b.disabled = true; b.textContent = 'Verifying…';
            };
        })();
    </script>
</body>
</html>
