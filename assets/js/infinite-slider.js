(function () {
    'use strict';

    var TRANSITION_MS = 500;
    var DRAG_START_PX = 5;
    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function parsePerView(raw) {
        var map = {};
        try {
            map = JSON.parse(raw || '{}');
        } catch (e) {
            map = {};
        }

        var points = Object.keys(map).map(Number).sort(function (a, b) {
            return a - b;
        });

        return function () {
            var width = window.innerWidth;
            var value = 1;
            points.forEach(function (point) {
                if (width >= point) {
                    value = Number(map[point]) || 1;
                }
            });
            return value;
        };
    }

    function makeClone(node) {
        var clone = node.cloneNode(true);
        clone.setAttribute('aria-hidden', 'true');
        clone.setAttribute('data-slider-clone', '');

        if (clone.matches('a, button, input, select, textarea')) {
            clone.tabIndex = -1;
        }
        clone.querySelectorAll('a, button, input, select, textarea').forEach(function (el) {
            el.tabIndex = -1;
        });

        return clone;
    }

    function InfiniteSlider(root) {
        this.root = root;
        this.viewport = root.querySelector('[data-slider-viewport]');
        this.track = root.querySelector('[data-slider-track]');
        this.prevBtn = root.querySelector('[data-slider-prev]');
        this.nextBtn = root.querySelector('[data-slider-next]');

        if (!this.viewport || !this.track || this.track.children.length === 0) {
            return;
        }

        this.originals = Array.prototype.slice.call(this.track.children);
        this.total = this.originals.length;
        this.getPerView = parsePerView(root.getAttribute('data-per-view'));
        this.gap = parseInt(root.getAttribute('data-gap') || '16', 10);
        this.autoplayDelay = parseInt(root.getAttribute('data-autoplay') || '0', 10);

        this.index = this.total;
        this.isAnimating = false;
        this.fallbackTimer = null;
        this.autoplayTimer = null;
        this.drag = null;
        this.suppressClick = false;

        this.setup();
    }

    InfiniteSlider.prototype.setup = function () {
        var self = this;

        // Nhân bản toàn bộ item ra 2 đầu: [clone][gốc][clone]
        var before = document.createDocumentFragment();
        var after = document.createDocumentFragment();
        this.originals.forEach(function (item) {
            before.appendChild(makeClone(item));
            after.appendChild(makeClone(item));
        });
        this.track.insertBefore(before, this.track.firstChild);
        this.track.appendChild(after);
        this.items = this.track.children;

        if (this.root.hasAttribute('data-gap')) {
            this.track.style.setProperty('--slider-gap', this.gap + 'px');
        }
        this.root.classList.add('is-ready');

        this.updateLayout();

        if (this.prevBtn) {
            this.prevBtn.addEventListener('click', function () {
                self.prev();
                self.restartAutoplay();
            });
        }
        if (this.nextBtn) {
            this.nextBtn.addEventListener('click', function () {
                self.next();
                self.restartAutoplay();
            });
        }

        this.track.addEventListener('transitionend', function (e) {
            if (e.target === self.track && e.propertyName === 'transform') {
                self.normalize();
            }
        });

        var resizeTimer = null;
        window.addEventListener('resize', function () {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function () {
                self.updateLayout();
            }, 150);
        });

        // Ảnh tải xong có thể đổi kích thước item -> canh lại vị trí
        window.addEventListener('load', function () {
            self.updateLayout();
        });

        this.bindDrag();
        this.bindAutoplay();
    };

    InfiniteSlider.prototype.updateLayout = function () {
        this.track.style.setProperty('--per-view', this.getPerView());
        this.goTo(this.index, false);
    };

    InfiniteSlider.prototype.offsetOf = function (index) {
        var item = this.items[index];
        return item ? item.offsetLeft : 0;
    };

    InfiniteSlider.prototype.setTranslate = function (px, animate) {
        this.track.style.transition = animate ? '' : 'none';
        this.track.style.transform = 'translate3d(' + (-px) + 'px, 0, 0)';
        if (!animate) {
            void this.track.offsetWidth; // ép trình duyệt áp dụng ngay, tránh giật
        }
    };

    InfiniteSlider.prototype.goTo = function (index, animate) {
        var shouldAnimate = animate && !reduceMotion;
        this.index = index;
        this.setTranslate(this.offsetOf(index), shouldAnimate);

        clearTimeout(this.fallbackTimer);
        if (shouldAnimate) {
            this.isAnimating = true;
            // Dự phòng khi transitionend không bắn (tab ẩn, bị ngắt...)
            this.fallbackTimer = setTimeout(this.normalize.bind(this), TRANSITION_MS + 100);
        } else {
            this.normalize();
        }
    };

    // Khi chạy vào vùng clone thì nhảy (không animation) về item gốc tương ứng
    InfiniteSlider.prototype.normalize = function () {
        clearTimeout(this.fallbackTimer);
        this.isAnimating = false;

        if (this.index >= this.total * 2) {
            this.index -= this.total;
            this.setTranslate(this.offsetOf(this.index), false);
        } else if (this.index < this.total) {
            this.index += this.total;
            this.setTranslate(this.offsetOf(this.index), false);
        }
    };

    // Hỗ trợ cả track 1 dòng (flex) lẫn nhiều dòng (grid-auto-flow: column)
    InfiniteSlider.prototype.stepIndex = function (dir) {
        var currentOffset = this.offsetOf(this.index);
        var target = this.index + dir;
        while (target >= 0 && target < this.items.length && this.offsetOf(target) === currentOffset) {
            target += dir;
        }
        return target;
    };

    InfiniteSlider.prototype.next = function () {
        if (this.isAnimating) return;
        this.goTo(this.stepIndex(1), true);
    };

    InfiniteSlider.prototype.prev = function () {
        if (this.isAnimating) return;
        this.goTo(this.stepIndex(-1), true);
    };

    /* ---------- Kéo / vuốt ---------- */
    InfiniteSlider.prototype.bindDrag = function () {
        var self = this;

        this.viewport.addEventListener('dragstart', function (e) {
            e.preventDefault();
        });

        this.viewport.addEventListener('pointerdown', function (e) {
            if (e.button !== 0 || self.isAnimating) return;
            self.drag = {
                startX: e.clientX,
                startY: e.clientY,
                base: self.offsetOf(self.index),
                dx: 0,
                active: false
            };
        });

        window.addEventListener('pointermove', function (e) {
            var drag = self.drag;
            if (!drag) return;

            drag.dx = e.clientX - drag.startX;
            var dy = e.clientY - drag.startY;

            if (!drag.active) {
                if (Math.abs(drag.dx) < DRAG_START_PX) return;
                // Người dùng đang cuộn dọc -> bỏ qua kéo ngang
                if (Math.abs(dy) > Math.abs(drag.dx)) {
                    self.drag = null;
                    return;
                }
                drag.active = true;
                self.root.classList.add('is-dragging');
                self.stopAutoplay();
            }

            self.setTranslate(drag.base - drag.dx, false);
        });

        function endDrag() {
            var drag = self.drag;
            self.drag = null;
            if (!drag || !drag.active) return;

            self.root.classList.remove('is-dragging');
            self.suppressClick = true;

            var itemWidth = self.items[self.index] ? self.items[self.index].offsetWidth : 200;
            var threshold = Math.min(80, itemWidth * 0.2);

            if (drag.dx < -threshold) {
                self.goTo(self.stepIndex(1), true);
            } else if (drag.dx > threshold) {
                self.goTo(self.stepIndex(-1), true);
            } else {
                self.goTo(self.index, true);
            }

            self.restartAutoplay();
        }

        window.addEventListener('pointerup', endDrag);
        window.addEventListener('pointercancel', endDrag);

        // Chặn click vào link khi vừa kéo xong
        this.viewport.addEventListener('click', function (e) {
            if (self.suppressClick) {
                e.preventDefault();
                e.stopPropagation();
                self.suppressClick = false;
            }
        }, true);
    };

    /* ---------- Tự chạy (tùy chọn) ---------- */
    InfiniteSlider.prototype.bindAutoplay = function () {
        var self = this;
        if (this.autoplayDelay <= 0) return;

        this.root.addEventListener('mouseenter', function () {
            self.stopAutoplay();
        });
        this.root.addEventListener('mouseleave', function () {
            self.startAutoplay();
        });
        this.root.addEventListener('focusin', function () {
            self.stopAutoplay();
        });
        this.root.addEventListener('focusout', function () {
            self.startAutoplay();
        });
        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                self.stopAutoplay();
            } else {
                self.startAutoplay();
            }
        });

        this.startAutoplay();
    };

    InfiniteSlider.prototype.startAutoplay = function () {
        var self = this;
        if (this.autoplayDelay <= 0) return;
        this.stopAutoplay();
        this.autoplayTimer = setInterval(function () {
            self.next();
        }, this.autoplayDelay);
    };

    InfiniteSlider.prototype.stopAutoplay = function () {
        clearInterval(this.autoplayTimer);
        this.autoplayTimer = null;
    };

    InfiniteSlider.prototype.restartAutoplay = function () {
        if (this.autoplayDelay > 0) {
            this.startAutoplay();
        }
    };

    /* ---------- Khởi tạo ---------- */
    function initAll(scope) {
        (scope || document).querySelectorAll('[data-infinite-slider]').forEach(function (el) {
            if (!el.__infiniteSlider) {
                el.__infiniteSlider = new InfiniteSlider(el);
            }
        });
    }

    window.InfiniteSlider = InfiniteSlider;
    window.initInfiniteSliders = initAll;

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            initAll();
        });
    } else {
        initAll();
    }
})();
