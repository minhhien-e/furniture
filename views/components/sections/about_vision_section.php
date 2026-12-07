<?php
$vision = $aboutVision['vision'];
$mission = $aboutVision['mission'];
$visionBg = $aboutVision['background_image'];
$visionCurtain = $aboutVision['curtain_image'];
?>
<div class="about-vision-section">
    <!-- Lớp ảnh phòng khách nền phía dưới -->
    <img src="<?= htmlspecialchars($visionBg, ENT_QUOTES, 'UTF-8') ?>" alt="Không gian phòng khách nội thất gỗ" title="Không gian phòng khách nội thất gỗ" width="2880" height="1400" loading="lazy"
        decoding="async" class="about-vision-bg" aria-hidden="true" />

    <!-- Lớp rèm trắng + sợi dây chia đôi ở giữa đè lên phía trên -->
    <img src="<?= htmlspecialchars($visionCurtain, ENT_QUOTES, 'UTF-8') ?>" alt="Rèm trang trí không gian nội thất" title="Rèm trang trí không gian nội thất" width="2880" height="1728"
        loading="lazy" decoding="async" class="about-vision-curtain" aria-hidden="true" />

    <!-- Nội dung Tầm nhìn & Sứ mệnh nằm trên vùng nền trắng phía trên rèm -->
    <div class="about-vision-content">
        <div class="about-vision-copy">
            <h2 class="about-vision-heading">
                <?= htmlspecialchars($vision['title'], ENT_QUOTES, 'UTF-8') ?>
            </h2>
            <p>
                <?= htmlspecialchars($vision['description'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>

        <div class="about-vision-copy">
            <h2 class="about-vision-heading">
                <?= htmlspecialchars($mission['title'], ENT_QUOTES, 'UTF-8') ?>
            </h2>
            <p>
                <?= htmlspecialchars($mission['description'], ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>
    </div>
</div>
