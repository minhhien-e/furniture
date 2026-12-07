<?php
$allUrl = $btnAllUrl ?? '#';
$allLabel = $btnAllLabel ?? 'Xem tất cả';
?>
<div class="mt-8 flex justify-center">
    <a href="<?= htmlspecialchars($allUrl, ENT_QUOTES, 'UTF-8') ?>"
        class="btn-hover px-6 border border-gray-400 bg-white py-3.5 text-base font-medium leading-normal tracking-normal inline-block">
        <?= htmlspecialchars($allLabel, ENT_QUOTES, 'UTF-8') ?>
    </a>
</div>
<?php unset($btnAllUrl, $btnAllLabel); ?>
