<?php
$escape = static fn(string $value): string =>
    htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$labels = [
    'brand' => 'Tên thương hiệu',
    'title' => 'Tiêu đề',
    'description' => 'Mô tả',
    'og_image' => 'Ảnh chia sẻ',
    'favicon' => 'Biểu tượng website',
    'topbar' => 'Thông điệp đầu trang',
    'hotline_display' => 'Hotline hiển thị',
    'hotline_tel' => 'Số hotline',
    'address' => 'Địa chỉ',
    'email' => 'Email',
    'website' => 'Tên miền hiển thị',
    'website_url' => 'URL website',
    'copyright_year' => 'Năm bản quyền',
    'label' => 'Nhãn',
    'url' => 'Liên kết',
    'icon' => 'Đường dẫn biểu tượng',
    'eyebrow' => 'Tiêu đề phụ',
    'heading' => 'Tiêu đề chính',
    'watermark' => 'Chữ trang trí',
    'image' => 'Đường dẫn ảnh',
    'decor_image' => 'Ảnh trang trí',
    'button_label' => 'Nhãn nút',
    'paragraphs' => 'Các đoạn giới thiệu',
    'extra_story' => 'Đoạn giới thiệu mở rộng',
    'subtitle' => 'Tiêu đề phụ',
    'items' => 'Nội dung',
    'value' => 'Giá trị',
    'vision' => 'Tầm nhìn',
    'mission' => 'Sứ mệnh',
    'background_image' => 'Ảnh phòng khách',
    'curtain_image' => 'Ảnh rèm',
    'milestones' => 'Các mốc lịch sử',
    'year' => 'Năm',
    'keywords' => 'Từ khóa',
    'intro' => 'Đoạn giới thiệu',
    'button_url' => 'Liên kết của nút',
];

$sectionGroups = [
    'Nội dung website' => ['site', 'navigation', 'policies', 'social', 'seo'],
    'Trang Giới thiệu' => [
        'about',
        'about-statistics',
        'about-vision',
        'about-values',
        'about-history',
    ],
];

$sectionDescriptions = [
    'site' => 'Thông tin thương hiệu, liên hệ và thông tin cơ bản của website.',
    'navigation' => 'Cấu hình các mục hiển thị trên menu chính.',
    'policies' => 'Quản lý các liên kết chính sách ở chân trang.',
    'social' => 'Cập nhật các kênh mạng xã hội của thương hiệu.',
    'seo' => 'Cập nhật nội dung và từ khóa hỗ trợ tìm kiếm.',
    'about' => 'Nội dung giới thiệu và câu chuyện thương hiệu.',
    'about-statistics' => 'Các số liệu nổi bật hiển thị trên trang Giới thiệu.',
    'about-vision' => 'Nội dung tầm nhìn, sứ mệnh và hình ảnh minh họa.',
    'about-values' => 'Các giá trị cốt lõi của thương hiệu.',
    'about-history' => 'Các mốc lịch sử hình thành và phát triển.',
];

?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quản trị nội dung</title>
    <link rel="stylesheet" href="/assets/css/pages/admin.css">
</head>
<body>
    <header class="admin-header">
        <a class="admin-brand" href="/admin">
            <span class="admin-brand-mark">LTB</span>
            <span>Quản trị nội dung</span>
        </a>

        <div class="admin-actions">
            <span class="admin-status"><i></i> Đang hoạt động</span>
            <a class="admin-view-site" href="/">Xem website ↗</a>
        </div>
    </header>

    <div class="admin-layout">
        <aside class="admin-sidebar">
            <div class="admin-sidebar-title">Bảng điều khiển</div>

            <nav aria-label="Các mục quản trị">
                <a
                    class="admin-nav-home"
                    href="/admin"
                    <?= !isset($section) ? 'aria-current="page"' : '' ?>
                >
                    <span aria-hidden="true">⌂</span>
                    Tổng quan
                </a>

                <?php foreach ($sectionGroups as $groupLabel => $groupSections): ?>
                    <div class="admin-nav-group"><?= $escape($groupLabel) ?></div>

                    <?php foreach ($groupSections as $key): ?>
                        <a
                            href="/admin/<?= $escape($key) ?>"
                            <?= isset($section) && $section === $key ? 'aria-current="page"' : '' ?>
                        >
                            <span class="admin-nav-dot" aria-hidden="true"></span>
                            <?= $escape($sections[$key][0]) ?>
                        </a>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </nav>
        </aside>

        <main>
            <?php if (!isset($section)): ?>
                <div class="admin-page-heading">
                    <div>
                        <p class="admin-eyebrow">WORKSPACE</p>
                        <h1>Xin chào, quản trị viên</h1>
                        <p class="admin-lead">Quản lý nội dung website từ một nơi.</p>
                    </div>
                    <a class="button button-primary" href="/admin/site">
                        Chỉnh sửa thông tin
                    </a>
                </div>

                <section class="admin-summary-grid" aria-label="Tổng quan quản trị">
                    <article class="summary-card">
                        <span class="summary-icon">✦</span>
                        <div>
                            <strong><?= count($sections) ?></strong>
                            <span>Nhóm nội dung</span>
                        </div>
                    </article>

                    <article class="summary-card">
                        <span class="summary-icon">↗</span>
                        <div>
                            <strong>Đang hoạt động</strong>
                            <span>Trạng thái website</span>
                        </div>
                    </article>

                    <article class="summary-card">
                        <span class="summary-icon">✓</span>
                        <div>
                            <strong>Sẵn sàng</strong>
                            <span>Trung tâm quản trị</span>
                        </div>
                    </article>
                </section>

                <section class="admin-section-grid" aria-label="Nhóm nội dung">
                    <?php foreach ($sectionGroups as $groupLabel => $groupSections): ?>
                        <article class="admin-section-card">
                            <div class="admin-card-heading">
                                <div>
                                    <p class="admin-eyebrow">QUẢN LÝ</p>
                                    <h2><?= $escape($groupLabel) ?></h2>
                                </div>
                                <span class="admin-card-count"><?= count($groupSections) ?></span>
                            </div>

                            <p>
                                Chỉnh sửa <?= $escape(strtolower($groupLabel)) ?>
                                và cập nhật ngay trên website.
                            </p>

                            <a href="/admin/<?= $escape($groupSections[0]) ?>">
                                Mở nhóm quản lý <span>→</span>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </section>
            <?php else: ?>
                <div class="admin-page-heading">
                    <div>
                        <p class="admin-eyebrow">CHỈNH SỬA NỘI DUNG</p>
                        <h1><?= $escape($sections[$section][0]) ?></h1>
                        <p class="admin-lead">
                            <?= $escape($sectionDescriptions[$section] ?? '') ?>
                        </p>
                    </div>
                    <a class="button button-secondary" href="/admin">← Tổng quan</a>
                </div>

                <?php if (isset($error)): ?>
                    <p class="notice error" role="alert"><?= $escape($error) ?></p>
                <?php elseif (!empty($saved)): ?>
                    <p class="notice" role="status">Đã lưu thay đổi trên website.</p>
                <?php endif; ?>

                <form class="admin-form" method="post" action="/admin/<?= $escape($section) ?>">
                    <?php
                    $fieldPrefix = 'fields';
                    require __DIR__ . '/partials/fields.php';
                    ?>

                    <div class="admin-form-actions">
                        <span>Kiểm tra nội dung trước khi lưu.</span>
                        <button class="button button-primary" type="submit">Lưu thay đổi</button>
                    </div>
                </form>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>
