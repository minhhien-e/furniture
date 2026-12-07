<?php
$isEdit = !empty($review);
$action = $isEdit ? '/admin/reviews/update/' . (int) $review['id'] : '/admin/reviews/store';
?>
<div class="max-w-2xl bg-white rounded-xl border border-gray-200 p-6">
    <form method="POST" action="<?= $action ?>" enctype="multipart/form-data" class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-sm font-medium mb-1">Tên khách hàng *</label>
                <input type="text" name="name" required
                    value="<?= htmlspecialchars($review['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Số sao (1–5)</label>
                <select name="rating" class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm">
                    <?php for ($s = 5; $s >= 1; $s--): ?>
                        <option value="<?= $s ?>" <?= (int) ($review['rating'] ?? 5) === $s ? 'selected' : '' ?>>
                            <?= $s ?> sao
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Nội dung đánh giá *</label>
            <textarea name="content" rows="4" required
                class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm"><?= htmlspecialchars($review['content'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Ảnh đại diện</label>
            <?php if (!empty($review['avatar'])): ?>
                <img src="<?= htmlspecialchars($review['avatar'], ENT_QUOTES, 'UTF-8') ?>" alt=""
                    class="w-14 h-14 rounded-full object-cover mb-2 border border-gray-200" />
            <?php endif; ?>
            <input type="file" name="avatar_file" accept="image/*" class="text-sm w-full" />
        </div>

        <div class="pt-3 flex items-center gap-3">
            <button type="submit"
                class="px-5 py-2.5 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
                <?= $isEdit ? 'Lưu thay đổi' : 'Thêm đánh giá' ?>
            </button>
            <a href="/admin/reviews" class="px-4 py-2.5 text-sm text-gray-600 hover:underline">Hủy</a>
        </div>
    </form>
</div>
