<?php

require_once __DIR__ . '/../Services/SiteService.php';
require_once __DIR__ . '/../Services/CategoryService.php';
require_once __DIR__ . '/../Services/ProductService.php';
require_once __DIR__ . '/../Services/NewsService.php';
require_once __DIR__ . '/../Services/ReviewService.php';
require_once __DIR__ . '/../Helpers/ImageUploader.php';
require_once __DIR__ . '/Admin/AdminHelpersTrait.php';
require_once __DIR__ . '/Admin/AdminCategoryTrait.php';
require_once __DIR__ . '/Admin/AdminProductTrait.php';
require_once __DIR__ . '/Admin/AdminNewsTrait.php';
require_once __DIR__ . '/Admin/AdminReviewTrait.php';
require_once __DIR__ . '/Admin/AdminSettingsTrait.php';
require_once __DIR__ . '/Admin/AdminAboutTrait.php';

class AdminController
{
    use AdminHelpersTrait;
    use AdminCategoryTrait;
    use AdminProductTrait;
    use AdminNewsTrait;
    use AdminReviewTrait;
    use AdminSettingsTrait;
    use AdminAboutTrait;

    private SiteService $siteService;
    private CategoryService $categoryService;
    private ProductService $productService;
    private NewsService $newsService;
    private ReviewService $reviewService;

    public function __construct(
        SiteService $siteService,
        CategoryService $categoryService,
        ProductService $productService,
        NewsService $newsService,
        ReviewService $reviewService
    ) {
        $this->siteService = $siteService;
        $this->categoryService = $categoryService;
        $this->productService = $productService;
        $this->newsService = $newsService;
        $this->reviewService = $reviewService;
    }

    public function handle(string $method, string $path): void
    {
        if (!str_starts_with($path, '/admin')) {
            return;
        }

        if ($path === '/admin' && $method === 'GET') {
            $this->redirect('/admin/products');
        }

        $this->handleCategoryRoutes($method, $path);
        $this->handleProductRoutes($method, $path);
        $this->handleNewsRoutes($method, $path);
        $this->handleReviewRoutes($method, $path);
        $this->handleSettingsRoutes($method, $path);
        $this->handleAboutRoutes($method, $path);
    }
}
