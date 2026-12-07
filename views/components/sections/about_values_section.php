<?php
$valuesSubtitle = $aboutValues['subtitle'];
$valuesTitle = $aboutValues['title'];
$valuesImage = $aboutValues['image'];
$valuesItems = $aboutValues['items'];
?>
<div class="about-values-section">
    <!-- Ảnh lát gỗ tự nhiên trang trí bên phải -->
    <img src="<?= htmlspecialchars($valuesImage, ENT_QUOTES, 'UTF-8') ?>" alt="Họa tiết gỗ trang trí giá trị cốt lõi" title="Họa tiết gỗ trang trí giá trị cốt lõi" width="806" height="1800"
        loading="lazy" decoding="async" class="about-values-decor" aria-hidden="true" />

    <div class="page-container relative z-10 py-12 md:py-16">
        <?php
        $sectionSubtitle = $valuesSubtitle;
        $sectionTitle = $valuesTitle;
        require __DIR__ . '/../ui/section_heading.php';
        ?>

        <div class="about-values-timeline mt-6 max-w-2xl">
            <?php foreach ($valuesItems as $item): ?>
                <div class="about-value-item">
                    <div class="about-value-icon" aria-hidden="true">
                        <img src="<?= htmlspecialchars($item['icon'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>" width="24"
                            height="24" loading="lazy" decoding="async" class="w-6 h-6 object-contain" />
                    </div>

                    <div class="flex-1 min-w-0">
                        <h3 class="text-base md:text-lg font-bold text-primary">
                            <?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>
                        </h3>
                        <p class="mt-1.5 text-sm text-gray-600 leading-relaxed">
                            <?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?>
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
