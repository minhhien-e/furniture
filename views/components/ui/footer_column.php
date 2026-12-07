<div>
    <h3 class="footer-heading"><?= htmlspecialchars($columnTitle, ENT_QUOTES, 'UTF-8') ?></h3>
    <ul class="footer-list">
        <?php foreach ($columnLinks as $link): ?>
            <li class="list-item-hover">
                <a href="<?= htmlspecialchars($link['url'], ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($link['label'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</div>
