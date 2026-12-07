<?php

require_once __DIR__ . '/../Core/BaseController.php';
require_once __DIR__ . '/../Services/ProductService.php';
require_once __DIR__ . '/../Services/WhyService.php';
require_once __DIR__ . '/../Services/ReviewService.php';
require_once __DIR__ . '/../Services/NewsService.php';

class HomeController extends BaseController
{
    private ProductService $productService;
    private WhyService $whyService;
    private ReviewService $reviewService;
    private NewsService $newsService;

    public function __construct(
        SiteService $siteService,
        CategoryService $categoryService,
        ProductService $productService,
        WhyService $whyService,
        ReviewService $reviewService,
        NewsService $newsService
    ) {
        parent::__construct($siteService, $categoryService);
        $this->productService = $productService;
        $this->whyService = $whyService;
        $this->reviewService = $reviewService;
        $this->newsService = $newsService;
    }

    public function handle(string $method, string $path): void
    {
        if ($method !== 'GET') {
            return;
        }

        if ($path === '/' || $path === '/home') {
            $this->index();
            exit;
        }
    }

    public function index(): void
    {
        $highlightCategory = $this->categoryService->findBySlug('phong-khach');
        $categorySlug = $highlightCategory ? $highlightCategory->getSlug() : 'phong-khach';

        $this->render('pages/home/index', [
            'categories' => array_map(fn($c) => $c->toArray(), $this->categoryService->getAll()),
            'saleProducts' => array_map(fn($p) => $p->toArray(), $this->productService->getSaleProducts(8)),
            'featuredProducts' => array_map(fn($p) => $p->toArray(), $this->productService->getFeaturedProducts(8)),
            'highlightCategory' => $highlightCategory ? $highlightCategory->toArray() : null,
            'categoryProducts' => array_map(fn($p) => $p->toArray(), $this->productService->getByCategory($categorySlug, 6)),
            'whyItems' => array_map(fn($w) => $w->toArray(), $this->whyService->getAll()),
            'reviews' => array_map(fn($r) => $r->toArray(), $this->reviewService->getAll()),
            'newsList' => array_map(fn($n) => $n->toArray(), $this->newsService->getAll()),
            'about' => $this->siteService->getAboutContent(),
            'seoSection' => $this->siteService->getSeoKeywordsSection(),
        ]);
    }
}
