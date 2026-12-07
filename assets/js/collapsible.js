/**
 * Collapsible Content - thu gọn nội dung dài có hiệu ứng mờ đáy + nút Xem thêm / Thu gọn.
 *
 * Markup:
 * <div data-collapsible>
 *     <div class="collapsible-content is-collapsed" data-collapsible-body style="--collapsible-height: 480px;">
 *         ...nội dung...
 *         <div class="collapsible-fade" aria-hidden="true"></div>
 *     </div>
 *     <button type="button" data-collapsible-toggle
 *         data-expand-label="Xem thêm bài viết"
 *         data-collapse-label="Thu gọn bài viết">
 *         Xem thêm bài viết
 *     </button>
 * </div>
 */
(function () {
    'use strict';

    function initCollapsibles(scope) {
        (scope || document).querySelectorAll('[data-collapsible]').forEach(function (root) {
            if (root.__collapsibleInit) return;
            root.__collapsibleInit = true;

            var body = root.querySelector('[data-collapsible-body]');
            var btn = root.querySelector('[data-collapsible-toggle]');
            if (!body || !btn) return;

            var expandLabel = btn.getAttribute('data-expand-label') || btn.textContent.trim() || 'Xem thêm';
            var collapseLabel = btn.getAttribute('data-collapse-label') || 'Thu gọn';

            // Nếu nội dung ngắn hơn chiều cao tối đa thì không cần mờ đáy và nút mở rộng
            if (body.scrollHeight <= body.clientHeight + 4) {
                body.classList.remove('is-collapsed');
                btn.style.display = 'none';
                return;
            }

            btn.setAttribute('aria-expanded', 'false');

            btn.addEventListener('click', function (e) {
                e.preventDefault();
                var collapsed = body.classList.toggle('is-collapsed');
                btn.textContent = collapsed ? expandLabel : collapseLabel;
                btn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            });
        });
    }

    window.initCollapsibles = initCollapsibles;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initCollapsibles();
        });
    } else {
        initCollapsibles();
    }
})();
