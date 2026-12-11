# Network Firewall Notifier (Chrome extension)

Chrome on Windows, macOS and Linux exits when its last window is closed, and then **no website can receive push
notifications** until Chrome opens again. This extension asks Chrome for the `background` permission, which keeps
Chrome running quietly in the background (and starts it with the computer), so the Home Network Firewall site's own service
worker keeps receiving notifications. Android does not need it.

It does nothing else: no access to pages, history or data. The site only asks it "are you installed?"
(`externally_connectable`), so the admin can show **Works with Chrome closed** for that device.

## Install on your own computer (unpacked)

1. Open `chrome://extensions`, turn on **Developer mode** (top right).
2. Click **Load unpacked** and choose this `chrome-extension` folder.
3. Open `chrome://settings/system` and keep **Continue running background apps when Google Chrome is closed** on.
4. Open the site once in that Chrome. In the admin, the device now shows **Works with Chrome closed**.

The unpacked extension's ID is fixed by the `key` in `manifest.json`: `jfacgckapjcfagoecepbpkcmeknphpdh`
(the default of `WEBPUSH_EXTENSION_ID`).

## Publish for visitors (Chrome Web Store)

Websites cannot install extensions by themselves; visitors add it from its Chrome Web Store page with one click.

1. Add your live site's address to `externally_connectable.matches` in `manifest.json`
   (for example `https://firewall.example.com/*`), and bump `version`.
2. Remove the `key` line, then zip the folder contents (manifest.json at the top of the zip).
3. Upload it in the Chrome Web Store developer dashboard (one-time developer registration fee) and fill in the listing.
   Single purpose: "Keeps Chrome running in the background so Home Network Firewall notifications arrive after Chrome is closed."
   Justify `background` with that purpose, and `storage` with "remembers which Home Network Firewall site to open from the popup".
4. After approval, set in the site's `.env`:
   ```
   WEBPUSH_EXTENSION_URL=https://chromewebstore.google.com/detail/<listing-id>
   WEBPUSH_EXTENSION_ID=<the store item ID>
   ```
   Desktop Chrome visitors who allowed notifications are then offered **Add to Chrome**.

Company computers can get it without any clicks through Chrome's `ExtensionInstallForcelist` policy.
