<?php
$newsUrl = '/tin-tuc/' . htmlspecialchars($news['slug'], ENT_QUOTES, 'UTF-8');
$newsTitle = htmlspecialchars($news['title'], ENT_QUOTES, 'UTF-8');
$newsImage = htmlspecialchars($news['image'], ENT_QUOTES, 'UTF-8');
$newsDesc = htmlspecialchars($news['description'] ?? '', ENT_QUOTES, 'UTF-8');
$active = !empty($isActive);
?>

<?php if ($active): ?>
    <!-- Layout active: dạng cột (bài viết nổi bật lớn bên trái) -->
    <article class="img-zoom-wrap flex flex-col h-full">
        <a href="<?= $newsUrl ?>" aria-label="<?= $newsTitle ?>"
            class="block w-full aspect-[16/10] overflow-hidden bg-gray-100">
            <img src="<?= $newsImage ?>" alt="<?= $newsTitle ?>" width="640" height="400" loading="lazy"
                decoding="async" class="img-zoom w-full h-full object-cover" />
        </a>

        <h3 class="mt-4 text-lg font-bold leading-snug">
            <a href="<?= $newsUrl ?>" class="link-hover">
                <?= $newsTitle ?>
            </a>
        </h3>

        <?php if ($newsDesc !== ''): ?>
            <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                <?= $newsDesc ?>
            </p>
        <?php endif; ?>

        <div class="mt-4">
            <?php
            $btnUrl = '/tin-tuc/' . $news['slug'];
            $btnLabel = 'Xem thêm';
            $btnAriaLabel = 'Xem thêm bài viết ' . $news['title'];
            require __DIR__ . '/../ui/btn_read_more.php';
            ?>
        </div>
    </article>
<?php else: ?>
    <!-- Layout deactive: dạng dòng ngang (danh sách bài viết bên phải) -->
    <article class="img-zoom-wrap flex items-start gap-4">
        <a href="<?= $newsUrl ?>" aria-label="<?= $newsTitle ?>"
            class="block w-36 sm:w-44 shrink-0 aspect-[16/10] overflow-hidden bg-gray-100">
            <img src="<?= $newsImage ?>" alt="<?= $newsTitle ?>" width="320" height="200" loading="lazy"
                decoding="async" class="img-zoom w-full h-full object-cover" />
        </a>

        <div class="flex-1 min-w-0 flex flex-col items-start">
            <h3 class="text-sm md:text-[15px] font-semibold leading-snug">
                <a href="<?= $newsUrl ?>" class="link-hover">
                    <?= $newsTitle ?>
                </a>
            </h3>

            <div class="mt-2.5">
                <?php
                $btnUrl = '/tin-tuc/' . $news['slug'];
                $btnLabel = 'Xem thêm';
                $btnAriaLabel = 'Xem thêm bài viết ' . $news['title'];
                require __DIR__ . '/../ui/btn_read_more.php';
                ?>
            </div>
        </div>
    </article>
<?php endif; ?>
<?php unset($isActive); ?>
