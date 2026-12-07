<?php $activeCategory = !empty($isActiveCategory); ?>
<a href="/danh-muc/<?= htmlspecialchars($category['slug'], ENT_QUOTES, 'UTF-8') ?>"
    class="category-item img-zoom-wrap flex flex-col items-center justify-start gap-2 cursor-pointer">
    <span class="rounded-full overflow-hidden block shrink-0<?= $activeCategory ? ' ring-2 ring-[var(--secondary-color)] ring-offset-2' : '' ?>">
        <img src="<?= htmlspecialchars($category['image'], ENT_QUOTES, 'UTF-8') ?>"
            alt="Danh mục <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>" title="Danh mục <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>" width="131" height="131"
            loading="lazy" decoding="async" class="category-image img-zoom object-cover rounded-full" />
    </span>
    <span class="text-xs sm:text-sm text-center leading-snug<?= $activeCategory ? ' font-bold text-primary' : ' font-medium' ?>">
        <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
    </span>
</a>
<?php unset($isActiveCategory); ?>
