<?php
$pageStyles[] = '/assets/css/pages/about.css';
$pageScripts[] = '/assets/js/about-history.js';
$pageScripts[] = '/assets/js/collapsible.js';
?>

<!-- Banner đầu trang Giới thiệu -->
<section aria-label="Giới thiệu Đồ Gỗ Lâm Thành Bình">
    <div class="about-hero">
        <div class="page-container py-12">
            <h1 class="about-hero-title">
                <span class="block">
                    <span class="font-bold">Kiến tạo</span>
                </span>
                <span class="block">
                    <span class="about-hero-sub">không gian</span>
                    <span class="font-bold">sống đầy</span>
                </span>
                <span class="block">
                    <span class="about-hero-sub">cảm hứng</span>
                </span>
            </h1>
        </div>
    </div>
</section>

<?php
$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => '/'],
    ['label' => 'Giới thiệu', 'url' => null],
];
require __DIR__ . '/../../components/ui/breadcrumb.php';
?>

<section aria-label="Về chúng tôi">
    <?php
    $showAboutButton = false;
    require __DIR__ . '/../home/sections/about.php';
    unset($showAboutButton);
    ?>

    <?php if (!empty($aboutExtraStory)): ?>
        <div class="page-container pb-10" data-collapsible>
            <div class="collapsible-content is-collapsed text-center max-w-4xl mx-auto" data-collapsible-body
                style="--collapsible-height: 72px; --collapsible-fade-height: 52px;">
                <p class="text-sm text-gray-600 leading-relaxed">
                    <?= htmlspecialchars($aboutExtraStory, ENT_QUOTES, 'UTF-8') ?>
                </p>
                <div class="collapsible-fade" aria-hidden="true"></div>
            </div>

            <div class="mt-3 flex justify-center">
                <button type="button" data-collapsible-toggle data-expand-label="Xem thêm" data-collapse-label="Thu gọn"
                    class="text-sm font-medium text-primary link-hover inline-flex items-center gap-1.5">
                    Xem thêm
                </button>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- Phần 1: Những con số ấn tượng -->
<section aria-label="Những con số ấn tượng">
    <?php require __DIR__ . '/../../components/sections/about_stats_section.php'; ?>
</section>

<!-- Phần 2: Tầm nhìn & Sứ mệnh -->
<section aria-label="Tầm nhìn và sứ mệnh">
    <?php require __DIR__ . '/../../components/sections/about_vision_section.php'; ?>
</section>

<!-- Phần 3: Giá trị cốt lõi -->
<section aria-label="Giá trị cốt lõi">
    <?php require __DIR__ . '/../../components/sections/about_values_section.php'; ?>
</section>

<!-- Phần Tại sao chọn Đồ Gỗ Lâm Thành Bình -->
<section aria-label="Tại sao chọn Đồ Gỗ Lâm Thành Bình">
    <?php require __DIR__ . '/../home/sections/why.php'; ?>
</section>

<!-- Phần Lịch sử hình thành -->
<section aria-label="Lịch sử hình thành">
    <?php require __DIR__ . '/sections/history.php'; ?>
</section>

<!-- Phần Đánh giá khách hàng  -->
<section class="py-5" aria-label="Khách hàng nói gì về chúng tôi">
    <?php require __DIR__ . '/../../components/sections/review_section.php'; ?>
</section>

<!-- Banner Hệ thống cửa hàng -->
<section class="py-5" aria-label="Hệ thống cửa hàng">
    <?php require __DIR__ . '/../../components/sections/store_system_banner.php'; ?>
</section>
