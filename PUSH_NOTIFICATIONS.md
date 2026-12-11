# Chrome push notifications

Notifications reach Chrome on Android phones and on desktops (Windows, macOS, Linux), even when the site is closed.
Chrome delivers them through Google's push service (Firebase Cloud Messaging). The browser chooses the endpoint itself,
so no Firebase project is needed, only a VAPID key pair.

## Try it in a GitHub Codespace (quickest link)

On GitHub: **Code → Codespaces → Create codespace on feature/wwwebtech-push**. The setup in `.devcontainer/`
installs everything, creates the push keys and a random admin password, and starts the app on port 8000.
The terminal prints the site link, the admin link (`/admin/push`) and the admin password
(also saved in `storage/app/admin-password.txt`). To open it on a phone, set port 8000 to **Public** in the
**Ports** tab (right-click → Port visibility → Public).

## Setup (once per server)

1. `composer require minishlink/web-push` (the sending library)
2. `php artisan push:vapid`, then paste the `VAPID_*` lines it prints into `.env`
3. `php artisan push:admin-password`, then paste the `ADMIN_PASSWORD_HASH` line into `.env`
   (recommended: `php artisan push:admin-2fa` for a two-step code, and `ADMIN_PATH` on a live server)
4. `php artisan migrate` (creates `push_subscriptions` and `push_messages`)
5. `php artisan config:clear`

## Admin panel

`/admin/push` (or `/<ADMIN_PATH>/push`). Returns 404 until `ADMIN_PASSWORD_HASH` is set.

- Counts of devices: all, phones, computers, and those opened from a Chrome shortcut / installed app
- Send form with title, message, page to open, and target: all, phones, computers, Chrome shortcut, or one device
- Live preview, device list with **Test** and **Remove**, and a history of sent notifications

### Admin security

| Protection | Setting |
|---|---|
| Password (bcrypt), min. 12 characters | `php artisan push:admin-password` → `ADMIN_PASSWORD_HASH` |
| Two-step code from an authenticator app (each code works once) | `php artisan push:admin-2fa` → `ADMIN_TOTP_SECRET`; check with `--verify=123456` |
| Lock after 5 wrong tries from one address, or 30 from all addresses, for 15 minutes | built in |
| Session ends after 30 min without activity and 8 h after sign-in (live-number polling does not count as activity) | `ADMIN_IDLE`, `ADMIN_SESSION_HOURS` |
| Changing the password or the 2FA secret signs out every session; logout destroys the session | built in |
| Sign-in log (success, wrong password, wrong code, reused code, locked, sign-out) with IP and browser, kept 90 days | Security section of the admin |
| Hard-to-guess admin address | `ADMIN_PATH=admin-x7k2` → `/admin-x7k2/push` |
| Only your IPs / ranges may open it (others get 404) | `ADMIN_ALLOWED_IPS=203.0.113.5,10.0.0.0/8` |
| No framing, no caching, no indexing, strict referrer, nosniff | built in (headers) |
| Session cookie over https only (live servers) | `SESSION_SECURE_COOKIE=true` |

## How it works

| Piece | File |
|---|---|
| Opt-in card + subscribe logic | `resources/views/partials/push.blade.php` (included in `layout.blade.php`) |
| Service worker (shows the notification, handles clicks) | `public/sw.js` |
| Save / remove / rotate subscriptions | `app/Http/Controllers/PushController.php`, routes `push.*` in `routes/web.php` |
| Storage | `push_subscriptions` table, `App\Models\PushSubscription` |
| Sending | `php artisan push:send` (`app/Console/Commands/PushSend.php`) |
| Icons and manifest | `public/images/push/`, `public/manifest.webmanifest` |

The card appears 4 seconds after a page loads (never over the location prompt). Chrome's own permission prompt only
opens when the visitor clicks **Allow**. "Not now" hides it for 7 days. Page scripts can also call
`WwwPush.enable()` or `WwwPush.disable()` from their own buttons.

## What a notification can contain

| Option | Where it shows |
|---|---|
| Title and message (plain text, emoji, 𝗯𝗼𝗹𝗱 letters from the **𝗕 Bold** button) | Everywhere. Notifications cannot show real colours or HTML. |
| Image (upload or https URL, best 2:1, under 2 MB) | Large picture on Android and Windows |
| Up to 2 buttons, each with its own link | Chrome on Windows, Android, ChromeOS |
| Rich message: **bold**, *italic*, ==highlight==, `[red]colour[/red]`, links, headings, lists | A page (`/m/<id>`) that opens when the notification is clicked |
| Keep on screen until clicked, silent, priority, how long to keep trying offline devices, replace-by-tag | More options |

## Scheduling

Pick **⏰ Schedule** and a date/time (your browser's time zone). The scheduler sends due notifications every minute:

- Windows: `start-windows.bat` opens a minimized "Home Network Firewall scheduler" window next to the server
- Codespaces: started by `scripts/codespace-serve.sh`
- Server: add this cron line (Linux) or a Windows scheduled task running `php artisan schedule:run` every minute:

  ```
  * * * * * cd /path/to/firewall-app && php artisan schedule:run >> /dev/null 2>&1
  ```

The admin page shows whether the scheduler is running and warns about overdue notifications (which you can also **Send now**).

## Delivery tracking

Each device gets a delivery record. The admin shows, per notification, **Sent** (Google accepted it), **Shown** (the
device's service worker confirmed it displayed it) and **Clicked**, and per device the **Last received** time.

## When the browser is closed

- Site closed (no tab open): delivered; Chrome wakes the service worker by itself. (Tested.)
- Chrome fully closed, Android: delivered (Android wakes Chrome).
- Chrome fully closed, Windows/macOS/Linux: Chrome is not running, so nothing can receive. Google holds the
  notification and delivers it when Chrome starts, within the "keep trying" time (tested: shown on reopening).
  To receive while Chrome is closed, install the **Network Firewall Notifier** extension (`chrome-extension/`, see its
  README): it keeps Chrome running in the background and starts it with the computer. Devices with it show
  **Works with Chrome closed** in the admin. Websites cannot install extensions themselves; once it is on the
  Chrome Web Store, set `WEBPUSH_EXTENSION_URL` and desktop Chrome visitors get an **Add to Chrome** prompt.
- The dashboard's **Set up alerts** card walks desktop Chrome visitors through it: Allow notifications, then
  add the Notifier (`WEBPUSH_EXTENSION_OFFER=store`: Add to Chrome; `manual`: download + 3 steps), then
  "All set" once the extension is detected. Link `/dashboard?setup=alerts` opens the card directly.
- Microsoft Edge on Windows keeps running in the background by default and receives with its windows closed.

## Sending

```bash
php artisan push:send "Speed test finished" "Download 182 Mbps, upload 64 Mbps" --url=/dashboard
php artisan push:send "Maintenance tonight" "The dashboard is offline 02:00–02:30 IST" --tag=maintenance
php artisan push:send "Test" "Only to one device" --target=device:12
php artisan push:send "New guide" "Open the app" --target=installed
```

Subscriptions that Chrome reports as gone (404/410) are deleted automatically.
To send from application code, call the command (`Artisan::call('push:send', [...])`) or reuse its body in a queued job.

## Testing in Chrome

DevTools → Application → Service workers shows `/sw.js`; the **Push** button there fires a test notification.
On Android, the site must be opened over HTTPS in Chrome. Notifications use the system's notification settings.

## Troubleshooting

- **Admin shows "cURL error 60: SSL certificate problem"** (common on Windows with a plain PHP zip): PHP has no CA bundle,
  so it cannot open a secure connection to Google's push service. Put a `cacert.pem` (Mozilla bundle, e.g. from
  `composer/ca-bundle`) next to PHP and set both `curl.cainfo` and `openssl.cafile` to its full path in `php.ini`,
  then restart the server.
- **Browser allowed notifications but no device appears in the admin**: open DevTools → Console on the site and look for
  `[push]` warnings. The page now reports a failed save (for example HTTP 419) instead of failing silently.
- **Notifications are sent but nothing pops up on Windows**: check Windows Settings → System → Notifications (Chrome
  must be allowed, and Do not disturb / Focus off).
