<div class="flex items-center gap-4">
    <div
        class="w-14 h-14 shrink-0 rounded-full bg-[#E9D1AC]/70 flex items-center justify-center text-lg font-semibold">
        <?= htmlspecialchars($item['number'], ENT_QUOTES, 'UTF-8') ?>
    </div>
    <div>
        <h3 class="text-sm md:text-base font-bold leading-snug">
            <?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?>
        </h3>
        <p class="mt-1 text-xs md:text-sm text-gray-600 leading-relaxed">
            <?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?>
        </p>
    </div>
</div>
