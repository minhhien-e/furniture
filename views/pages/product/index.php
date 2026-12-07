<?php
$pageStyles[] = '/assets/css/pages/product.css';
$pageScripts[] = '/assets/js/load-more.js';
$pageScripts[] = '/assets/js/collapsible.js';
$activeSlug = $activeCategory['slug'] ?? '';

$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => '/'],
    ['label' => 'Sản phẩm', 'url' => $activeCategory ? '/san-pham' : null],
];
if ($activeCategory) {
    $breadcrumbs[] = ['label' => $activeCategory['name'], 'url' => null];
}
?>

<?php require __DIR__ . '/../../components/ui/breadcrumb.php'; ?>

<!-- Thanh danh mục -->
<section class="py-4" aria-label="Danh mục sản phẩm">
    <div class="page-container">
        <div class="product-categories-box">
            <div class="product-categories-list">
                <?php foreach ($categories as $category): ?>
                    <?php
                    $isActiveCategory = ($category['slug'] === $activeSlug);
                    require __DIR__ . '/../../components/cards/category_item.php';
                    ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Danh sách sản phẩm -->
<section class="py-5" aria-label="<?= htmlspecialchars($categoryHeading, ENT_QUOTES, 'UTF-8') ?>"
    data-load-more-section>
    <div class="page-container">
        <h1 class="text-center font-bold text-2xl md:text-3xl uppercase tracking-wide pb-6">
            <?= htmlspecialchars($categoryHeading, ENT_QUOTES, 'UTF-8') ?>
        </h1>

        <?php
        $gridCols = 'grid-cols-2 md:grid-cols-3 lg:grid-cols-4';
        require __DIR__ . '/../../components/cards/product_grid.php';
        ?>

        <?php if (!empty($remainingCount) && $remainingCount > 0): ?>
            <div data-load-more-wrap data-endpoint="<?= htmlspecialchars($loadMoreEndpoint, ENT_QUOTES, 'UTF-8') ?>"
                data-offset="<?= count($products) ?>" data-step="12" data-unit="sản phẩm">
                <?php
                $btnAllUrl = $loadMoreUrl;
                $btnAllLabel = 'Xem thêm ' . (int) $remainingCount . ' sản phẩm';
                require __DIR__ . '/../../components/ui/btn_view_all.php';
                ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Khối giới thiệu SEO danh mục -->
<section class="py-5" aria-label="Giới thiệu danh mục">
    <?php require __DIR__ . '/../../components/sections/seo_keywords_section.php'; ?>
</section>

<!-- Banner hệ thống cửa hàng -->
<section class="py-5" aria-label="Hệ thống cửa hàng">
    <?php require __DIR__ . '/../../components/sections/store_system_banner.php'; ?>
</section>