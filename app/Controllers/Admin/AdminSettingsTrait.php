<?php

/**
 * Trait quản lý Cài đặt giao diện & nội dung dùng chung (/admin/settings):
 * Thông tin liên hệ, Về chúng tôi, Khối từ khóa SEO.
 */
trait AdminSettingsTrait
{
    private function handleSettingsRoutes(string $method, string $path): void
    {
        if ($path === '/admin/settings' && $method === 'GET') {
            $this->settingsIndex();
        }
        if ($path === '/admin/settings/save' && $method === 'POST') {
            $this->settingsSave();
        }
    }

    private function settingsIndex(): void
    {
        $this->renderAdmin('settings/index', [
            'adminTitle' => 'Cài đặt website & Nội dung chung',
            'activeMenu' => 'settings',
            'siteInfo' => $this->siteService->getSiteInfo(),
            'aboutContent' => $this->siteService->getAboutContent(),
            'seoSection' => $this->siteService->getSeoKeywordsSection(),
        ]);
    }

    private function settingsSave(): void
    {
        try {
            $section = (string) ($_POST['section'] ?? 'site_info');

            if ($section === 'site_info') {
                $current = $this->siteService->getSiteInfo();
                $this->siteService->saveSetting('site', array_merge($current, [
                    'brand' => trim((string) ($_POST['brand'] ?? $current['brand'])),
                    'title' => trim((string) ($_POST['title'] ?? $current['title'])),
                    'description' => trim((string) ($_POST['description'] ?? $current['description'])),
                    'topbar' => trim((string) ($_POST['topbar'] ?? $current['topbar'])),
                    'hotline_display' => trim((string) ($_POST['hotline_display'] ?? $current['hotline_display'])),
                    'hotline_tel' => preg_replace('/\D+/', '', (string) ($_POST['hotline_tel'] ?? $current['hotline_tel'])),
                    'address' => trim((string) ($_POST['address'] ?? $current['address'])),
                    'email' => trim((string) ($_POST['email'] ?? $current['email'])),
                    'website' => trim((string) ($_POST['website'] ?? $current['website'])),
                    'website_url' => trim((string) ($_POST['website_url'] ?? $current['website_url'])),
                    'copyright_year' => trim((string) ($_POST['copyright_year'] ?? $current['copyright_year'])),
                ]));
            } elseif ($section === 'about_content') {
                $current = $this->siteService->getAboutContent();
                $image = $current['image'] ?? '/assets/images/about-1.png';
                if (!empty($_FILES['about_image']['name'])) {
                    $uploaded = ImageUploader::upload($_FILES['about_image'], 'site');
                    if ($uploaded) {
                        ImageUploader::delete($current['image'] ?? null);
                        $image = $uploaded;
                    }
                }
                $paragraphsRaw = trim((string) ($_POST['paragraphs'] ?? ''));
                $paragraphs = $paragraphsRaw !== ''
                    ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $paragraphsRaw))))
                    : ($current['paragraphs'] ?? []);

                $this->siteService->saveSetting('about', array_merge($current, [
                    'eyebrow' => trim((string) ($_POST['eyebrow'] ?? $current['eyebrow'])),
                    'heading' => trim((string) ($_POST['heading'] ?? $current['heading'])),
                    'button_label' => trim((string) ($_POST['button_label'] ?? $current['button_label'])),
                    'image' => $image,
                    'paragraphs' => $paragraphs,
                ]));
            } elseif ($section === 'seo_keywords') {
                $current = $this->siteService->getSeoKeywordsSection();
                $kwRaw = trim((string) ($_POST['keywords'] ?? ''));
                $keywords = $kwRaw !== ''
                    ? array_values(array_filter(array_map('trim', explode(',', $kwRaw))))
                    : [];

                $this->siteService->saveSetting('seo', array_merge($current, [
                    'heading' => trim((string) ($_POST['heading'] ?? $current['heading'])),
                    'keywords' => $keywords,
                    'intro' => trim((string) ($_POST['intro'] ?? $current['intro'])),
                    'button_label' => trim((string) ($_POST['button_label'] ?? $current['button_label'])),
                ]));
            }

            $this->redirect('/admin/settings?msg=' . urlencode('Đã lưu cài đặt thành công.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/settings?err=' . urlencode($e->getMessage()));
        }
    }
}
