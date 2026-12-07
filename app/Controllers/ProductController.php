<?php

require_once __DIR__ . '/../Core/BaseController.php';
require_once __DIR__ . '/../Services/ProductService.php';

class ProductController extends BaseController
{
    private const PAGE_SIZE = 12;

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
            return;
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
        $activeCategory = $categorySlug !== null ? $this->categoryService->findBySlug($categorySlug) : null;
        if ($categorySlug !== null && $activeCategory === null) {
            return;
        }

        $slug = $activeCategory ? $activeCategory->getSlug() : null;

        if (!empty($_GET['partial'])) {
            $page = $this->productService->paginate(
                $slug,
                (int) ($_GET['offset'] ?? 0),
                (int) ($_GET['limit'] ?? self::PAGE_SIZE)
            );
            $this->renderPartialBatch($page);
        }

        $limit = max(self::PAGE_SIZE, (int) ($_GET['limit'] ?? self::PAGE_SIZE));
        $page = $this->productService->paginate($slug, 0, $limit);
        $categoryName = $activeCategory ? $activeCategory->getName() : 'Sản phẩm';
        $basePath = $activeCategory ? '/danh-muc/' . $slug : '/san-pham';
        $seoSection = $this->buildSeoSection($activeCategory);

        $this->render('pages/product/index', [
            'pageTitle' => $categoryName . ' – Đồ Gỗ Lâm Thành Bình',
            'metaDescription' => $seoSection['intro'],
            'activeCategory' => $activeCategory ? $activeCategory->toArray() : null,
            'categoryHeading' => $categoryName,
            'categories' => array_map(fn($c) => $c->toArray(), $this->categoryService->getFooterCategories()),
            'products' => array_map(fn($p) => $p->toArray(), $page['items']),
            'remainingCount' => $page['remaining'],
            'loadMoreEndpoint' => $basePath,
            'loadMoreUrl' => $basePath . '?limit=' . ($limit + self::PAGE_SIZE),
            'seoSection' => $seoSection,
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
        $sameCategory = $this->productService->getByCategory($product->getCategorySlug(), null);
        $related = array_values(array_filter($sameCategory, fn($item) => $item->getId() !== $product->getId()));

        $productData = $product->toArray();
        $site = $this->siteService->getSiteInfo();

        $this->render('pages/product/detail', [
            'pageTitle' => $product->getName() . ' – Đồ Gỗ Lâm Thành Bình',
            'metaDescription' => $productData['short_descriptions'][0] ?? $site['description'],
            'ogType' => 'product',
            'ogImage' => rtrim($site['website_url'], '/') . $product->getImage(),
            'category' => $category ? $category->toArray() : null,
            'product' => $productData,
            'relatedProducts' => array_map(fn($item) => $item->toArray(), array_slice($related, 0, 4)),
        ]);
        exit;
    }

    private function renderPartialBatch(array $page): void
    {
        ob_start();
        foreach ($page['items'] as $item) {
            $product = $item->toArray();
            require __DIR__ . '/../../views/components/cards/product_card.php';
        }
        $html = ob_get_clean();

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'html' => $html,
            'loaded' => count($page['items']),
            'nextOffset' => $page['nextOffset'],
            'remaining' => $page['remaining'],
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function buildSeoSection(?Category $category): array
    {
        $nameLower = $category ? mb_strtolower($category->getName(), 'UTF-8') : null;

        return [
            'heading' => $nameLower
                ? "Đồ gỗ {$nameLower} đẹp, sang trọng và bền đẹp | Lâm Thành Bình"
                : 'Đồ gỗ nội thất cao cấp, bền đẹp theo thời gian | Lâm Thành Bình',
            'keywords' => [],
            'intro' => $nameLower
                ? "Khám phá các sản phẩm đồ gỗ {$nameLower} tại Lâm Thành Bình với thiết kế tinh tế, chất liệu gỗ tự nhiên chọn lọc và quy trình hoàn thiện tỉ mỉ. Danh mục đa dạng mẫu mã, kiểu dáng hài hòa giữa thẩm mỹ và công năng, mang lại không gian sống ấm cúng, sang trọng và bền đẹp theo thời gian."
                : 'Đồ Gỗ Lâm Thành Bình chuyên cung cấp các sản phẩm đồ gỗ nội thất với thiết kế tinh tế, chất liệu chọn lọc và quy trình hoàn thiện tỉ mỉ cho mọi không gian sống.',
            'button_label' => 'Xem thêm bài viết',
            'button_url' => '/tin-tuc',
        ];
    }
}
