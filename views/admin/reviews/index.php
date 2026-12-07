<div class="flex items-center justify-between mb-5">
    <p class="text-sm text-gray-500">Tổng cộng: <strong><?= count($reviews) ?></strong> đánh giá</p>
    <a href="/admin/reviews/create"
        class="px-4 py-2 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
        + Thêm đánh giá
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">Khách hàng</th>
                <th class="px-4 py-3">Nội dung</th>
                <th class="px-4 py-3">Đánh giá</th>
                <th class="px-4 py-3 text-right">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php foreach ($reviews as $item): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-500">#<?= (int) $item['id'] ?></td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2.5">
                            <img src="<?= htmlspecialchars($item['avatar'], ENT_QUOTES, 'UTF-8') ?>" alt=""
                                class="w-9 h-9 rounded-full object-cover border border-gray-200 shrink-0" />
                            <span class="font-medium text-[#233333]">
                                <?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-gray-600 max-w-md">
                        <?= htmlspecialchars($item['content'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td class="px-4 py-3 text-amber-500 font-semibold whitespace-nowrap">
                        <?= (int) $item['rating'] ?> ★
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="/admin/reviews/edit/<?= (int) $item['id'] ?>"
                            class="text-blue-600 hover:underline mr-3">Sửa</a>
                        <form method="POST" action="/admin/reviews/delete/<?= (int) $item['id'] ?>" class="inline"
                            onsubmit="return confirm('Xóa đánh giá này?');">
                            <button type="submit" class="text-red-600 hover:underline">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
