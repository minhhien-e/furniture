<div class="group img-zoom-wrap relative h-full min-h-[360px] overflow-hidden cursor-pointer">
    <img src="<?= htmlspecialchars($bannerCategory['banner_image'] ?? '/assets/images/category.jpg', ENT_QUOTES, 'UTF-8') ?>"
        alt="Nội thất <?= htmlspecialchars($bannerCategory['name'] ?? 'Phòng khách', ENT_QUOTES, 'UTF-8') ?>" title="Nội thất <?= htmlspecialchars($bannerCategory['name'] ?? 'Phòng khách', ENT_QUOTES, 'UTF-8') ?>"
        width="576" height="1680" loading="lazy" decoding="async"
        class="img-zoom absolute inset-0 w-full h-full object-cover" />

    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/25 to-transparent"></div>

    <div class="absolute inset-x-0 bottom-0 p-3 sm:p-5 lg:p-6 flex flex-col items-start text-white">
        <h3 class="text-xl sm:text-2xl lg:text-3xl font-bold leading-tight">
            <?= htmlspecialchars($bannerCategory['name'] ?? 'Phòng khách', ENT_QUOTES, 'UTF-8') ?>
        </h3>
        <h4 class="mt-1.5 sm:mt-2 text-xs sm:text-sm font-normal text-white/90 leading-relaxed">
            <?= htmlspecialchars($bannerCategory['description'] ?? 'Không gian ấm cúng, sang trọng từ đồ gỗ tinh tế.', ENT_QUOTES, 'UTF-8') ?>
        </h4>
        <a href="/danh-muc/<?= htmlspecialchars($bannerCategory['slug'] ?? 'phong-khach', ENT_QUOTES, 'UTF-8') ?>"
            aria-label="Xem danh mục <?= htmlspecialchars($bannerCategory['name'] ?? 'Phòng khách', ENT_QUOTES, 'UTF-8') ?>"
            class="mt-3 sm:mt-5 lg:mt-6 w-9 h-9 sm:w-11 sm:h-11 lg:w-12 lg:h-12 rounded-full bg-white flex items-center justify-center shadow-md opacity-0 translate-y-2 transition-all duration-300 group-hover:opacity-100 group-hover:translate-y-0 focus:opacity-100 focus:translate-y-0">
            <img src="/assets/images/icons/arrow.svg" alt="Xem danh mục" title="Xem danh mục" width="22" height="13" loading="lazy" decoding="async"
                class="w-4 sm:w-5 h-auto" />
        </a>
    </div>
</div>
