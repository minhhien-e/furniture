<div class="page-container">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 md:p-8">
        <h2 class="text-base md:text-lg font-bold">
            <?= htmlspecialchars($seoSection['heading'] ?? 'Mọi người tìm kiếm nhiều:', ENT_QUOTES, 'UTF-8') ?>
        </h2>

        <?php if (!empty($seoSection['keywords'])): ?>
            <!-- Danh sách từ khóa tìm kiếm phổ biến -->
            <div class="flex flex-wrap gap-2 mt-4">
                <?php foreach ($seoSection['keywords'] as $kw): ?>
                    <a href="/?q=<?= urlencode($kw) ?>" class="tag-pill">
                        <img src="/assets/images/bell.svg" alt="Từ khóa nổi bật" title="Từ khóa nổi bật" width="14" height="14" loading="lazy" decoding="async"
                            class="w-3.5 h-3.5" />
                        <span><?= htmlspecialchars($kw, ENT_QUOTES, 'UTF-8') ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Đoạn giới thiệu SEO có hiệu ứng mờ dần ở đáy + nút mở rộng/thu gọn -->
        <div class="<?= !empty($seoSection['keywords']) ? 'mt-6' : 'mt-3' ?>" data-collapsible>
            <div class="collapsible-content is-collapsed" data-collapsible-body
                style="--collapsible-height: 76px; --collapsible-fade-height: 56px;">
                <p class="text-sm text-gray-600 leading-relaxed">
                    <?= htmlspecialchars($seoSection['intro'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                </p>
                <div class="collapsible-fade" aria-hidden="true"></div>
            </div>

            <div class="mt-4 flex justify-center">
                <button type="button" data-collapsible-toggle
                    data-expand-label="<?= htmlspecialchars($seoSection['button_label'] ?? 'Xem thêm bài viết', ENT_QUOTES, 'UTF-8') ?>"
                    data-collapse-label="Thu gọn"
                    class="btn-hover inline-block px-7 py-2.5 text-sm font-medium border border-[var(--primary-color)] bg-white">
                    <?= htmlspecialchars($seoSection['button_label'] ?? 'Xem thêm bài viết', ENT_QUOTES, 'UTF-8') ?>
                </button>
            </div>
        </div>
    </div>
</div>
