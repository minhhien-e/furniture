<?php
$reviewName = $review['name'] ?? 'Nguyễn Minh Anh';
$reviewContent = $review['content'] ?? 'Sản phẩm đẹp, gỗ chắc chắn và hoàn thiện khá kỹ. Đội ngũ tư vấn nhiệt tình, hỗ trợ nhanh và sản phẩm thực tế đúng như mong đợi';
$reviewAvatar = $review['avatar'] ?? '';
$reviewRating = (int) ($review['rating'] ?? 5);
?>
<article class="relative pt-8 w-full h-full flex flex-col">
    <!-- Avatar tròn nổi phía góc trên trái -->
    <div
        class="absolute top-0 left-6 z-10 w-16 h-16 rounded-full bg-gray-200 border-2 border-white overflow-hidden shadow-sm">
        <?php if ($reviewAvatar !== ''): ?>
            <img src="<?= htmlspecialchars($reviewAvatar, ENT_QUOTES, 'UTF-8') ?>"
                alt="Khách hàng <?= htmlspecialchars($reviewName, ENT_QUOTES, 'UTF-8') ?>" width="64" height="64"
                title="Ảnh đại diện khách hàng <?= htmlspecialchars($reviewName, ENT_QUOTES, 'UTF-8') ?>"
                loading="lazy" decoding="async" class="w-full h-full object-cover" />
        <?php endif; ?>
    </div>

    <!-- Khung nội dung đánh giá -->
    <div class="relative flex-1 bg-white/90 backdrop-blur-sm rounded-xl px-8 pt-6 pb-10 text-center shadow-sm">
        <!-- Dãy sao đánh giá -->
        <div class="flex items-center justify-center gap-1.5" aria-label="Đánh giá <?= $reviewRating ?> trên 5 sao">
            <?php for ($i = 0; $i < $reviewRating; $i++): ?>
                <img src="/assets/images/icons/star.svg" alt="Ngôi sao đánh giá" title="Ngôi sao đánh giá" width="21" height="20" loading="lazy" decoding="async"
                    class="w-5 h-5" />
            <?php endfor; ?>
        </div>

        <!-- Tên khách hàng -->
        <h3 class="mt-4 text-base font-bold">
            <?= htmlspecialchars($reviewName, ENT_QUOTES, 'UTF-8') ?>
        </h3>

        <!-- Nội dung nhận xét -->
        <blockquote class="mt-4 text-sm text-gray-600 leading-relaxed max-w-md mx-auto">
            <?= htmlspecialchars($reviewContent, ENT_QUOTES, 'UTF-8') ?>
        </blockquote>

        <!-- Icon ngoặc kép trên trái & dưới phải -->
        <img src="/assets/images/icons/quote.svg" alt="Dấu ngoặc kép" title="Dấu ngoặc kép" width="31" height="22" loading="lazy" decoding="async"
            aria-hidden="true" class="absolute top-16 left-8 w-7 h-auto -scale-x-100 pointer-events-none" />
        <img src="/assets/images/icons/quote.svg" alt="Dấu ngoặc kép" title="Dấu ngoặc kép" width="31" height="22" loading="lazy" decoding="async"
            aria-hidden="true" class="absolute bottom-4 right-8 w-7 h-auto pointer-events-none" />
    </div>
</article>
