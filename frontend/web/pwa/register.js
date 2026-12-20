(function () {
    'use strict';
    if (!window.isSecureContext) return;

    var installEvent = null;
    var installedThisSession = false;
    var dismissed = false;
    try { dismissed = sessionStorage.getItem('pwa-install-dismissed') === '1'; } catch (error) {}
    var container = document.getElementById('pwa-install');
    var button = document.getElementById('pwa-install-button');
    var help = document.getElementById('pwa-install-help');
    var closeButton = document.getElementById('pwa-install-close');
    var standalone = window.matchMedia('(display-mode: standalone)');
    var mobileView = window.matchMedia('(max-width: 760px)');
    var ios = /iPad|iPhone|iPod/.test(navigator.userAgent) ||
        (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    var android = /Android/i.test(navigator.userAgent);

    function installed() {
        return installedThisSession || standalone.matches || navigator.standalone === true;
    }

    function updateButton() {
        // Chrome may withhold the install event. Keep manual instructions available.
        if (container) container.hidden = !mobileView.matches || installed() || dismissed;
    }

    function showHelp(visible) {
        if (!help || !button) return;
        help.hidden = !visible;
        button.setAttribute('aria-expanded', String(visible));
    }

    if (help) {
        help.textContent = ios
            ? 'Откройте сайт в Safari, нажмите «Поделиться», затем «На экран Домой».'
            : android
                ? 'В Chrome нажмите меню ⋮ → «Добавить на главный экран» или «Установить приложение». Если доступно только создание ярлыка, Chrome пока не предлагает установку приложения. В режиме инкогнито установка недоступна.'
                : 'Откройте меню браузера и найдите «Установить приложение» или «Установить страницу как приложение». Если такого пункта нет, попробуйте Chrome или Edge.';
    }

    window.addEventListener('beforeinstallprompt', function (event) {
        if (!container || !button || installed()) return;
        // Allow browser promotion only in the site's mobile layout.
        if (!mobileView.matches) event.preventDefault();
        installEvent = event;
        // The native browser UI may consume the prompt without our button.
        event.userChoice.then(function (choice) {
            if (installEvent === event) installEvent = null;
            if (choice.outcome === 'accepted') installedThisSession = true;
            updateButton();
        }).catch(function () {
            if (installEvent === event) installEvent = null;
        });
        showHelp(false);
        updateButton();
    });

    window.addEventListener('appinstalled', function () {
        installedThisSession = true;
        installEvent = null;
        showHelp(false);
        updateButton();
    });
    if (standalone.addEventListener) standalone.addEventListener('change', updateButton);
    if (mobileView.addEventListener) mobileView.addEventListener('change', updateButton);

    if (closeButton) closeButton.addEventListener('click', function () {
        dismissed = true;
        try { sessionStorage.setItem('pwa-install-dismissed', '1'); } catch (error) {}
        updateButton();
    });

    if (button) button.addEventListener('click', async function () {
        if (!mobileView.matches || installed() || dismissed) return;
        if (!installEvent) {
            if (help) showHelp(help.hidden);
            return;
        }
        var prompt = installEvent;
        installEvent = null;
        button.disabled = true;
        showHelp(false);
        try {
            await prompt.prompt();
            var choice = await prompt.userChoice;
            if (choice.outcome === 'accepted') installedThisSession = true;
        } catch (error) {
            console.warn('PWA installation failed:', error);
            showHelp(true);
        } finally {
            button.disabled = false;
            updateButton();
        }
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
