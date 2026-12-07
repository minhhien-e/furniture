<?php
$visibleReviews = $reviews ?? [];
?>
<div class="review-section py-14 md:py-20">
    <div class="page-container">
        <?php
        $sectionSubtitle = $reviewSectionSubtitle ?? 'Furniture';
        $sectionTitle = $reviewSectionTitle ?? 'KHÁCH HÀNG NÓI GÌ VỀ CHÚNG TÔI';
        require __DIR__ . '/../ui/section_heading.php';
        ?>

        <div class="relative mt-4 flex items-center gap-4 md:gap-6" data-infinite-slider
            data-per-view='{"0":1,"768":2}' data-gap="24">
            <?php
            $navDirection = 'prev';
            $navVariant = 'white';
            $navClass = 'hidden sm:inline-flex';
            $navLabel = 'Đánh giá trước';
            require __DIR__ . '/../ui/slider_nav_btn.php';
            ?>

            <div class="infinite-slider-viewport flex-1 min-w-0" data-slider-viewport>
                <div class="infinite-slider-track" data-slider-track>
                    <?php foreach ($visibleReviews as $review): ?>
                        <?php require __DIR__ . '/../cards/review_card.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php
            $navDirection = 'next';
            $navVariant = 'white';
            $navClass = 'hidden sm:inline-flex';
            $navLabel = 'Đánh giá tiếp theo';
            require __DIR__ . '/../ui/slider_nav_btn.php';
            ?>
        </div>
    </div>
</div>
