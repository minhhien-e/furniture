<div class="space-y-6 max-w-4xl">
    <!-- 1. Thông tin website & Liên hệ -->
    <section class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-base font-bold text-[#233333] pb-3 border-b border-gray-100">
            1. Thông tin website &amp; Liên hệ
        </h2>
        <form method="POST" action="/admin/settings/save" class="mt-4 space-y-4">
            <input type="hidden" name="section" value="site_info" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Tên thương hiệu</label>
                    <input type="text" name="brand" value="<?= htmlspecialchars($siteInfo['brand'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Năm bản quyền</label>
                    <input type="text" name="copyright_year" value="<?= htmlspecialchars($siteInfo['copyright_year'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tiêu đề SEO mặc định (Title)</label>
                <input type="text" name="title" value="<?= htmlspecialchars($siteInfo['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Mô tả SEO mặc định (Meta Description)</label>
                <textarea name="description" rows="2"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm"><?= htmlspecialchars($siteInfo['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Thanh thông báo trên cùng (Topbar)</label>
                <input type="text" name="topbar" value="<?= htmlspecialchars($siteInfo['topbar'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Hotline hiển thị</label>
                    <input type="text" name="hotline_display" value="<?= htmlspecialchars($siteInfo['hotline_display'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Số điện thoại gọi (chỉ số)</label>
                    <input type="text" name="hotline_tel" value="<?= htmlspecialchars($siteInfo['hotline_tel'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Địa chỉ</label>
                <input type="text" name="address" value="<?= htmlspecialchars($siteInfo['address'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($siteInfo['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tên miền hiển thị</label>
                    <input type="text" name="website" value="<?= htmlspecialchars($siteInfo['website'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">URL đầy đủ</label>
                    <input type="url" name="website_url" value="<?= htmlspecialchars($siteInfo['website_url'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
            </div>

            <button type="submit" class="px-5 py-2 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
                Lưu thông tin liên hệ
            </button>
        </form>
    </section>

    <!-- 2. Nội dung Về chúng tôi -->
    <section class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-base font-bold text-[#233333] pb-3 border-b border-gray-100">
            2. Khối Về chúng tôi (Trang chủ &amp; Giới thiệu)
        </h2>
        <form method="POST" action="/admin/settings/save" enctype="multipart/form-data" class="mt-4 space-y-4">
            <input type="hidden" name="section" value="about_content" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nhãn phụ (Eyebrow)</label>
                    <input type="text" name="eyebrow" value="<?= htmlspecialchars($aboutContent['eyebrow'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Chữ nút bấm</label>
                    <input type="text" name="button_label" value="<?= htmlspecialchars($aboutContent['button_label'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tiêu đề chính</label>
                <input type="text" name="heading" value="<?= htmlspecialchars($aboutContent['heading'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Các đoạn nội dung (mỗi dòng 1 đoạn)</label>
                <textarea name="paragraphs" rows="5"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm"><?= htmlspecialchars(implode("\n", $aboutContent['paragraphs'] ?? []), ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Ảnh minh họa</label>
                <?php if (!empty($aboutContent['image'])): ?>
                    <img src="<?= htmlspecialchars($aboutContent['image'], ENT_QUOTES, 'UTF-8') ?>" alt=""
                        class="w-24 h-24 rounded object-cover mb-2 border border-gray-200" />
                <?php endif; ?>
                <input type="file" name="about_image" accept="image/*" class="text-sm w-full" />
            </div>

            <button type="submit" class="px-5 py-2 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
                Lưu khối Về chúng tôi
            </button>
        </form>
    </section>

    <!-- 3. Khối Từ khóa SEO -->
    <section class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-base font-bold text-[#233333] pb-3 border-b border-gray-100">
            3. Khối Từ khóa tìm kiếm &amp; SEO (Trang chủ)
        </h2>
        <form method="POST" action="/admin/settings/save" class="mt-4 space-y-4">
            <input type="hidden" name="section" value="seo_keywords" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Tiêu đề khối</label>
                    <input type="text" name="heading" value="<?= htmlspecialchars($seoSection['heading'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Chữ nút mở rộng</label>
                    <input type="text" name="button_label" value="<?= htmlspecialchars($seoSection['button_label'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Danh sách từ khóa (ngăn cách bằng dấu phẩy)</label>
                <textarea name="keywords" rows="2"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm"><?= htmlspecialchars(implode(', ', $seoSection['keywords'] ?? []), ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Đoạn giới thiệu SEO</label>
                <textarea name="intro" rows="3"
                    class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm"><?= htmlspecialchars($seoSection['intro'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <button type="submit" class="px-5 py-2 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
                Lưu khối SEO
            </button>
        </form>
    </section>
</div>
