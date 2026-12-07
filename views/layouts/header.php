<div class="site-header">
    <!-- Thanh thông báo trên cùng -->
    <div class="header-topbar">
        <div class="page-container">
            <?= htmlspecialchars($site['topbar'], ENT_QUOTES, 'UTF-8') ?>
        </div>
    </div>

    <!-- Khối sticky: gồm thanh chính + thanh menu -->
    <div class="header-sticky" data-header>
        <!-- Thanh chính: Logo, Danh mục, Tìm kiếm, Hotline -->
        <div class="header-main">
            <div class="page-container header-main-inner">
                <a href="/" class="header-logo" aria-label="Trang chủ <?= htmlspecialchars($site['brand'], ENT_QUOTES, 'UTF-8') ?>">
                    <img src="/assets/images/logo.jpg" alt="<?= htmlspecialchars($site['brand'], ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($site['brand'], ENT_QUOTES, 'UTF-8') ?>"
                        width="76" height="76" fetchpriority="high" class="header-logo-img" />
                </a>

                <button type="button" class="header-category-btn">
                    <img src="/assets/images/icons/category_search.svg" alt="Mở danh mục sản phẩm" title="Mở danh mục sản phẩm" width="20" height="20"
                        class="w-5 h-5 shrink-0" />
                    <span>DANH MỤC SẢN PHẨM</span>
                </button>

                <form class="header-search" role="search" method="GET" action="/">
                    <input type="text" name="q" class="header-search-input" placeholder="Bạn cần tìm gì ..."
                        aria-label="Tìm kiếm sản phẩm" />
                    <button type="submit" class="header-search-btn" aria-label="Tìm kiếm">
                        <img src="/assets/images/icons/search.svg" alt="Tìm kiếm" title="Tìm kiếm" width="20" height="20" class="w-5 h-5" />
                    </button>
                </form>

                <?php require __DIR__ . '/../components/ui/header_hotline.php'; ?>

                <!-- Nút mở menu xổ xuống (chỉ hiện từ tablet trở xuống) -->
                <button type="button" class="header-toggle" data-header-toggle aria-expanded="false"
                    aria-controls="header-dropdown" aria-label="Mở menu">
                    <span class="header-toggle-bar"></span>
                    <span class="header-toggle-bar"></span>
                    <span class="header-toggle-bar"></span>
                </button>
            </div>
        </div>

        <!-- Thanh menu điều hướng (desktop) -->
        <nav class="header-nav" aria-label="Điều hướng chính">
            <div class="page-container">
                <ul class="header-nav-list">
                    <?php require __DIR__ . '/../components/ui/nav_items.php'; ?>
                </ul>
            </div>
        </nav>

        <!-- Menu xổ xuống (tablet / mobile): [Danh mục | Hotline] -> Menu -->
        <div id="header-dropdown" class="header-dropdown" data-header-dropdown>
            <div class="page-container header-dropdown-inner">
                <div class="header-dropdown-actions">
                    <button type="button" class="header-category-btn header-dropdown-category">
                        <img src="/assets/images/icons/category_search.svg" alt="Mở danh mục sản phẩm" title="Mở danh mục sản phẩm" width="20" height="20"
                            class="w-5 h-5 shrink-0" />
                        <span>DANH MỤC SẢN PHẨM</span>
                    </button>

                    <?php require __DIR__ . '/../components/ui/header_hotline.php'; ?>
                </div>

                <nav aria-label="Điều hướng di động">
                    <ul class="header-dropdown-list">
                        <?php require __DIR__ . '/../components/ui/nav_items.php'; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
