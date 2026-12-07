<div class="page-container">
    <?php
    $sectionSubtitle = 'Furniture';
    $sectionTitle = $bannerCategory['name'] ?? 'Phòng khách';
    require __DIR__ . '/../../../components/ui/section_heading.php';

    $products = $categoryProducts;
    $gridCols = 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3';
    $isRightBanner = ($bannerPosition ?? 'left') === 'right';
    ?>

    <!-- Phần trên: Banner + lưới sản phẩm (giữ layout ngang trên mọi màn hình: Mobile 1 cột 2 sp, Tablet 2 cột 4 sp, Desktop 3 cột 6 sp) -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 items-stretch">
        <?php if (!$isRightBanner): ?>
            <?php require __DIR__ . '/../../../components/cards/category_banner.php'; ?>
        <?php endif; ?>

        <div class="category-products-grid col-span-1 sm:col-span-2 lg:col-span-3">
            <?php require __DIR__ . '/../../../components/cards/product_grid.php'; ?>
        </div>

        <?php if ($isRightBanner): ?>
            <?php require __DIR__ . '/../../../components/cards/category_banner.php'; ?>
        <?php endif; ?>
    </div>

    <!-- Phần dưới: Nút xem tất cả căn giữa (tái sử dụng component btn_view_all) -->
    <?php
    $btnAllUrl = '/danh-muc/' . $bannerCategory['slug'];
    $btnAllLabel = 'Xem tất cả sản phẩm';
    require __DIR__ . '/../../../components/ui/btn_view_all.php';
    ?>
</div>