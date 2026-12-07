<div class="page-container">
    <?php
    $sectionSubtitle = 'Furniture';
    $sectionTitle = 'Sản phẩm nổi bật';
    require __DIR__ . '/../../../components/ui/section_heading.php';

    $products = $featuredProducts;
    $gridCols = 'grid-cols-2 lg:grid-cols-4';
    ?>
    <div class="featured-products-grid">
        <?php require __DIR__ . '/../../../components/cards/product_grid.php'; ?>
    </div>
</div>
