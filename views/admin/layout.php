<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($adminTitle ?? 'Quản trị', ENT_QUOTES, 'UTF-8') ?> | Đồ Gỗ Lâm Thành Bình</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="/assets/images/logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen flex">
    <!-- Sidebar -->
    <aside class="w-60 bg-[#233333] text-white shrink-0 hidden md:flex flex-col">
        <div class="p-5 border-b border-white/10 flex items-center gap-3">
            <img src="/assets/images/logo.png" alt="Logo" width="40" height="40" class="w-10 h-10 object-contain" />
            <div>
                <p class="text-sm font-bold leading-tight">Lâm Thành Bình</p>
                <p class="text-xs text-[#E9D1AC]">Trang quản trị</p>
            </div>
        </div>

        <nav class="p-3 space-y-1 flex-1 text-sm">
            <a href="/admin/products"
                class="block px-4 py-2.5 rounded-lg <?= ($activeMenu ?? '') === 'products' ? 'bg-[#E9D1AC] text-[#233333] font-semibold' : 'hover:bg-white/10' ?>">
                Quản lý sản phẩm
            </a>
            <a href="/admin/categories"
                class="block px-4 py-2.5 rounded-lg <?= ($activeMenu ?? '') === 'categories' ? 'bg-[#E9D1AC] text-[#233333] font-semibold' : 'hover:bg-white/10' ?>">
                Quản lý danh mục
            </a>
            <a href="/admin/news"
                class="block px-4 py-2.5 rounded-lg <?= ($activeMenu ?? '') === 'news' ? 'bg-[#E9D1AC] text-[#233333] font-semibold' : 'hover:bg-white/10' ?>">
                Quản lý tin tức
            </a>
            <a href="/admin/reviews"
                class="block px-4 py-2.5 rounded-lg <?= ($activeMenu ?? '') === 'reviews' ? 'bg-[#E9D1AC] text-[#233333] font-semibold' : 'hover:bg-white/10' ?>">
                Quản lý đánh giá
            </a>
            <a href="/admin/settings"
                class="block px-4 py-2.5 rounded-lg <?= ($activeMenu ?? '') === 'settings' ? 'bg-[#E9D1AC] text-[#233333] font-semibold' : 'hover:bg-white/10' ?>">
                Cài đặt website
            </a>
            <a href="/admin/about"
                class="block px-4 py-2.5 rounded-lg <?= ($activeMenu ?? '') === 'about' ? 'bg-[#E9D1AC] text-[#233333] font-semibold' : 'hover:bg-white/10' ?>">
                Trang giới thiệu
            </a>
        </nav>

        <div class="p-4 border-t border-white/10 text-xs">
            <a href="/" target="_blank" class="text-[#E9D1AC] hover:underline">&larr; Xem website</a>
        </div>
    </aside>

    <!-- Main -->
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between gap-4">
            <h1 class="text-lg font-bold text-[#233333]">
                <?= htmlspecialchars($adminTitle ?? 'Quản trị', ENT_QUOTES, 'UTF-8') ?>
            </h1>
            <div class="flex items-center gap-3 text-xs">
                <span class="px-2.5 py-1 rounded-full <?= !empty($dbConnected) ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-800' ?>">
                    <?= !empty($dbConnected) ? 'DB: Đã kết nối' : 'DB: Chế độ dữ liệu mẫu' ?>
                </span>
                <a href="/admin/products" class="md:hidden underline">Sản phẩm</a>
                <a href="/admin/categories" class="md:hidden underline">Danh mục</a>
                <a href="/admin/news" class="md:hidden underline">Tin tức</a>
                <a href="/admin/reviews" class="md:hidden underline">Đánh giá</a>
                <a href="/admin/settings" class="md:hidden underline">Cài đặt</a>
                <a href="/admin/about" class="md:hidden underline">Giới thiệu</a>
            </div>
        </header>

        <main class="p-6 flex-1">
            <?php if (!empty($flashSuccess)): ?>
                <div class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm">
                    <?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($flashError)): ?>
                <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
                    <?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?= $adminContent ?>
        </main>
    </div>
</body>

</html>
