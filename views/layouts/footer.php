<div class="site-footer">
    <div class="page-container footer-inner">
        <!-- Logo -->
        <div class="footer-logo">
            <a href="/" aria-label="Trang chủ <?= htmlspecialchars($site['brand'], ENT_QUOTES, 'UTF-8') ?>">
                <img src="/assets/images/logo.jpg" alt="<?= htmlspecialchars($site['brand'], ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($site['brand'], ENT_QUOTES, 'UTF-8') ?>"
                    width="112" height="112" loading="lazy" decoding="async" class="footer-logo-img" />
            </a>
        </div>

        <!-- Mạng xã hội + 2 gạch ngang -->
        <div class="footer-social-bar">
            <div class="footer-social-line"></div>
            <div class="footer-social-list">
                <?php foreach ($socialLinks as $social): ?>
                    <a href="<?= htmlspecialchars($social['url'], ENT_QUOTES, 'UTF-8') ?>" class="footer-social-link"
                        aria-label="<?= htmlspecialchars($social['label'], ENT_QUOTES, 'UTF-8') ?>">
                        <img src="<?= htmlspecialchars($social['icon'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($social['label'], ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($social['label'], ENT_QUOTES, 'UTF-8') ?>" width="18"
                            height="18" loading="lazy" decoding="async" class="footer-social-icon" />
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="footer-social-line"></div>
        </div>

        <!-- 4 cột nội dung -->
        <div class="footer-columns">
            <div>
                <h3 class="footer-heading">THÔNG TIN LIÊN HỆ</h3>
                <address class="not-italic">
                    <ul class="footer-list">
                        <li>
                            <span class="footer-contact-label">Địa chỉ:</span>
                            <?= htmlspecialchars($site['address'], ENT_QUOTES, 'UTF-8') ?>
                        </li>
                        <li>
                            <span class="footer-contact-label">Điện thoại:</span>
                            <a href="tel:<?= htmlspecialchars($site['hotline_tel'], ENT_QUOTES, 'UTF-8') ?>"
                                class="footer-link">
                                <?= htmlspecialchars($site['hotline_display'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </li>
                        <li>
                            <span class="footer-contact-label">Email:</span>
                            <a href="mailto:<?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>"
                                class="footer-link">
                                <?= htmlspecialchars($site['email'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </li>
                        <li>
                            <span class="footer-contact-label">Website:</span>
                            <a href="<?= htmlspecialchars($site['website_url'], ENT_QUOTES, 'UTF-8') ?>"
                                class="footer-link" target="_blank" rel="noopener noreferrer">
                                <?= htmlspecialchars($site['website'], ENT_QUOTES, 'UTF-8') ?>
                            </a>
                        </li>
                    </ul>
                </address>
            </div>

            <?php
            $columnTitle = 'VỀ CHÚNG TÔI';
            $columnLinks = $navItems;
            require __DIR__ . '/../components/ui/footer_column.php';

            $columnTitle = 'DANH SÁCH SẢN PHẨM';
            $columnLinks = array_map(
                fn($cat) => ['label' => $cat['name'], 'url' => '/danh-muc/' . $cat['slug']],
                $footerCategories
            );
            require __DIR__ . '/../components/ui/footer_column.php';

            $columnTitle = 'CHÍNH SÁCH';
            $columnLinks = $footerPolicies;
            require __DIR__ . '/../components/ui/footer_column.php';
            ?>
        </div>

        <!-- Bản quyền -->
        <div class="footer-bottom">
            Copyright @ <?= htmlspecialchars($site['copyright_year'], ENT_QUOTES, 'UTF-8') ?>
            <span class="footer-highlight"><?= htmlspecialchars($site['brand'], ENT_QUOTES, 'UTF-8') ?>.</span>
            All Right Reserved.
            <a href="#" class="footer-link footer-highlight">Thiết kế Web MIMA</a>
        </div>
    </div>
</div>
