<?php
$productUrl = '/san-pham/' . htmlspecialchars($product['slug'], ENT_QUOTES, 'UTF-8');
$productName = htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8');
?>
<article class="product-card img-zoom-wrap flex flex-col h-full">
    <a href="<?= $productUrl ?>" class="product-image-wrap block" aria-label="<?= $productName ?>">
        <img src="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>" class="product-image img-zoom"
            alt="<?= $productName ?>" title="<?= $productName ?>" width="560" height="440" loading="lazy" decoding="async" />
        <?php if (!empty($product['is_sale']) && !empty($product['sale_percent'])): ?>
            <span
                class="absolute top-2.5 left-2.5 bg-white text-red-600 font-bold px-3 py-1 rounded-md border border-[#E9D1AC] shadow-sm">
                -<?= (int) $product['sale_percent'] ?>%
            </span>
        <?php endif; ?>
    </a>

    <?php if (!empty($product['tags'])): ?>
        <div class="flex flex-wrap gap-1.5 mt-3">
            <?php foreach ($product['tags'] as $tag): ?>
                <span class="product-tag">
                    <img src="/assets/images/bell.svg" alt="Nhãn sản phẩm" title="Nhãn sản phẩm" class="w-3.5 h-3.5" width="14" height="14"
                        loading="lazy" decoding="async" />
                    <?= htmlspecialchars($tag, ENT_QUOTES, 'UTF-8') ?>
                </span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h3 class="mt-2.5 text-[15px] font-semibold leading-snug">
        <a href="<?= $productUrl ?>" class="link-hover">
            <?= $productName ?>
        </a>
    </h3>

    <h4 class="mt-1.5 mb-4 text-base font-semibold flex flex-wrap items-baseline gap-x-2">
        <span>
            Giá: <span class="text-red-600 font-bold"><?= htmlspecialchars($product['formatted_price'], ENT_QUOTES, 'UTF-8') ?></span>
        </span>
        <?php if (!empty($product['formatted_original_price'])): ?>
            <span class="text-sm font-normal text-gray-400 line-through">
                <?= htmlspecialchars($product['formatted_original_price'], ENT_QUOTES, 'UTF-8') ?>
            </span>
        <?php endif; ?>
    </h4>

    <?php
    $btnUrl = '/san-pham/' . $product['slug'];
    $btnLabel = 'Xem thêm';
    $btnAriaLabel = 'Xem chi tiết ' . $product['name'];
    $btnClass = 'product-btn mt-auto';
    require __DIR__ . '/../ui/btn_read_more.php';
    ?>
</article>
