<?php
$glassUrl = $btnGlassUrl ?? '/san-pham';
$glassLabel = $btnGlassLabel ?? 'Khám phá ngay';
$glassClass = $btnGlassClass ?? '';
?>
<a href="<?= htmlspecialchars($glassUrl, ENT_QUOTES, 'UTF-8') ?>"
    class="btn-hover btn-glass <?= htmlspecialchars($glassClass, ENT_QUOTES, 'UTF-8') ?>">
    <?= htmlspecialchars($glassLabel, ENT_QUOTES, 'UTF-8') ?>
</a>
<?php unset($btnGlassUrl, $btnGlassLabel, $btnGlassClass); ?>
