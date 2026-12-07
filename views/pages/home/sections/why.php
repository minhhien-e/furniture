<div class="why-section bg-white">
    <!-- Phần 1: Banner nền ảnh why.jpg + section_heading + chữ cắt nền LEGACY -->
    <div class="why-banner">
        <div class="page-container pt-8 md:pt-12 text-white">
            <?php
            $sectionSubtitle = 'Furniture';
            $sectionTitle = 'TẠI SAO CHỌN ĐỒ GỖ LÂM THANH BÌNH';
            require __DIR__ . '/../../../components/ui/section_heading.php';
            ?>
        </div>

        <div class="why-legacy-mask">
            <div class="why-legacy-text" aria-hidden="true">LEGACY</div>
        </div>
    </div>

    <!-- Phần 2: Danh sách 4 lý do -->
    <div class="page-container py-10 md:py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            <?php foreach ($whyItems as $item): ?>
                <?php require __DIR__ . '/../../../components/cards/why_item.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</div>
