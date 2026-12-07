<div class="sale-section">
    <div class="sale-title">
        <h2 class="text-white font-bold text-xl sm:text-2xl md:text-3xl leading-none tracking-wide uppercase">
            GIẢM GIÁ SỐC
        </h2>
    </div>

    <div class="sale-body">
        <div class="page-container">
            <div class="relative" data-infinite-slider data-per-view='{"0":1,"640":2,"1024":4}' data-gap="16">
                <?php
                $navDirection = 'prev';
                $navVariant = 'gold';
                $navClass = 'slider-nav-prev';
                $navLabel = 'Sản phẩm giảm giá trước';
                require __DIR__ . '/../../../components/ui/slider_nav_btn.php';

                $products = $saleProducts;
                $asSlider = true;
                require __DIR__ . '/../../../components/cards/product_grid.php';

                $navDirection = 'next';
                $navVariant = 'gold';
                $navClass = 'slider-nav-next';
                $navLabel = 'Sản phẩm giảm giá tiếp theo';
                require __DIR__ . '/../../../components/ui/slider_nav_btn.php';
                ?>
            </div>
        </div>
    </div>
</div>
