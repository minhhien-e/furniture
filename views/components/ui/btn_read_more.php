<?php
$href = $btnUrl ?? '#';
$label = $btnLabel ?? 'Xem thêm';
$ariaLabel = $btnAriaLabel ?? $label;
$extraClass = $btnClass ?? '';
?>
<a href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"
    aria-label="<?= htmlspecialchars($ariaLabel, ENT_QUOTES, 'UTF-8') ?>"
    class="btn-hover inline-flex items-center justify-center gap-2 border border-gray-300 bg-white px-5 py-2 text-xs md:text-sm font-medium <?= htmlspecialchars($extraClass, ENT_QUOTES, 'UTF-8') ?>">
    <span><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
    <span class="btn-arrow" aria-hidden="true">&rarr;</span>
</a>
<?php unset($btnUrl, $btnLabel, $btnAriaLabel, $btnClass); ?>
