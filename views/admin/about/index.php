<div class="space-y-6 max-w-4xl">
    <!-- 1. Những con số ấn tượng -->
    <section class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-base font-bold text-[#233333] pb-3 border-b border-gray-100">
            1. Những con số ấn tượng
        </h2>
        <form method="POST" action="/admin/about/save" enctype="multipart/form-data" class="mt-4 space-y-4">
            <input type="hidden" name="section" value="about-statistics" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Tiêu đề</label>
                    <input type="text" name="heading"
                        value="<?= htmlspecialchars($aboutStatistics['heading'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Mô tả ngắn</label>
                    <input type="text" name="subtitle"
                        value="<?= htmlspecialchars($aboutStatistics['subtitle'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <?php foreach ($aboutStatistics['items'] ?? [] as $item): ?>
                    <div class="p-3 rounded-lg bg-gray-50 border border-gray-200 space-y-2">
                        <input type="text" name="stat_value[]" placeholder="20+"
                            value="<?= htmlspecialchars($item['value'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            class="w-full px-3 py-1.5 border border-gray-300 rounded text-sm font-bold" />
                        <input type="text" name="stat_label[]" placeholder="Năm kinh nghiệm"
                            value="<?= htmlspecialchars($item['label'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            class="w-full px-3 py-1.5 border border-gray-300 rounded text-sm" />
                    </div>
                <?php endforeach; ?>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Ảnh bàn ghế trang trí</label>
                <input type="file" name="stats_image" accept="image/*" class="text-sm w-full" />
            </div>

            <button type="submit" class="px-5 py-2 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
                Lưu Những con số ấn tượng
            </button>
        </form>
    </section>

    <!-- 2. Tầm nhìn & Sứ mệnh -->
    <section class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-base font-bold text-[#233333] pb-3 border-b border-gray-100">
            2. Tầm nhìn &amp; Sứ mệnh
        </h2>
        <form method="POST" action="/admin/about/save" enctype="multipart/form-data" class="mt-4 space-y-4">
            <input type="hidden" name="section" value="about-vision" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block text-sm font-medium">Tiêu đề Tầm nhìn</label>
                    <input type="text" name="vision_title"
                        value="<?= htmlspecialchars($aboutVision['vision']['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                    <textarea name="vision_description" rows="3"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm"><?= htmlspecialchars($aboutVision['vision']['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium">Tiêu đề Sứ mệnh</label>
                    <input type="text" name="mission_title"
                        value="<?= htmlspecialchars($aboutVision['mission']['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                    <textarea name="mission_description" rows="3"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm"><?= htmlspecialchars($aboutVision['mission']['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Ảnh nền phòng khách phía dưới rèm</label>
                <input type="file" name="vision_bg" accept="image/*" class="text-sm w-full" />
            </div>

            <button type="submit" class="px-5 py-2 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
                Lưu Tầm nhìn &amp; Sứ mệnh
            </button>
        </form>
    </section>

    <!-- 3. Giá trị cốt lõi -->
    <section class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-base font-bold text-[#233333] pb-3 border-b border-gray-100">
            3. Giá trị cốt lõi
        </h2>
        <form method="POST" action="/admin/about/save" class="mt-4 space-y-4">
            <input type="hidden" name="section" value="about-values" />

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Nhãn phụ</label>
                    <input type="text" name="subtitle"
                        value="<?= htmlspecialchars($aboutValues['subtitle'] ?? 'Furniture', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tiêu đề chính</label>
                    <input type="text" name="title"
                        value="<?= htmlspecialchars($aboutValues['title'] ?? 'GIÁ TRỊ CỐT LÕI', ENT_QUOTES, 'UTF-8') ?>"
                        class="w-full px-3.5 py-2 border border-gray-300 rounded-lg text-sm" />
                </div>
            </div>

            <div class="space-y-3">
                <?php foreach ($aboutValues['items'] ?? [] as $idx => $val): ?>
                    <div class="p-3 rounded-lg bg-gray-50 border border-gray-200 space-y-2">
                        <input type="hidden" name="value_icon[]"
                            value="<?= htmlspecialchars($val['icon'] ?? '/assets/images/icons/check.svg', ENT_QUOTES, 'UTF-8') ?>" />
                        <input type="text" name="value_title[]"
                            value="<?= htmlspecialchars($val['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            class="w-full px-3 py-1.5 border border-gray-300 rounded text-sm font-semibold" />
                        <textarea name="value_description[]" rows="2"
                            class="w-full px-3 py-1.5 border border-gray-300 rounded text-sm"><?= htmlspecialchars($val['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="px-5 py-2 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
                Lưu Giá trị cốt lõi
            </button>
        </form>
    </section>

    <!-- 4. Lịch sử hình thành -->
    <section class="bg-white rounded-xl border border-gray-200 p-6">
        <h2 class="text-base font-bold text-[#233333] pb-3 border-b border-gray-100">
            4. Lịch sử hình thành
        </h2>
        <form method="POST" action="/admin/about/save" class="mt-4 space-y-4">
            <input type="hidden" name="section" value="about-history" />

            <div class="space-y-3">
                <?php foreach ($aboutHistory['milestones'] ?? [] as $m): ?>
                    <div class="p-3 rounded-lg bg-gray-50 border border-gray-200 space-y-2">
                        <input type="hidden" name="history_image[]"
                            value="<?= htmlspecialchars($m['image'] ?? '/assets/images/about-1.jpg', ENT_QUOTES, 'UTF-8') ?>" />
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                            <input type="text" name="history_year[]" placeholder="Năm"
                                value="<?= htmlspecialchars($m['year'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                class="px-3 py-1.5 border border-gray-300 rounded text-sm font-bold" />
                            <input type="text" name="history_title[]" placeholder="Tiêu đề mốc năm"
                                value="<?= htmlspecialchars($m['title'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                class="sm:col-span-3 px-3 py-1.5 border border-gray-300 rounded text-sm font-semibold" />
                        </div>
                        <textarea name="history_description[]" rows="2"
                            class="w-full px-3 py-1.5 border border-gray-300 rounded text-sm"><?= htmlspecialchars($m['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="px-5 py-2 rounded-lg bg-[#233333] text-white text-sm font-medium hover:opacity-90">
                Lưu Lịch sử hình thành
            </button>
        </form>
    </section>
</div>
