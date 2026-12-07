<?php

require_once __DIR__ . '/../Core/BaseController.php';
require_once __DIR__ . '/../Services/WhyService.php';
require_once __DIR__ . '/../Services/ReviewService.php';

class AboutController extends BaseController
{
    private WhyService $whyService;
    private ReviewService $reviewService;

    public function __construct(
        SiteService $siteService,
        CategoryService $categoryService,
        WhyService $whyService,
        ReviewService $reviewService
    ) {
        parent::__construct($siteService, $categoryService);
        $this->whyService = $whyService;
        $this->reviewService = $reviewService;
    }

    public function handle(string $method, string $path): void
    {
        if ($method !== 'GET') {
            return;
        }

        if ($path === '/gioi-thieu') {
            $this->index();
            exit;
        }
    }

    public function index(): void
    {
        $about = $this->siteService->getAboutContent();
        $this->render('pages/about/index', [
            'pageTitle' => 'Giới thiệu – Đồ Gỗ Lâm Thành Bình',
            'metaDescription' => 'Tìm hiểu câu chuyện thương hiệu, tầm nhìn, sứ mệnh, giá trị cốt lõi và hành trình hơn 20 năm chế tác nội thất gỗ tự nhiên của Đồ Gỗ Lâm Thành Bình.',
            'breadcrumbs' => [
                ['label' => 'Trang chủ', 'url' => '/'],
                ['label' => 'Giới thiệu', 'url' => null],
            ],
            'about' => $about,
            'aboutExtraStory' => $about['extra_story'] ?? '',
            'aboutStatistics' => $this->siteService->getAboutStatistics(),
            'aboutVision' => $this->siteService->getAboutVision(),
            'aboutValues' => $this->siteService->getAboutValues(),
            'aboutHistory' => $this->siteService->getAboutHistory(),
            'whyItems' => array_map(fn($w) => $w->toArray(), $this->whyService->getAll()),
            'reviews' => array_map(fn($r) => $r->toArray(), $this->reviewService->getAll()),
        ]);
    }
}
