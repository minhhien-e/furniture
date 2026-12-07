<?php if (!empty($breadcrumbs)): ?>
    <nav aria-label="Breadcrumb" class="page-container pt-4 pb-2">
        <ol class="flex flex-wrap items-center gap-1.5 text-xs sm:text-sm text-gray-500">
            <?php $lastIndex = count($breadcrumbs) - 1; ?>
            <?php foreach ($breadcrumbs as $idx => $crumb): ?>
                <li class="inline-flex items-center gap-1.5">
                    <?php if ($idx > 0): ?>
                        <span class="text-gray-400" aria-hidden="true">&gt;</span>
                    <?php endif; ?>

                    <?php if ($idx < $lastIndex && !empty($crumb['url'])): ?>
                        <a href="<?= htmlspecialchars($crumb['url'], ENT_QUOTES, 'UTF-8') ?>" class="link-hover">
                            <?= htmlspecialchars($crumb['label'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    <?php else: ?>
                        <span class="font-medium text-primary" aria-current="page">
                            <?= htmlspecialchars($crumb['label'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ol>
    </nav>
<?php endif; ?>
