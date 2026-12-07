<?php
$direction = ($navDirection ?? 'next') === 'prev' ? 'prev' : 'next';
$variant = ($navVariant ?? 'gold') === 'white' ? 'slider-nav-white' : 'slider-nav-gold';
$extraClass = $navClass ?? '';
$ariaLabel = $navLabel ?? ($direction === 'prev' ? 'Trước' : 'Tiếp theo');
?>
<button type="button" data-slider-<?= $direction ?> aria-label="<?= htmlspecialchars($ariaLabel, ENT_QUOTES, 'UTF-8') ?>"
    class="slider-nav-btn <?= $variant ?> <?= htmlspecialchars($extraClass, ENT_QUOTES, 'UTF-8') ?>">
    <img src="/assets/images/icons/arrow_1.svg" alt="Điều hướng" title="Điều hướng" width="12" height="22" loading="lazy" decoding="async"
        aria-hidden="true" class="h-4 w-auto<?= $direction === 'prev' ? ' rotate-180' : '' ?>" />
</button>
<?php unset($navDirection, $navVariant, $navClass, $navLabel); ?>
