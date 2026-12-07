<?php
$isEdit = !empty($product);
$action = $isEdit ? '/admin/products/update/' . (int) $product['id'] : '/admin/products/store';
$tagsValue = !empty($product['tags']) ? implode(', ', $product['tags']) : '';
$descValue = !empty($product['short_descriptions']) ? implode("\n", $product['short_descriptions']) : '';
?>
<div class="max-w-3xl bg-white rounded-xl border border-gray-200 p-6">
    <form method="POST" action="<?= $action ?>" enctype="multipart/form-data" class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Tên sản phẩm *</label>
                <input type="text" name="name" required
                    value="<?= htmlspecialchars($product['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Slug (để trống sẽ tự tạo)</label>
                <input type="text" name="slug"
                    value="<?= htmlspecialchars($product['slug'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Danh mục</label>
                <select name="category_slug" class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat['slug'], ENT_QUOTES, 'UTF-8') ?>"
                            <?= ($product['category_slug'] ?? 'phong-khach') === $cat['slug'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Giá gốc (VNĐ)</label>
                <input type="number" name="price" min="0" step="1000"
                    value="<?= htmlspecialchars((string) ($product['price'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Giảm giá (%)</label>
                <input type="number" name="sale_percent" min="0" max="100"
                    value="<?= (int) ($product['sale_percent'] ?? 0) ?>"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
            </div>
        </div>

        <div class="flex flex-wrap gap-6 pt-1 text-sm">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_price_public" value="1"
                    <?= !empty($product['is_price_public']) ? 'checked' : '' ?> />
                <span>Công khai giá (bỏ chọn sẽ hiện "LIÊN HỆ")</span>
            </label>

            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_sale" value="1"
                    <?= !empty($product['is_sale']) ? 'checked' : '' ?> />
                <span>Đang giảm giá (Sale)</span>
            </label>

            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1"
                    <?= !empty($product['is_featured']) ? 'checked' : '' ?> />
                <span>Sản phẩm nổi bật</span>
            </label>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Tags (ngăn cách bằng dấu phẩy)</label>
            <input type="text" name="tags" placeholder="Phòng khách, Bàn trà"
                value="<?= htmlspecialchars($tagsValue, ENT_QUOTES, 'UTF-8') ?>"
                class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Mô tả ngắn (mỗi dòng 1 đoạn)</label>
            <textarea name="short_description" rows="4"
                class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm"><?= htmlspecialchars($descValue, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Ảnh sản phẩm</label>
            <?php if (!empty($product['image'])): ?>
                <img src="<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>" alt=""
                    class="w-24 h-24 rounded object-cover mb-2 border border-gray-200" />
            <?php endif; ?>
            <input type="file" name="image_file" accept="image/*" class="text-sm w-full" />
        </div>

        <div class="pt-3 flex items-center gap-3">
            <button type="submit"
                class="px-5 py-2.5 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
                <?= $isEdit ? 'Lưu thay đổi' : 'Thêm sản phẩm' ?>
            </button>
            <a href="/admin/products" class="px-4 py-2.5 text-sm text-gray-600 hover:underline">Hủy</a>
        </div>
    </form>
</div>
