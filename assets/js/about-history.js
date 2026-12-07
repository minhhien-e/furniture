/**
 * Chuyển mốc năm trong mục Lịch sử hình thành (trang Giới thiệu).
 */
(function () {
    'use strict';

    function initAboutHistory() {
        document.querySelectorAll('[data-about-history]').forEach(function (root) {
            var tabs = root.querySelectorAll('[data-history-tab]');
            var panels = root.querySelectorAll('[data-history-panel]');
            if (!tabs.length || !panels.length) return;

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    var target = tab.getAttribute('data-history-tab');

                    tabs.forEach(function (t) {
                        var active = t === tab;
                        t.classList.toggle('is-active', active);
                        t.setAttribute('aria-selected', active ? 'true' : 'false');
                    });

                    panels.forEach(function (p) {
                        p.classList.toggle('is-active', p.getAttribute('data-history-panel') === target);
                    });
                });
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initAboutHistory);
    } else {
        initAboutHistory();
    }
})();
