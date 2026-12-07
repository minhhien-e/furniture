<?php

require_once __DIR__ . '/../Services/SiteService.php';
require_once __DIR__ . '/../Services/CategoryService.php';

class BaseController
{
    protected SiteService $siteService;
    protected CategoryService $categoryService;

    public function __construct(SiteService $siteService, CategoryService $categoryService)
    {
        $this->siteService = $siteService;
        $this->categoryService = $categoryService;
    }

    protected function getCurrentPath(): string
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $cleanPath = rtrim(preg_replace('#^/index\.php#', '', $path), '/') ?: '/';

        return $cleanPath === '/home' ? '/' : $cleanPath;
    }

    protected function render(string $view, array $data = []): void
    {
        $site = $this->siteService->getSiteInfo();
        $currentPath = $this->getCurrentPath();
        $canonicalPath = $data['canonicalPath'] ?? $currentPath;
        $baseUrl = rtrim($site['website_url'], '/');

        $shared = [
            'site' => $site,
            'pageTitle' => $site['title'],
            'metaDescription' => $site['description'],
            'metaRobots' => 'index, follow',
            'canonicalUrl' => $baseUrl . ($canonicalPath === '/' ? '/' : '/' . ltrim($canonicalPath, '/')),
            'ogImage' => $baseUrl . $site['og_image'],
            'ogType' => 'website',
            'navItems' => $this->siteService->getNavItems($currentPath, $data['activeNav'] ?? null),
            'footerCategories' => array_map(
                fn($cat) => $cat->toArray(),
                $this->categoryService->getFooterCategories()
            ),
            'footerPolicies' => $this->siteService->getPolicies(),
            'socialLinks' => $this->siteService->getSocialLinks(),
            'pageStyles' => [],
            'pageScripts' => [],
        ];

        extract(array_merge($shared, $data), EXTR_SKIP);

        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        ob_start();
        require $viewFile;
        $pageContent = ob_get_clean();

        require __DIR__ . '/../../views/layouts/main.php';
    }
}
