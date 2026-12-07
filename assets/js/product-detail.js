/**
 * Tương tác cho trang chi tiết sản phẩm:
 * - Đổi ảnh chính khi bấm thumbnail
 * - Thu gọn / mở rộng mục lục
 * - Xem thêm / thu gọn nội dung chi tiết sản phẩm
 */
(function () {
    'use strict';

    function initGallery() {
        var mainImg = document.querySelector('[data-pd-main-image]');
        var thumbs = document.querySelectorAll('[data-pd-thumb]');
        if (!mainImg || !thumbs.length) return;

        thumbs.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var src = btn.getAttribute('data-pd-thumb');
                if (!src) return;

                mainImg.src = src;
                thumbs.forEach(function (item) {
                    item.classList.toggle('is-active', item === btn);
                });
            });
        });
    }

    function initToc() {
        var toc = document.querySelector('[data-pd-toc]');
        if (!toc) return;

        var toggle = toc.querySelector('[data-pd-toc-toggle]');
        if (!toggle) return;

        toggle.addEventListener('click', function () {
            var collapsed = toc.classList.toggle('is-collapsed');
            toggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        });
    }

    function init() {
        initGallery();
        initToc();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
