<?php
$historyItems = $aboutHistory['milestones'];
usort($historyItems, static fn(array $a, array $b): int => $b['year'] <=> $a['year']);
$activeHistoryKey = array_key_first($historyItems);
?>
<div class="about-history" data-about-history>
    <?php
    $sectionSubtitle = 'Furniture';
    $sectionTitle = 'LỊCH SỬ HÌNH THÀNH';
    require __DIR__ . '/../../../components/ui/section_heading.php';
    ?>

    <div class="about-history-track">
        <div class="about-history-tabs" role="tablist" aria-label="Các mốc lịch sử hình thành">
            <?php foreach ($historyItems as $idx => $milestone): ?>
                <button type="button" role="tab" data-history-tab="<?= $idx ?>"
                    aria-selected="<?= $idx === $activeHistoryKey ? 'true' : 'false' ?>"
                    class="about-history-tab<?= $idx === $activeHistoryKey ? ' is-active' : '' ?>">
                    <?= htmlspecialchars($milestone['year'], ENT_QUOTES, 'UTF-8') ?>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="about-history-content">
        <?php foreach ($historyItems as $idx => $milestone): ?>
            <div role="tabpanel" data-history-panel="<?= $idx ?>"
                class="about-history-panel<?= $idx === $activeHistoryKey ? ' is-active' : '' ?>">
                <div class="about-history-photo">
                    <img src="<?= htmlspecialchars($milestone['image'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($milestone['title'], ENT_QUOTES, 'UTF-8') ?>" title="<?= htmlspecialchars($milestone['title'], ENT_QUOTES, 'UTF-8') ?>" width="900" height="420"
                        loading="lazy" decoding="async" class="w-full h-full object-cover" />
                </div>

                <div class="about-history-copy">
                    <h3>
                        <?= htmlspecialchars($milestone['title'], ENT_QUOTES, 'UTF-8') ?>
                    </h3>
                    <p>
                        <?= htmlspecialchars($milestone['description'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
