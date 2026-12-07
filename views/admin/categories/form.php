<?php
$isEdit = !empty($category);
$action = $isEdit ? '/admin/categories/update/' . (int) $category['id'] : '/admin/categories/store';
?>
<div class="max-w-2xl bg-white rounded-xl border border-gray-200 p-6">
    <form method="POST" action="<?= $action ?>" enctype="multipart/form-data" class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1">Tên danh mục *</label>
            <input type="text" name="name" required
                value="<?= htmlspecialchars($category['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Slug (để trống sẽ tự tạo)</label>
            <input type="text" name="slug"
                value="<?= htmlspecialchars($category['slug'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Mô tả ngắn</label>
            <textarea name="description" rows="3"
                class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm"><?= htmlspecialchars($category['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Ảnh đại diện danh mục</label>
                <?php if (!empty($category['image'])): ?>
                    <img src="<?= htmlspecialchars($category['image'], ENT_QUOTES, 'UTF-8') ?>" alt=""
                        class="w-16 h-16 rounded-full object-cover mb-2 border border-gray-200" />
                <?php endif; ?>
                <input type="file" name="image_file" accept="image/*" class="text-sm w-full" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Ảnh banner danh mục</label>
                <?php if (!empty($category['banner_image'])): ?>
                    <img src="<?= htmlspecialchars($category['banner_image'], ENT_QUOTES, 'UTF-8') ?>" alt=""
                        class="w-20 h-16 rounded object-cover mb-2 border border-gray-200" />
                <?php endif; ?>
                <input type="file" name="banner_file" accept="image/*" class="text-sm w-full" />
            </div>
        </div>

        <div class="pt-3 flex items-center gap-3">
            <button type="submit"
                class="px-5 py-2.5 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
                <?= $isEdit ? 'Lưu thay đổi' : 'Thêm danh mục' ?>
            </button>
            <a href="/admin/categories" class="px-4 py-2.5 text-sm text-gray-600 hover:underline">Hủy</a>
        </div>
    </form>
</div>
