<?php
$pageStyles[] = '/assets/css/pages/home.css';
$pageScripts[] = '/assets/js/infinite-slider.js';
$pageScripts[] = '/assets/js/collapsible.js';
?>
<h1 class="sr-only"><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></h1>

<section aria-label="Banner giới thiệu">
    <?php require __DIR__ . '/sections/hero_banner.php'; ?>
</section>

<section class="py-5" aria-label="Danh mục sản phẩm">
    <?php require __DIR__ . '/sections/categories.php'; ?>
</section>

<section id="product-sale" class="py-5" aria-label="Sản phẩm giảm giá sốc">
    <?php require __DIR__ . '/sections/sale_products.php'; ?>
</section>

<section class="py-5" aria-label="Sản phẩm nổi bật">
    <?php require __DIR__ . '/sections/featured_products.php'; ?>
</section>

<section class="py-5" aria-label="Sản phẩm theo danh mục">
    <?php
    $bannerCategory = $highlightCategory;
    $bannerPosition = 'left';
    require __DIR__ . '/sections/category_products.php';
    ?>
</section>

<section aria-label="Tại sao chọn Đồ Gỗ Lâm Thành Bình">
    <?php require __DIR__ . '/sections/why.php'; ?>
</section>

<section id="about" aria-label="Về chúng tôi">
    <?php require __DIR__ . '/sections/about.php'; ?>
</section>

<section class="py-5" aria-label="Khách hàng nói gì về chúng tôi">
    <?php require __DIR__ . '/../../components/sections/review_section.php'; ?>
</section>

<section class="py-5" aria-label="Đăng ký tư vấn">
    <?php require __DIR__ . '/../../components/sections/consult_form_section.php'; ?>
</section>

<section id="news" class="py-5" aria-label="Tin tức">
    <?php require __DIR__ . '/sections/news.php'; ?>
</section>

<section class="py-3" aria-label="Từ khóa tìm kiếm phổ biến">
    <?php require __DIR__ . '/../../components/sections/seo_keywords_section.php'; ?>
</section>

<section class="py-2" aria-label="Hệ thống cửa hàng">
    <?php require __DIR__ . '/../../components/sections/store_system_banner.php'; ?>
</section>
