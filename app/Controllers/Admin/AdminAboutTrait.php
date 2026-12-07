<?php

trait AdminAboutTrait
{
    private function handleAboutRoutes(string $method, string $path): void
    {
        if ($path === '/admin/about' && $method === 'GET') {
            $this->aboutIndex();
        }
        if ($path === '/admin/about/save' && $method === 'POST') {
            $this->aboutSave();
        }
    }

    private function aboutIndex(): void
    {
        $this->renderAdmin('about/index', [
            'adminTitle' => 'Quản lý trang Giới thiệu',
            'activeMenu' => 'about',
            'aboutStatistics' => $this->siteService->getAboutStatistics(),
            'aboutVision' => $this->siteService->getAboutVision(),
            'aboutValues' => $this->siteService->getAboutValues(),
            'aboutHistory' => $this->siteService->getAboutHistory(),
        ]);
    }

    private function aboutSave(): void
    {
        try {
            $section = (string) ($_POST['section'] ?? '');

            if ($section === 'about-statistics') {
                $current = $this->siteService->getAboutStatistics();
                $values = $_POST['stat_value'] ?? [];
                $labels = $_POST['stat_label'] ?? [];
                $items = [];
                foreach ($values as $idx => $val) {
                    $val = trim((string) $val);
                    $lbl = trim((string) ($labels[$idx] ?? ''));
                    if ($val !== '' || $lbl !== '') {
                        $items[] = ['value' => $val, 'label' => $lbl];
                    }
                }

                $image = $current['image'] ?? '/assets/images/conso.jpg';
                if (!empty($_FILES['stats_image']['name'])) {
                    $uploaded = ImageUploader::upload($_FILES['stats_image'], 'about');
                    if ($uploaded) {
                        ImageUploader::delete($current['image'] ?? null);
                        $image = $uploaded;
                    }
                }

                $this->siteService->saveSetting('about-statistics', [
                    'heading' => trim((string) ($_POST['heading'] ?? $current['heading'])),
                    'subtitle' => trim((string) ($_POST['subtitle'] ?? $current['subtitle'])),
                    'image' => $image,
                    'items' => !empty($items) ? $items : $current['items'],
                ]);
            } elseif ($section === 'about-vision') {
                $current = $this->siteService->getAboutVision();
                $bgImage = $current['background_image'] ?? '/assets/images/background_tamnhin.jpg';
                if (!empty($_FILES['vision_bg']['name'])) {
                    $uploaded = ImageUploader::upload($_FILES['vision_bg'], 'about');
                    if ($uploaded) {
                        ImageUploader::delete($current['background_image'] ?? null);
                        $bgImage = $uploaded;
                    }
                }

                $this->siteService->saveSetting('about-vision', [
                    'vision' => [
                        'title' => trim((string) ($_POST['vision_title'] ?? $current['vision']['title'])),
                        'description' => trim((string) ($_POST['vision_description'] ?? $current['vision']['description'])),
                    ],
                    'mission' => [
                        'title' => trim((string) ($_POST['mission_title'] ?? $current['mission']['title'])),
                        'description' => trim((string) ($_POST['mission_description'] ?? $current['mission']['description'])),
                    ],
                    'background_image' => $bgImage,
                    'curtain_image' => $current['curtain_image'] ?? '/assets/images/tamnhin.jpg',
                ]);
            } elseif ($section === 'about-values') {
                $current = $this->siteService->getAboutValues();
                $titles = $_POST['value_title'] ?? [];
                $descs = $_POST['value_description'] ?? [];
                $icons = $_POST['value_icon'] ?? [];
                $items = [];
                foreach ($titles as $idx => $title) {
                    $title = trim((string) $title);
                    if ($title !== '') {
                        $items[] = [
                            'icon' => trim((string) ($icons[$idx] ?? '/assets/images/icons/check.svg')),
                            'title' => $title,
                            'description' => trim((string) ($descs[$idx] ?? '')),
                        ];
                    }
                }

                $this->siteService->saveSetting('about-values', [
                    'subtitle' => trim((string) ($_POST['subtitle'] ?? $current['subtitle'])),
                    'title' => trim((string) ($_POST['title'] ?? $current['title'])),
                    'image' => $current['image'] ?? '/assets/images/cotloi.jpg',
                    'items' => !empty($items) ? $items : $current['items'],
                ]);
            } elseif ($section === 'about-history') {
                $current = $this->siteService->getAboutHistory();
                $years = $_POST['history_year'] ?? [];
                $titles = $_POST['history_title'] ?? [];
                $descs = $_POST['history_description'] ?? [];
                $images = $_POST['history_image'] ?? [];
                $milestones = [];
                foreach ($years as $idx => $year) {
                    $year = trim((string) $year);
                    if ($year !== '') {
                        $milestones[] = [
                            'year' => $year,
                            'title' => trim((string) ($titles[$idx] ?? '')),
                            'description' => trim((string) ($descs[$idx] ?? '')),
                            'image' => trim((string) ($images[$idx] ?? '/assets/images/about-1.jpg')),
                        ];
                    }
                }

                $this->siteService->saveSetting('about-history', [
                    'milestones' => !empty($milestones) ? $milestones : $current['milestones'],
                ]);
            }

            $this->redirect('/admin/about?msg=' . urlencode('Đã lưu nội dung trang Giới thiệu.'));
        } catch (Throwable $e) {
            $this->redirect('/admin/about?err=' . urlencode($e->getMessage()));
        }
    }
}
