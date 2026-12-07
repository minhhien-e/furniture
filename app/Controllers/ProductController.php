<?php

require_once __DIR__ . '/../Core/BaseController.php';
require_once __DIR__ . '/../Services/ProductService.php';

class ProductController extends BaseController
{
    private ProductService $productService;

    public function __construct(
        SiteService $siteService,
        CategoryService $categoryService,
        ProductService $productService
    ) {
        parent::__construct($siteService, $categoryService);
        $this->productService = $productService;
    }

    public function handle(string $method, string $path): void
    {
        if ($method !== 'GET') {
            return;
        }

        if ($path === '/san-pham') {
            $this->index(null);
            exit;
        }

        if (preg_match('#^/san-pham/([a-z0-9-]+)$#', $path, $matches)) {
            $this->detail($matches[1]);
            return;
        }

        if (preg_match('#^/danh-muc/([a-z0-9-]+)$#', $path, $matches)) {
            $this->index($matches[1]);
        }
    }

    public function index(?string $categorySlug = null): void
    {
        $activeCategory = null;

        if ($categorySlug !== null) {
            $activeCategory = $this->categoryService->findBySlug($categorySlug);
            if ($activeCategory === null) {
                return;
            }
        }

        $allProducts = $activeCategory
            ? $this->productService->getByCategory($activeCategory->getSlug(), null)
            : $this->productService->getAll();

        $totalProducts = count($allProducts);

        // Chế độ tải thêm qua AJAX (?partial=1&offset=12&limit=12), tái sử dụng product_card.php
        if (!empty($_GET['partial'])) {
            $offset = max(0, (int) ($_GET['offset'] ?? 0));
            $step = max(1, min(48, (int) ($_GET['limit'] ?? 12)));
            $batch = array_slice($allProducts, $offset, $step);

            ob_start();
            foreach ($batch as $item) {
                $product = $item->toArray();
                require __DIR__ . '/../../views/components/cards/product_card.php';
            }
            $html = ob_get_clean();

            $nextOffset = $offset + count($batch);
            $remaining = max(0, $totalProducts - $nextOffset);

            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'html' => $html,
                'loaded' => count($batch),
                'nextOffset' => $nextOffset,
                'remaining' => $remaining,
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $limit = isset($_GET['limit']) ? max(12, (int) $_GET['limit']) : 12;
        $visibleProducts = array_slice($allProducts, 0, $limit);
        $remainingCount = max(0, $totalProducts - count($visibleProducts));

        $categoryName = $activeCategory ? $activeCategory->getName() : 'Sản phẩm';
        $currentBasePath = $activeCategory
            ? '/danh-muc/' . $activeCategory->getSlug()
            : '/san-pham';

        $breadcrumbs = [
            ['label' => 'Trang chủ', 'url' => '/'],
            ['label' => 'Sản phẩm', 'url' => $activeCategory ? '/san-pham' : null],
        ];
        if ($activeCategory) {
            $breadcrumbs[] = ['label' => $categoryName, 'url' => null];
        }

        $seoTitle = $activeCategory
            ? 'Đồ gỗ ' . mb_strtolower($categoryName, 'UTF-8') . ' đẹp, sang trọng và bền đẹp | Lâm Thành Bình'
            : 'Đồ gỗ nội thất cao cấp, bền đẹp theo thời gian | Lâm Thành Bình';

        $seoIntro = $activeCategory
            ? 'Khám phá các sản phẩm đồ gỗ ' . mb_strtolower($categoryName, 'UTF-8') . ' tại Lâm Thành Bình với thiết kế tinh tế, chất liệu gỗ tự nhiên chọn lọc và quy trình hoàn thiện tỉ mỉ. Danh mục đa dạng mẫu mã, kiểu dáng hài hòa giữa thẩm mỹ và công năng, mang lại không gian sống ấm cúng, sang trọng và bền đẹp theo thời gian.'
            : 'Đồ Gỗ Lâm Thành Bình chuyên cung cấp các sản phẩm đồ gỗ nội thất với thiết kế tinh tế, chất liệu chọn lọc và quy trình hoàn thiện tỉ mỉ cho mọi không gian sống.';

        $this->render('pages/product/index', [
            'pageTitle' => $categoryName . ' – Đồ Gỗ Lâm Thành Bình',
            'metaDescription' => $seoIntro,
            'breadcrumbs' => $breadcrumbs,
            'activeCategory' => $activeCategory ? $activeCategory->toArray() : null,
            'categoryHeading' => $categoryName,
            'categories' => array_map(fn($c) => $c->toArray(), $this->categoryService->getFooterCategories()),
            'products' => array_map(fn($p) => $p->toArray(), $visibleProducts),
            'remainingCount' => $remainingCount,
            'loadMoreEndpoint' => $currentBasePath,
            'loadMoreUrl' => $currentBasePath . '?limit=' . ($limit + 12),
            'seoSection' => [
                'heading' => $seoTitle,
                'keywords' => [],
                'intro' => $seoIntro,
                'button_label' => 'Xem thêm bài viết',
                'button_url' => '/tin-tuc',
            ],
        ]);
        exit;
    }

    public function detail(string $slug): void
    {
        $product = $this->productService->findBySlug($slug);
        if ($product === null) {
            return;
        }

        $category = $this->categoryService->findBySlug($product->getCategorySlug());
        $breadcrumbs = [
            ['label' => 'Trang chủ', 'url' => '/'],
            ['label' => 'Sản phẩm', 'url' => '/san-pham'],
        ];
        if ($category !== null) {
            $breadcrumbs[] = [
                'label' => $category->getName(),
                'url' => '/danh-muc/' . $category->getSlug(),
            ];
        }
        $breadcrumbs[] = ['label' => $product->getName(), 'url' => null];

        $sameCategory = $this->productService->getByCategory($product->getCategorySlug(), null);
        $related = array_values(array_filter(
            $sameCategory,
            fn($item) => $item->getId() !== $product->getId()
        ));
        $relatedProducts = array_map(fn($item) => $item->toArray(), array_slice($related, 0, 4));

        $productData = $product->toArray();
        $site = $this->siteService->getSiteInfo();
        $baseUrl = rtrim($site['website_url'], '/');
        $metaDesc = $productData['short_descriptions'][0] ?? $site['description'];

        $this->render('pages/product/detail', [
            'pageTitle' => $product->getName() . ' – Đồ Gỗ Lâm Thành Bình',
            'metaDescription' => $metaDesc,
            'ogType' => 'product',
            'ogImage' => $baseUrl . $product->getImage(),
            'breadcrumbs' => $breadcrumbs,
            'product' => $productData,
            'relatedProducts' => $relatedProducts,
        ]);
        exit;
    }
}
