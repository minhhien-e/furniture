<?php
$isEdit = !empty($news);
$action = $isEdit ? '/admin/news/update/' . (int) $news['id'] : '/admin/news/store';
?>
<div class="max-w-2xl bg-white rounded-xl border border-gray-200 p-6">
    <form method="POST" action="<?= $action ?>" enctype="multipart/form-data" class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1">Tiêu đề bài viết *</label>
            <input type="text" name="title" required
                value="<?= htmlspecialchars($news['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Slug (để trống sẽ tự tạo)</label>
            <input type="text" name="slug"
                value="<?= htmlspecialchars($news['slug'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Mô tả ngắn</label>
            <textarea name="description" rows="4"
                class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm"><?= htmlspecialchars($news['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Ảnh đại diện bài viết</label>
            <?php if (!empty($news['image'])): ?>
                <img src="<?= htmlspecialchars($news['image'], ENT_QUOTES, 'UTF-8') ?>" alt=""
                    class="w-32 h-20 rounded object-cover mb-2 border border-gray-200" />
            <?php endif; ?>
            <input type="file" name="image_file" accept="image/*" class="text-sm w-full" />
        </div>

        <div class="pt-3 flex items-center gap-3">
            <button type="submit"
                class="px-5 py-2.5 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
                <?= $isEdit ? 'Lưu thay đổi' : 'Thêm bài viết' ?>
            </button>
            <a href="/admin/news" class="px-4 py-2.5 text-sm text-gray-600 hover:underline">Hủy</a>
        </div>
    </form>
</div>
