<?php

class SiteRepository
{
    public function getSiteInfo(): array
    {
        return [
            'brand' => 'Đồ Gỗ Lâm Thành Bình',
            'title' => 'Đồ Gỗ Lâm Thành Bình – Nội Thất Gỗ Tự Nhiên Cao Cấp Tại Đồng Nai',
            'description' => 'Đồ Gỗ Lâm Thành Bình chuyên cung cấp nội thất gỗ tự nhiên cao cấp: salon, bàn trà, phòng khách, phòng ngủ, phòng thờ, phòng ăn bền đẹp, giá tốt tại Đồng Nai.',
            'og_image' => '/assets/images/about-1.png',
            'favicon' => '/assets/images/logo.png',
            'topbar' => 'Tinh Hoa Từ Gỗ Kiến Tạo Không Gian Sống Bền Đẹp Theo Thời Gian.',
            'hotline_display' => '0829 598 539',
            'hotline_tel' => '0829598539',
            'address' => '140/21 Hẻm 154 Phùng Khắc Khoan, Khu Phố 3, Hố Nai, TP. Đồng Nai',
            'email' => 'dothanhdat387@gmail.com',
            'website' => 'dogolamthanhbinh.com',
            'website_url' => 'https://dogolamthanhbinh.com',
            'copyright_year' => '2026',
        ];
    }

    public function getNavItems(string $currentPath = '/', ?string $activeKey = null): array
    {
        $items = [
            ['key' => 'home', 'label' => 'Trang chủ', 'url' => '/'],
            ['key' => 'about', 'label' => 'Giới thiệu', 'url' => '/#about'],
            ['key' => 'sale', 'label' => 'Sản phẩm khuyến mãi', 'url' => '/#product-sale'],
            ['key' => 'wholesale', 'label' => 'Mua sỉ', 'url' => '#'],
            ['key' => 'policy', 'label' => 'Bảo hành & Chính sách', 'url' => '#'],
            ['key' => 'news', 'label' => 'Tin tức', 'url' => '#'],
            ['key' => 'contact', 'label' => 'Liên hệ', 'url' => '/#footer'],
        ];

        foreach ($items as &$item) {
            if ($activeKey !== null) {
                $item['active'] = ($item['key'] === $activeKey);
                continue;
            }

            $url = $item['url'];
            if ($url === '#' || str_contains($url, '#')) {
                $item['active'] = false;
            } elseif ($url === '/') {
                $item['active'] = ($currentPath === '/');
            } else {
                $item['active'] = ($currentPath === $url || str_starts_with($currentPath, $url . '/'));
            }
        }
        unset($item);

        return $items;
    }

    public function getPolicies(): array
    {
        return [
            ['label' => 'Chính sách bảo hành', 'url' => '#'],
            ['label' => 'Chính sách đổi trả', 'url' => '#'],
            ['label' => 'Chính sách giao hàng', 'url' => '#'],
            ['label' => 'Chính sách thanh toán', 'url' => '#'],
            ['label' => 'Chính sách bảo mật', 'url' => '#'],
            ['label' => 'Chính sách kiểm hàng', 'url' => '#'],
        ];
    }

    public function getSocialLinks(): array
    {
        return [
            ['label' => 'Facebook', 'icon' => '/assets/images/icons/facebook.svg', 'url' => '#'],
            ['label' => 'Messenger', 'icon' => '/assets/images/icons/message.svg', 'url' => '#'],
            ['label' => 'Instagram', 'icon' => '/assets/images/icons/instagram.svg', 'url' => '#'],
            ['label' => 'YouTube', 'icon' => '/assets/images/icons/youtube.svg', 'url' => '#'],
            ['label' => 'Zalo', 'icon' => '/assets/images/icons/zalo.svg', 'url' => '#'],
        ];
    }

    public function getAboutContent(): array
    {
        return [
            'eyebrow' => 'Về chúng tôi',
            'heading' => 'Giá trị từ gỗ, tinh hoa trong từng đường nét',
            'watermark' => 'FURNITURE',
            'image' => '/assets/images/about-1.png',
            'decor_image' => '/assets/images/about-2.png',
            'button_label' => 'Xem thêm về chúng tôi',
            'paragraphs' => [
                'Đồ Gỗ Lâm Thanh Bình hướng đến việc mang những sản phẩm đồ gỗ chất lượng vào không gian sống, nơi vẻ đẹp tự nhiên của gỗ hòa cùng phong cách nội thất hiện đại và truyền thống. Mỗi sản phẩm được lựa chọn và hoàn thiện với sự chú trọng đến chất liệu, kiểu dáng và tính ứng dụng, tạo nên những món nội thất vừa đẹp mắt vừa phù hợp với nhu cầu sử dụng thực tế.',
                'Với sự kết hợp giữa kinh nghiệm trong lĩnh vực đồ gỗ và quá trình chế tác tỉ mỉ, Lâm Thanh Bình chú trọng từng chi tiết trong mỗi sản phẩm. Từ đường nét, kết cấu đến bề mặt hoàn thiện đều được chăm chút nhằm giữ được vẻ đẹp đặc trưng của chất liệu gỗ, đồng thời mang đến cảm giác chắc chắn, hài hòa và bền đẹp khi sử dụng lâu dài.',
                'Không chỉ đơn thuần là sản phẩm nội thất, mỗi món đồ gỗ còn góp phần tạo nên dấu ấn riêng cho không gian và thể hiện gu thẩm mỹ của gia chủ. Đồ Gỗ Lâm Thanh Bình luôn hướng đến những giá trị bền vững, đề cao vẻ đẹp mộc mạc, tinh tế và đồng hành cùng khách hàng trong việc kiến tạo không gian sống ấm cúng, tiện nghi và có giá trị theo thời gian.',
            ],
        ];
    }

    public function getSeoKeywordsSection(): array
    {
        return [
            'heading' => 'Mọi người tìm kiếm nhiều:',
            'keywords' => [
                'Nội thất phòng ngủ',
                'Nội thất phòng khách',
                'Nội thất gỗ',
                'Bàn ghế gỗ',
                'Bàn ăn gỗ',
                'Bàn trà gỗ',
                'Ghế gỗ',
                'Tủ gỗ',
                'Kệ gỗ',
                'Đồ gỗ nội thất',
                'Giường gỗ',
                'Gỗ tự nhiên',
                'Đồ gỗ cao cấp',
                'Đồ gỗ thủ công',
                'Nội thất gỗ tự nhiên',
                'Thiết kế nội thất gỗ',
            ],
            'intro' => 'Đồ Gỗ Lâm Thanh Bình chuyên cung cấp các sản phẩm đồ gỗ nội thất với thiết kế tinh tế, chất liệu chọn lọc và quy trình hoàn thiện tỉ mỉ. Sản phẩm mang vẻ đẹp tự nhiên của gỗ, kết hợp hài hòa giữa tính thẩm mỹ, công năng và độ bền lâu dài, phù hợp với nhiều không gian sống. Lâm Thanh Bình hướng đến việc kiến tạo những không gian ấm cúng, sang trọng và mang dấu ấn riêng cho mỗi gia đình Việt.',
            'button_label' => 'Xem tất cả bài viết',
            'button_url' => '/tin-tuc',
        ];
    }
}
