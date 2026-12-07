<?php
$featuredNews = $newsList[0] ?? null;
$otherNews = array_slice($newsList ?? [], 1, 4);
?>
<div class="page-container">
    <?php
    $sectionSubtitle = 'Furniture';
    $sectionTitle = 'TIN TỨC';
    require __DIR__ . '/../../../components/ui/section_heading.php';
    ?>

    <!-- Phần 1: Cột trái bài viết active (dạng cột) + Cột phải danh sách bài viết deactive (dạng dòng) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
        <?php if ($featuredNews): ?>
            <div class="lg:col-span-6">
                <?php
                $news = $featuredNews;
                $isActive = true;
                require __DIR__ . '/../../../components/cards/news_card.php';
                ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($otherNews)): ?>
            <div class="lg:col-span-6 flex flex-col gap-5">
                <?php foreach ($otherNews as $news): ?>
                    <?php
                    $isActive = false;
                    require __DIR__ . '/../../../components/cards/news_card.php';
                    ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Phần 2: Nút xem tất cả bài viết căn giữa -->
    <?php
    $btnAllUrl = '/tin-tuc';
    $btnAllLabel = 'Xem tất cả bài viết';
    require __DIR__ . '/../../../components/ui/btn_view_all.php';
    ?>
</div>
