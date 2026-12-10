{{--
    Vault presence (only on unlocked app pages when the vault gate is on; see App\Http\Middleware\MockGate).
    The page pings while it is open and sends a beacon when it is closed or left. Closing the tab or the
    browser therefore locks the vault: opening the app again (new tab, history, reopened tab) asks for the key.
--}}
@if (config('app.mock_gate.hash') && session('mock_gate_ok') === true && ! request()->routeIs('gate.*'))
<script>
(function () {
    var meta = document.querySelector('meta[name="csrf-token"]');
    var token = meta ? meta.content : '';
    var pingUrl = @json(route('gate.ping')), leaveUrl = @json(route('gate.leave')), gateUrl = @json(route('gate.show'));
    var locked = false;

    function ping() {
        if (locked) return;
        fetch(pingUrl, { method: 'POST', credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' } })
            .then(function (r) {
                if (r.status === 401 || r.status === 419) { locked = true; location.replace(gateUrl); }
            })
            .catch(function () { /* offline: the next ping decides */ });
    }

    ping(); // this page is open (also cancels the "left" mark of the page we came from)
    setInterval(ping, 25000);
    document.addEventListener('visibilitychange', function () { if (document.visibilityState === 'visible') ping(); });
    window.addEventListener('pageshow', function (e) { if (e.persisted) ping(); }); // back/forward cache

    window.addEventListener('pagehide', function () {
        if (locked || !navigator.sendBeacon) return;
        var data = new FormData();
        data.append('_token', token);
        navigator.sendBeacon(leaveUrl, data);
    });
})();
</script>
@endif
