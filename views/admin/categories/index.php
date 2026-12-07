<div class="flex items-center justify-between mb-5">
    <p class="text-sm text-gray-500">Tổng cộng: <strong><?= count($categories) ?></strong> danh mục</p>
    <a href="/admin/categories/create"
        class="px-4 py-2 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
        + Thêm danh mục
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">Ảnh</th>
                <th class="px-4 py-3">Tên danh mục</th>
                <th class="px-4 py-3">Slug</th>
                <th class="px-4 py-3 text-right">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php foreach ($categories as $cat): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-500">#<?= (int) $cat['id'] ?></td>
                    <td class="px-4 py-3">
                        <img src="<?= htmlspecialchars($cat['image'], ENT_QUOTES, 'UTF-8') ?>" alt=""
                            class="w-11 h-11 rounded-full object-cover border border-gray-200" />
                    </td>
                    <td class="px-4 py-3 font-medium text-[#233333]">
                        <?= htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td class="px-4 py-3 text-gray-500"><?= htmlspecialchars($cat['slug'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="/admin/categories/edit/<?= (int) $cat['id'] ?>"
                            class="text-blue-600 hover:underline mr-3">Sửa</a>
                        <form method="POST" action="/admin/categories/delete/<?= (int) $cat['id'] ?>" class="inline"
                            onsubmit="return confirm('Xóa danh mục này?');">
                            <button type="submit" class="text-red-600 hover:underline">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
