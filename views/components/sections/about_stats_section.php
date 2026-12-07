<?php
$statsHeading = $aboutStatistics['heading'];
$statsSubtitle = $aboutStatistics['subtitle'];
$statsImage = $aboutStatistics['image'];
$statsItems = $aboutStatistics['items'];
?>
<div class="about-stats-section">
    <img src="<?= htmlspecialchars($statsImage, ENT_QUOTES, 'UTF-8') ?>" alt="Những con số ấn tượng của doanh nghiệp" title="Những con số ấn tượng của doanh nghiệp" width="888" height="436"
        loading="lazy" decoding="async" class="about-stats-image" />
    <div class="page-container about-stats-inner">
        <div class="about-stats-heading">
            <h2><?= htmlspecialchars($statsHeading, ENT_QUOTES, 'UTF-8') ?></h2>
            <p><?= htmlspecialchars($statsSubtitle, ENT_QUOTES, 'UTF-8') ?></p>
        </div>

        <dl class="about-stats-list">
            <?php foreach ($statsItems as $item): ?>
                <div class="about-stat-item">
                    <dt><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></dt>
                    <dd class="about-stat-value"><?= htmlspecialchars($item['value'], ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    </div>
</div>
