<?php if (!empty($asSlider)): ?>
    <!-- Chế độ slider lặp vô hạn (assets/js/infinite-slider.js) -->
    <div class="infinite-slider-viewport" data-slider-viewport>
        <div class="infinite-slider-track" data-slider-track>
            <?php foreach ($products as $product): ?>
                <?php require __DIR__ . '/product_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
<?php else: ?>
    <div class="grid <?= htmlspecialchars($gridCols ?? 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4', ENT_QUOTES, 'UTF-8') ?> gap-4">
        <?php foreach ($products as $product): ?>
            <?php require __DIR__ . '/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php unset($asSlider); ?>
