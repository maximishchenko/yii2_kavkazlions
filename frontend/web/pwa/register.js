(function () {
    'use strict';
    if (!window.isSecureContext) return;

    var installEvent = null;
    var container = document.getElementById('pwa-install');
    var button = document.getElementById('pwa-install-button');
    var help = document.getElementById('pwa-install-help');
    var standalone = window.matchMedia('(display-mode: standalone)');
    var ios = /iPad|iPhone|iPod/.test(navigator.userAgent) ||
        (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);

    function installed() {
        return standalone.matches || navigator.standalone === true;
    }

    function updateButton() {
        if (container) container.hidden = installed() || (!installEvent && !ios);
    }

    window.addEventListener('beforeinstallprompt', function (event) {
        if (!container || !button || installed()) return;
        event.preventDefault();
        installEvent = event;
        updateButton();
    });

    window.addEventListener('appinstalled', function () {
        installEvent = null;
        if (help) help.hidden = true;
        updateButton();
    });
    if (standalone.addEventListener) standalone.addEventListener('change', updateButton);

    if (button) button.addEventListener('click', function () {
        if (!installEvent) {
            if (ios && help) {
                help.hidden = !help.hidden;
                button.setAttribute('aria-expanded', String(!help.hidden));
            }
            return;
        }
        var prompt = installEvent;
        installEvent = null;
        button.disabled = true;
        prompt.prompt().then(function () { return prompt.userChoice; })
            .catch(function (error) { console.warn('PWA installation failed:', error); })
            .finally(function () {
                button.disabled = false;
                updateButton();
            });
    });
    updateButton();

    if ('serviceWorker' in navigator) {
        function register() {
            navigator.serviceWorker.register('/sw.js', { scope: '/', updateViaCache: 'none' })
                .catch(function (error) { console.warn('PWA registration failed:', error); });
        }
        if (document.readyState === 'complete') register();
        else window.addEventListener('load', register, { once: true });
    }
}());
