<?php

require_once __DIR__ . '/../Repositories/SiteRepository.php';

class SiteService
{
    private SiteRepository $siteRepo;

    public function __construct(SiteRepository $siteRepo)
    {
        $this->siteRepo = $siteRepo;
    }

    public function getSiteInfo(): array
    {
        return $this->siteRepo->getSiteInfo();
    }

    public function getNavItems(string $currentPath = '/', ?string $activeKey = null): array
    {
        return $this->siteRepo->getNavItems($currentPath, $activeKey);
    }

    public function getPolicies(): array
    {
        return $this->siteRepo->getPolicies();
    }

    public function getSocialLinks(): array
    {
        return $this->siteRepo->getSocialLinks();
    }

    public function getAboutContent(): array
    {
        return $this->siteRepo->getAboutContent();
    }

    public function getSeoKeywordsSection(): array
    {
        return $this->siteRepo->getSeoKeywordsSection();
    }
}
