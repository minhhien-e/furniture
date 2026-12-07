<?php foreach ($navItems as $navItem): ?>
    <li class="list-item-hover<?= !empty($navItem['active']) ? ' active' : '' ?>">
        <a href="<?= htmlspecialchars($navItem['url'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($navItem['label'], ENT_QUOTES, 'UTF-8') ?>
        </a>
    </li>
<?php endforeach; ?>
