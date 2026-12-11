<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <title>Admin login · Home Network Firewall</title>
    <link rel="icon" type="image/png" sizes="192x192" href="/images/push/icon-192.png">
    @include('partials.live-head')
    @vite(['resources/css/live-standalone.css'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { min-height: 100%; font-family: var(--font-ui); color: var(--ink); }
        body {
            min-height: 100vh; display: grid; place-items: center; padding: 24px 16px;
            background: var(--page-bg), var(--bg-end); background-repeat: no-repeat; background-attachment: fixed;
        }
        .card {
            width: 100%; max-width: 380px; padding: 36px 30px 30px;
            background: var(--card-surface); border: 1px solid var(--card-border); border-radius: 22px;
            box-shadow: var(--card-shadow), 0 30px 70px rgba(0, 30, 90, 0.10);
        }
        .logo { width: 52px; height: 52px; margin: 0 auto 18px; border-radius: 15px; display: block; }
        h1 { font-size: 21px; font-weight: 700; text-align: center; letter-spacing: -0.01em; }
        .sub { font-size: 14px; color: var(--ink2); text-align: center; margin: 6px 0 24px; }
        label { display: block; font-size: 13px; font-weight: 600; color: var(--ink2); margin-bottom: 8px; }
        input {
            width: 100%; height: 48px; padding: 0 14px; font: inherit; font-size: 16px; color: var(--ink);
            background: var(--field); border: 1px solid var(--line); border-radius: 12px; outline: none;
        }
        input:focus { border-color: var(--accent); box-shadow: 0 0 0 4px rgb(var(--accent-rgb) / 0.18); }
        button {
            width: 100%; height: 50px; margin-top: 18px; border: 0; border-radius: 14px; cursor: pointer;
            font: inherit; font-size: 16px; font-weight: 650; color: #fff;
            background: linear-gradient(180deg, var(--accent-fill), var(--accent-fill-2));
        }
        .error { margin-top: 12px; font-size: 13px; color: var(--red-text, #D70015); text-align: center; }
        .ok { margin: -8px 0 16px; font-size: 13px; color: var(--green-text, #1E9E4A); text-align: center; }
        .note { margin-top: 14px; font-size: 12px; color: var(--ink2); text-align: center; line-height: 1.45; }
        #code { letter-spacing: .2em; font-variant-numeric: tabular-nums; }
    </style>
</head>
<body>
    <form class="card" method="POST" action="{{ route('admin.login.attempt') }}">
        @csrf
        <img class="logo" src="/images/push/icon-192.png" alt="">
        <h1>Home Network Firewall Admin</h1>
        <p class="sub">Push notifications</p>
        @if(session('status'))<p class="ok">{{ session('status') }}</p>@endif
        <label for="password">Admin password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required autofocus maxlength="200">
        @if($twoStep)
            <label for="code" style="margin-top:14px">Code from your authenticator app</label>
            <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9 ]{6,7}" maxlength="7" autocomplete="one-time-code" placeholder="123 456" required>
        @endif
        @error('password')<p class="error">{{ $message }}</p>@enderror
        <button type="submit">Log in</button>
        <p class="note">Protected: wrong attempts lock sign-in for 15 minutes, and every sign-in is logged.</p>
    </form>
</body>
</html>
