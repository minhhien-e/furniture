/**
 * Tải thêm danh sách (sản phẩm, bài viết...) không cần reload trang.
 * Gọi endpoint ?partial=1&offset=...&limit=... để nhận HTML card render sẵn từ PHP.
 */
(function () {
    'use strict';

    function initLoadMore() {
        document.querySelectorAll('[data-load-more-section]').forEach(function (section) {
            var wrap = section.querySelector('[data-load-more-wrap]');
            var grid = section.querySelector('.grid');
            if (!wrap || !grid) return;

            var btn = wrap.querySelector('a, button');
            if (!btn) return;

            var isLoading = false;

            btn.addEventListener('click', function (e) {
                e.preventDefault();
                if (isLoading) return;

                var endpoint = wrap.getAttribute('data-endpoint') || window.location.pathname;
                var offset = parseInt(wrap.getAttribute('data-offset') || '0', 10);
                var step = parseInt(wrap.getAttribute('data-step') || '12', 10);
                var unit = wrap.getAttribute('data-unit') || 'mục';

                isLoading = true;
                var prevLabel = btn.textContent;
                btn.textContent = 'Đang tải...';
                btn.style.pointerEvents = 'none';

                var url = endpoint + '?partial=1&offset=' + offset + '&limit=' + step;

                fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (res) {
                        if (!res.ok) throw new Error('HTTP ' + res.status);
                        return res.json();
                    })
                    .then(function (data) {
                        if (data.html) {
                            grid.insertAdjacentHTML('beforeend', data.html);
                        }

                        wrap.setAttribute('data-offset', String(data.nextOffset || (offset + step)));

                        if (data.remaining > 0) {
                            btn.textContent = 'Xem thêm ' + data.remaining + ' ' + unit;
                            btn.style.pointerEvents = '';
                        } else {
                            wrap.remove();
                        }
                    })
                    .catch(function () {
                        btn.textContent = prevLabel;
                        btn.style.pointerEvents = '';
                    })
                    .finally(function () {
                        isLoading = false;
                    });
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initLoadMore);
    } else {
        initLoadMore();
    }
})();
