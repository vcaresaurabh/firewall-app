/*
 * Network Firewall Notifier
 *
 * Chrome on Windows, macOS and Linux exits when its last window closes, and then no website can
 * receive push notifications. The "background" permission in manifest.json tells Chrome to keep
 * running in the background (and to start with the computer) while this extension is installed and
 * the Chrome setting "Continue running background apps when Google Chrome is closed" is on.
 * The Home Network Firewall site's own service worker then keeps receiving its notifications.
 *
 * The site asks "is the helper installed?" through chrome.runtime.sendMessage (externally_connectable).
 */

chrome.runtime.onMessageExternal.addListener(function (msg, sender, sendResponse) {
    if (!msg || msg.type !== 'wwwebtech-ping') return;
    var origin = '';
    try { origin = new URL(sender.url).origin; } catch (e) {}
    chrome.storage.local.set({ site: origin, lastSeen: Date.now() });
    sendResponse({ ok: true, version: chrome.runtime.getManifest().version });
});

chrome.runtime.onInstalled.addListener(function (details) {
    if (details.reason === 'install') {
        chrome.tabs.create({ url: chrome.runtime.getURL('popup.html?welcome=1') });
    }
});
