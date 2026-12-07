/**
 * Header xổ xuống cho tablet / mobile.
 * - Bấm nút [data-header-toggle] để mở / đóng [data-header-dropdown].
 * - Tự đóng khi: bấm ra ngoài, nhấn Esc, bấm vào link trong menu, hoặc màn hình >= 1024px.
 */
(function () {
    'use strict';

    var DESKTOP_MIN = 1024;

    function initHeader() {
        var header = document.querySelector('[data-header]');
        if (!header) return;

        var toggle = header.querySelector('[data-header-toggle]');
        var dropdown = header.querySelector('[data-header-dropdown]');
        if (!toggle || !dropdown) return;

        function setOpen(open) {
            header.classList.toggle('is-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Đóng menu' : 'Mở menu');
        }

        function isOpen() {
            return header.classList.contains('is-open');
        }

        toggle.addEventListener('click', function () {
            setOpen(!isOpen());
        });

        dropdown.addEventListener('click', function (e) {
            if (e.target.closest('a')) {
                setOpen(false);
            }
        });

        document.addEventListener('click', function (e) {
            if (isOpen() && !header.contains(e.target)) {
                setOpen(false);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && isOpen()) {
                setOpen(false);
                toggle.focus();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= DESKTOP_MIN && isOpen()) {
                setOpen(false);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeader);
    } else {
        initHeader();
    }
})();
