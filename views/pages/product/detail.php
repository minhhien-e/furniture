<?php
$pageStyles[] = '/assets/css/pages/product-detail.css';
$pageScripts[] = '/assets/js/product-detail.js';
$pageScripts[] = '/assets/js/collapsible.js';

$gallery = $product['gallery'];
$mainImage = $gallery[0];
$zaloUrl = 'https://zalo.me/' . preg_replace('/\D+/', '', $site['hotline_tel'] ?? '0829598539');

$breadcrumbs = [
    ['label' => 'Trang chủ', 'url' => '/'],
    ['label' => 'Sản phẩm', 'url' => '/san-pham'],
];
if (!empty($category)) {
    $breadcrumbs[] = ['label' => $category['name'], 'url' => '/danh-muc/' . $category['slug']];
}
$breadcrumbs[] = ['label' => $product['name'], 'url' => null];
?>

<?php require __DIR__ . '/../../components/ui/breadcrumb.php'; ?>

<!-- Phần 1: Gallery ảnh + Thông tin tóm tắt & nút liên hệ -->
<section class="py-5" aria-label="Thông tin sản phẩm">
    <div class="page-container">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-start">
            <!-- Cột trái: Ảnh chính + 4 ảnh thumbnail -->
            <div class="lg:col-span-6">
                <div class="pd-main-image-wrap">
                    <img src="<?= htmlspecialchars($mainImage, ENT_QUOTES, 'UTF-8') ?>"
                        alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>" width="640" height="480"
                        title="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                        data-pd-main-image class="w-full h-full object-cover" />
                </div>

                <?php if (count($gallery) > 1): ?>
                    <div class="grid grid-cols-4 gap-2.5 sm:gap-3 mt-3">
                        <?php foreach ($gallery as $idx => $imgUrl): ?>
                            <button type="button" data-pd-thumb="<?= htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') ?>"
                                aria-label="Xem ảnh <?= $idx + 1 ?>" class="pd-thumb-btn<?= $idx === 0 ? ' is-active' : '' ?>">
                                <img src="<?= htmlspecialchars($imgUrl, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?> - ảnh <?= $idx + 1 ?>"
                                    title="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?> - ảnh <?= $idx + 1 ?>"
                                    width="160" height="120" loading="lazy" decoding="async"
                                    class="w-full h-full object-cover" />
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Cột phải: Tên, tag, mô tả ngắn, giá, nút Hotline + Zalo -->
            <div class="lg:col-span-6 flex flex-col">
                <h1 class="text-xl sm:text-2xl md:text-3xl font-bold uppercase leading-snug text-primary">
                    <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>
                </h1>

                <div class="flex flex-wrap items-center gap-2 mt-3">
                    <?php foreach ($product['tags'] ?? [] as $tag): ?>
                        <span class="tag-pill">
                            <img src="/assets/images/bell.svg" alt="Nhãn sản phẩm" title="Nhãn sản phẩm" width="14" height="14" loading="lazy" decoding="async"
                                class="w-3.5 h-3.5" />
                            <span><?= htmlspecialchars($tag, ENT_QUOTES, 'UTF-8') ?></span>
                        </span>
                    <?php endforeach; ?>

                    <?php if (!empty($product['is_sale']) && !empty($product['sale_percent'])): ?>
                        <span class="text-sm font-bold text-red-600 ml-1">
                            -<?= (int) $product['sale_percent'] ?>%
                        </span>
                    <?php endif; ?>
                </div>

                <?php if (!empty($product['short_descriptions'])): ?>
                    <div class="mt-5">
                        <h2 class="text-sm font-bold text-primary">Mô tả sản phẩm</h2>
                        <div class="mt-2 space-y-3 text-sm text-gray-600 leading-relaxed">
                            <?php foreach ($product['short_descriptions'] as $desc): ?>
                                <p><?= htmlspecialchars($desc, ENT_QUOTES, 'UTF-8') ?></p>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mt-5 pt-4 border-t border-gray-100">
                    <h4 class="text-lg font-semibold flex flex-wrap items-baseline gap-x-2.5">
                        <span>
                            Giá:
                            <span class="text-red-600 font-bold text-xl">
                                <?= htmlspecialchars($product['formatted_price'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </span>
                        <?php if (!empty($product['formatted_original_price'])): ?>
                            <span class="text-sm font-normal text-gray-400 line-through">
                                <?= htmlspecialchars($product['formatted_original_price'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        <?php endif; ?>
                    </h4>
                </div>

                <div class="mt-4">
                    <p class="text-xs font-bold uppercase tracking-wide text-red-600 mb-2.5">LIÊN HỆ NGAY</p>
                    <div class="flex flex-wrap items-center gap-3">
                        <?php require __DIR__ . '/../../components/ui/header_hotline.php'; ?>

                        <a href="<?= htmlspecialchars($zaloUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank"
                            rel="noopener noreferrer" class="pd-zalo-btn">
                            <img src="/assets/images/icons/zalo.svg" alt="Liên hệ qua Zalo" title="Liên hệ qua Zalo" width="20" height="20" loading="lazy"
                                decoding="async" class="w-5 h-5" />
                            <span>Liên Hệ Zalo Ngay</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Phần 2: Thông tin chi tiết (trái) + Thông số kỹ thuật (phải) -->
<section class="py-5" aria-label="Thông tin chi tiết và thông số kỹ thuật">
    <div class="page-container">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            <!-- Cột trái: Bài viết chi tiết -->
            <div class="lg:col-span-8">
                <h2 class="text-lg md:text-xl font-bold text-primary pb-3 border-b border-gray-200">
                    Thông tin chi tiết
                </h2>

                <?php if (!empty($product['detail_sections'])): ?>
                    <div class="pd-toc mt-4" data-pd-toc>
                        <button type="button" class="pd-toc-toggle" data-pd-toc-toggle aria-expanded="true">
                            <span>Mục lục</span>
                            <span aria-hidden="true">&#9662;</span>
                        </button>
                        <ol class="pd-toc-list">
                            <?php foreach ($product['detail_sections'] as $sec): ?>
                                <li>
                                    <a href="#<?= htmlspecialchars($sec['id'], ENT_QUOTES, 'UTF-8') ?>" class="link-hover">
                                        <?= htmlspecialchars($sec['title'], ENT_QUOTES, 'UTF-8') ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>

                    <div class="pd-article-collapsible mt-5" data-collapsible>
                        <div class="collapsible-content is-collapsed space-y-6" data-collapsible-body>
                            <?php foreach ($product['detail_sections'] as $sec): ?>
                                <div id="<?= htmlspecialchars($sec['id'], ENT_QUOTES, 'UTF-8') ?>">
                                    <h3 class="text-base md:text-lg font-bold text-primary">
                                        <?= htmlspecialchars($sec['title'], ENT_QUOTES, 'UTF-8') ?>
                                    </h3>
                                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                                        <?= htmlspecialchars($sec['content'], ENT_QUOTES, 'UTF-8') ?>
                                    </p>
                                    <?php if (!empty($sec['image'])): ?>
                                        <div class="mt-3 rounded-lg overflow-hidden bg-gray-100">
                                            <img src="<?= htmlspecialchars($sec['image'], ENT_QUOTES, 'UTF-8') ?>"
                                                alt="<?= htmlspecialchars($sec['title'], ENT_QUOTES, 'UTF-8') ?>" width="760"
                                                title="<?= htmlspecialchars($sec['title'], ENT_QUOTES, 'UTF-8') ?>"
                                                height="440" loading="lazy" decoding="async"
                                                class="w-full h-auto max-h-[380px] object-cover" />
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>

                            <div class="collapsible-fade" aria-hidden="true"></div>
                        </div>

                        <div class="mt-4 flex justify-center">
                            <button type="button" data-collapsible-toggle
                                data-expand-label="Xem thêm bài viết"
                                data-collapse-label="Thu gọn bài viết"
                                class="btn-hover inline-block px-7 py-2.5 text-sm font-medium border border-[var(--primary-color)] bg-white">
                                Xem thêm bài viết
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Cột phải: Bảng thông số kỹ thuật -->
            <aside class="lg:col-span-4">
                <div class="pd-specs-card">
                    <h2 class="pd-specs-header">Thông số kỹ thuật</h2>
                    <?php if (!empty($product['specs'])): ?>
                        <table class="pd-specs-table">
                            <tbody>
                                <?php foreach ($product['specs'] as $spec): ?>
                                    <tr>
                                        <th scope="row"><?= htmlspecialchars($spec['label'], ENT_QUOTES, 'UTF-8') ?></th>
                                        <td><?= htmlspecialchars($spec['value'], ENT_QUOTES, 'UTF-8') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </div>
</section>

<!-- Phần 3: Sản phẩm cùng loại  -->
<?php if (!empty($relatedProducts)): ?>
    <section class="py-5" aria-label="Sản phẩm cùng loại">
        <div class="page-container">
            <h2 class="text-center font-bold text-2xl md:text-3xl uppercase tracking-wide pb-6">
                SẢN PHẨM CÙNG LOẠI
            </h2>

            <?php
            $products = $relatedProducts;
            $gridCols = 'grid-cols-2 lg:grid-cols-4';
            require __DIR__ . '/../../components/cards/product_grid.php';
            ?>
        </div>
    </section>
<?php endif; ?>

<!-- Phần 4: Form đăng ký tư vấn (tái sử dụng consult_form_section.php) -->
<section class="py-5" aria-label="Đăng ký tư vấn">
    <div class="page-container">
        <div class="rounded-xl overflow-hidden">
            <?php require __DIR__ . '/../../components/sections/consult_form_section.php'; ?>
        </div>
    </div>
</section>

<!-- Phần 5: Banner hệ thống cửa hàng (tái sử dụng store_system_banner.php) -->
<section class="py-5" aria-label="Hệ thống cửa hàng">
    <?php require __DIR__ . '/../../components/sections/store_system_banner.php'; ?>
</section>
