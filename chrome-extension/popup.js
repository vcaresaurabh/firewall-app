(function () {
    var params = new URLSearchParams(location.search);
    if (params.get('welcome')) {
        document.body.classList.add('page');
        document.getElementById('welcome').hidden = false;
    }

    document.getElementById('settings').addEventListener('click', function () {
        chrome.tabs.create({ url: 'chrome://settings/system' });
    });

    chrome.storage.local.get(['site'], function (data) {
        if (!data.site) return;
        var btn = document.getElementById('site');
        btn.hidden = false;
        btn.addEventListener('click', function () {
            chrome.tabs.create({ url: data.site + '/dashboard' });
        });
    });
})();
