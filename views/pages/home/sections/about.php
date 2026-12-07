<div class="about-section">
    <!-- Họa tiết đường vân vàng nền bên phải -->
    <img src="<?= htmlspecialchars($about['decor_image'], ENT_QUOTES, 'UTF-8') ?>" alt="Họa tiết trang trí nội thất" title="Họa tiết trang trí nội thất" width="764" height="1480"
        loading="lazy" decoding="async" class="about-decor" aria-hidden="true" />

    <div class="page-container relative z-10 py-14 md:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <!-- Cột trái: Nội dung giới thiệu -->
            <div class="lg:col-span-6 relative">
                <span class="about-watermark" aria-hidden="true">
                    <?= htmlspecialchars($about['watermark'], ENT_QUOTES, 'UTF-8') ?>
                </span>

                <div class="relative z-10">
                    <div class="flex items-center gap-3">
                        <span class="text-sm text-gray-500 font-medium">
                            <?= htmlspecialchars($about['eyebrow'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <span class="w-10 h-[1.5px] bg-[var(--secondary-color)]"></span>
                    </div>

                    <h2 class="mt-3 text-3xl md:text-4xl font-bold leading-tight">
                        <?= htmlspecialchars($about['heading'], ENT_QUOTES, 'UTF-8') ?>
                    </h2>

                    <div class="mt-6 space-y-4 text-sm md:text-[15px] text-gray-600 leading-relaxed">
                        <?php foreach ($about['paragraphs'] as $paragraph): ?>
                            <p><?= htmlspecialchars($paragraph, ENT_QUOTES, 'UTF-8') ?></p>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($showAboutButton ?? true): ?>
                        <a href="/gioi-thieu"
                            class="btn-hover btn-hover-primary mt-8 px-7 py-3.5 text-sm font-medium inline-block">
                            <?= htmlspecialchars($about['button_label'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Cột phải: Ảnh giới thiệu -->
            <div class="lg:col-span-6">
                <img src="<?= htmlspecialchars($about['image'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="Không gian nội thất gỗ tự nhiên Đồ Gỗ Lâm Thành Bình" title="Không gian nội thất gỗ tự nhiên Đồ Gỗ Lâm Thành Bình" width="1184" height="1340"
                    loading="lazy" decoding="async" class="w-full h-auto object-cover" />
            </div>
        </div>
    </div>
</div>
