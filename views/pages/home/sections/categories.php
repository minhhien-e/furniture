<div class="home-categories-container">
    <div class="page-container">
        <div class="relative home-categories-slider" data-infinite-slider>
            <?php
            $navDirection = 'prev';
            $navVariant = 'gold';
            $navClass = 'slider-nav-prev';
            $navLabel = 'Danh mục trước';
            require __DIR__ . '/../../../components/ui/slider_nav_btn.php';
            ?>

            <div class="infinite-slider-viewport" data-slider-viewport>
                <div class="infinite-slider-track" data-slider-track>
                    <?php foreach ($categories as $category): ?>
                        <?php require __DIR__ . '/../../../components/cards/category_item.php'; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php
            $navDirection = 'next';
            $navVariant = 'gold';
            $navClass = 'slider-nav-next';
            $navLabel = 'Danh mục tiếp theo';
            require __DIR__ . '/../../../components/ui/slider_nav_btn.php';
            ?>
        </div>
    </div>
</div>
