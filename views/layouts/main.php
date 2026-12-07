<?php
$schemaData = [
    '@context' => 'https://schema.org',
    '@type' => 'FurnitureStore',
    'name' => $site['brand'],
    'url' => $site['website_url'],
    'logo' => rtrim($site['website_url'], '/') . '/assets/images/logo.jpg',
    'image' => $ogImage,
    'description' => $site['description'],
    'telephone' => '+84' . ltrim($site['hotline_tel'], '0'),
    'email' => $site['email'],
    'address' => [
        '@type' => 'PostalAddress',
        'streetAddress' => '140/21 Hẻm 154 Phùng Khắc Khoan, Khu Phố 3, Hố Nai',
        'addressLocality' => 'Biên Hòa',
        'addressRegion' => 'Đồng Nai',
        'addressCountry' => 'VN',
    ],
];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="robots" content="<?= htmlspecialchars($metaRobots, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="canonical" href="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <link rel="icon" type="image/png" href="<?= htmlspecialchars($site['favicon'], ENT_QUOTES, 'UTF-8') ?>">

    <!-- Open Graph (Facebook / Zalo) -->
    <meta property="og:locale" content="vi_VN">
    <meta property="og:type" content="<?= htmlspecialchars($ogType, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:site_name" content="<?= htmlspecialchars($site['brand'], ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:url" content="<?= htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') ?>">
    <meta property="og:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8') ?>">

    <script type="application/ld+json">
        <?= json_encode($schemaData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>
    </script>

    <link rel="preload" href="<?= '/assets/css/style.css' ?>" as="style">
    <link rel="stylesheet" href="<?= '/assets/css/style.css' ?>">
    <link rel="preload" href="<?= '/assets/css/components/header.css' ?>" as="style">
    <link rel="stylesheet" href="<?= '/assets/css/components/header.css' ?>">
    <link rel="stylesheet" href="<?= '/assets/css/components/footer.css' ?>">
    <?php foreach (array_unique($pageStyles) as $stylePath): ?>
        <link rel="stylesheet" href="<?= $stylePath ?>">
    <?php endforeach; ?>

    <link rel="stylesheet" href="<?= '/assets/css/responsive/mini-pc.css' ?>">
    <link rel="stylesheet" href="<?= '/assets/css/responsive/tablet.css' ?>">
    <link rel="stylesheet" href="<?= '/assets/css/responsive/mobile.css' ?>">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="<?= '/assets/js/header.js' ?>" defer></script>
    <?php foreach (array_unique($pageScripts) as $scriptPath): ?>
        <script src="<?= $scriptPath ?>" defer></script>
    <?php endforeach; ?>
</head>

<body>
    <header>
        <?php require __DIR__ . '/header.php'; ?>
    </header>

    <main>
        <?= $pageContent ?>
    </main>

    <footer id="footer">
        <?php require __DIR__ . '/footer.php'; ?>
    </footer>
</body>

</html>
