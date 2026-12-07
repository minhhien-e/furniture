<a href="tel:<?= htmlspecialchars($site['hotline_tel'], ENT_QUOTES, 'UTF-8') ?>" class="header-hotline">
    <span class="header-hotline-icon" aria-hidden="true">
        <span class="header-hotline-svg"></span>
    </span>
    <span class="header-hotline-text">
        <span class="header-hotline-label">Hotline</span>
        <span class="header-hotline-number"><?= htmlspecialchars($site['hotline_display'], ENT_QUOTES, 'UTF-8') ?></span>
    </span>
</a>
