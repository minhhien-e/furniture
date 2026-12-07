<div class="flex items-center justify-between mb-5">
    <p class="text-sm text-gray-500">Tổng cộng: <strong><?= count($newsList) ?></strong> bài viết</p>
    <a href="/admin/news/create"
        class="px-4 py-2 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
        + Thêm bài viết
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">Ảnh</th>
                <th class="px-4 py-3">Tiêu đề</th>
                <th class="px-4 py-3">Slug</th>
                <th class="px-4 py-3 text-right">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php foreach ($newsList as $item): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-500">#<?= (int) $item['id'] ?></td>
                    <td class="px-4 py-3">
                        <img src="<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>" alt=""
                            class="w-16 h-10 rounded object-cover border border-gray-200" />
                    </td>
                    <td class="px-4 py-3 font-medium text-[#233333]">
                        <?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td class="px-4 py-3 text-gray-500">
                        <?= htmlspecialchars($item['slug'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="/admin/news/edit/<?= (int) $item['id'] ?>"
                            class="text-blue-600 hover:underline mr-3">Sửa</a>
                        <form method="POST" action="/admin/news/delete/<?= (int) $item['id'] ?>" class="inline"
                            onsubmit="return confirm('Xóa bài viết này?');">
                            <button type="submit" class="text-red-600 hover:underline">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
