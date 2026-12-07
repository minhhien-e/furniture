<div class="flex items-center justify-between mb-5">
    <p class="text-sm text-gray-500">Tổng cộng: <strong><?= count($products) ?></strong> sản phẩm</p>
    <a href="/admin/products/create"
        class="px-4 py-2 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
        + Thêm sản phẩm
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">Ảnh</th>
                <th class="px-4 py-3">Tên sản phẩm</th>
                <th class="px-4 py-3">Danh mục</th>
                <th class="px-4 py-3">Giá hiển thị</th>
                <th class="px-4 py-3">Sale</th>
                <th class="px-4 py-3 text-right">Thao tác</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            <?php foreach ($products as $p): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-500">#<?= (int) $p['id'] ?></td>
                    <td class="px-4 py-3">
                        <img src="<?= htmlspecialchars($p['image'], ENT_QUOTES, 'UTF-8') ?>" alt=""
                            class="w-12 h-12 rounded object-cover border border-gray-200" />
                    </td>
                    <td class="px-4 py-3 font-medium text-[#233333]">
                        <?= htmlspecialchars($p['name'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td class="px-4 py-3 text-gray-500">
                        <?= htmlspecialchars($p['category_slug'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td class="px-4 py-3">
                        <span class="font-semibold text-red-600">
                            <?= htmlspecialchars($p['formatted_price'], ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <?php if (empty($p['is_price_public'])): ?>
                            <span class="ml-1 text-xs text-gray-400">(Ẩn giá)</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3">
                        <?php if (!empty($p['is_sale']) && !empty($p['sale_percent'])): ?>
                            <span class="px-2 py-0.5 rounded bg-red-50 text-red-600 text-xs font-semibold">
                                -<?= (int) $p['sale_percent'] ?>%
                            </span>
                        <?php else: ?>
                            <span class="text-gray-400 text-xs">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="/admin/products/edit/<?= (int) $p['id'] ?>"
                            class="text-blue-600 hover:underline mr-3">Sửa</a>
                        <form method="POST" action="/admin/products/delete/<?= (int) $p['id'] ?>" class="inline"
                            onsubmit="return confirm('Xóa sản phẩm này?');">
                            <button type="submit" class="text-red-600 hover:underline">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
