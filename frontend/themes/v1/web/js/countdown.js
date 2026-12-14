(function () {
    'use strict';

    function pad(value) {
        return String(value).padStart(2, '0');
    }

    function tick(countdown) {
        var deadline = parseInt(countdown.getAttribute('data-deadline'), 10) * 1000;
        var diff = deadline - Date.now();
        if (diff < 0) {
            diff = 0;
        }

        var days = Math.floor(diff / 86400000);
        var hours = Math.floor(diff % 86400000 / 3600000);
        var minutes = Math.floor(diff % 3600000 / 60000);
        var seconds = Math.floor(diff % 60000 / 1000);

        countdown.querySelector('[data-unit="days"]').textContent = pad(days);
        countdown.querySelector('[data-unit="hours"]').textContent = pad(hours);
        countdown.querySelector('[data-unit="minutes"]').textContent = pad(minutes);
        countdown.querySelector('[data-unit="seconds"]').textContent = pad(seconds);
    }

    function init() {
        document.querySelectorAll('.events-countdown').forEach(function (countdown) {
            tick(countdown);
            setInterval(function () {
                tick(countdown);
            }, 1000);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
