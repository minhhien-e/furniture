<?php

require_once __DIR__ . '/ContentRepository.php';

class SiteRepository
{
    public function __construct(private ContentRepository $content = new ContentRepository())
    {
    }

    public function saveSetting(string $section, array $values): void
    {
        $this->content->save($section, $values);
    }

    public function getSiteInfo(): array
    {
        return $this->content->get('site', [
            'brand' => 'Đồ Gỗ Lâm Thành Bình',
            'title' => 'Đồ Gỗ Lâm Thành Bình – Nội Thất Gỗ Tự Nhiên Cao Cấp Tại Đồng Nai',
            'description' => 'Đồ Gỗ Lâm Thành Bình chuyên cung cấp nội thất gỗ tự nhiên cao cấp: salon, bàn trà, phòng khách, phòng ngủ, phòng thờ, phòng ăn bền đẹp, giá tốt tại Đồng Nai.',
            'og_image' => '/assets/images/about-1.jpg',
            'favicon' => '/assets/images/logo.jpg',
            'topbar' => 'Tinh Hoa Từ Gỗ Kiến Tạo Không Gian Sống Bền Đẹp Theo Thời Gian.',
            'hotline_display' => '0829 598 539',
            'hotline_tel' => '0829598539',
            'address' => '140/21 Hẻm 154 Phùng Khắc Khoan, Khu Phố 3, Hố Nai, TP. Đồng Nai',
            'email' => 'dothanhdat387@gmail.com',
            'website' => 'dogolamthanhbinh.com',
            'website_url' => 'https://dogolamthanhbinh.com',
            'copyright_year' => '2026',
        ]);
    }

    public function getNavItems(string $currentPath = '/', ?string $activeKey = null): array
    {
        $items = $this->content->get('navigation', [
            ['key' => 'home', 'label' => 'Trang chủ', 'url' => '/'],
            ['key' => 'about', 'label' => 'Giới thiệu', 'url' => '/gioi-thieu'],
            ['key' => 'sale', 'label' => 'Sản phẩm khuyến mãi', 'url' => '/#product-sale'],
            ['key' => 'wholesale', 'label' => 'Mua sỉ', 'url' => '#'],
            ['key' => 'policy', 'label' => 'Bảo hành & Chính sách', 'url' => '#'],
            ['key' => 'news', 'label' => 'Tin tức', 'url' => '#'],
            ['key' => 'contact', 'label' => 'Liên hệ', 'url' => '/#footer'],
        ]);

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
        return $this->content->get('policies', [
            ['label' => 'Chính sách bảo hành', 'url' => '#'],
            ['label' => 'Chính sách đổi trả', 'url' => '#'],
            ['label' => 'Chính sách giao hàng', 'url' => '#'],
            ['label' => 'Chính sách thanh toán', 'url' => '#'],
            ['label' => 'Chính sách bảo mật', 'url' => '#'],
            ['label' => 'Chính sách kiểm hàng', 'url' => '#'],
        ]);
    }

    public function getSocialLinks(): array
    {
        return $this->content->get('social', [
            ['label' => 'Facebook', 'icon' => '/assets/images/icons/facebook.svg', 'url' => '#'],
            ['label' => 'Messenger', 'icon' => '/assets/images/icons/message.svg', 'url' => '#'],
            ['label' => 'Instagram', 'icon' => '/assets/images/icons/instagram.svg', 'url' => '#'],
            ['label' => 'YouTube', 'icon' => '/assets/images/icons/youtube.svg', 'url' => '#'],
            ['label' => 'Zalo', 'icon' => '/assets/images/icons/zalo.svg', 'url' => '#'],
        ]);
    }

    public function getAboutContent(): array
    {
        return $this->content->get('about', [
            'eyebrow' => 'Về chúng tôi',
            'heading' => 'Giá trị từ gỗ, tinh hoa trong từng đường nét',
            'watermark' => 'FURNITURE',
            'image' => '/assets/images/about-1.jpg',
            'decor_image' => '/assets/images/about-2.jpg',
            'button_label' => 'Xem thêm về chúng tôi',
            'extra_story' => 'Với hơn 20 năm gắn bó cùng nghề mộc truyền thống tại Đồng Nai, Đồ Gỗ Lâm Thành Bình không ngừng cải tiến kỹ thuật chế tác, tuyển chọn nguồn gỗ tự nhiên đạt chuẩn và đặt sự hài lòng của khách hàng làm thước đo cao nhất cho mỗi sản phẩm xuất xưởng. Từ bộ bàn ghế phòng khách, bàn ăn gia đình đến nội thất phòng ngủ và phòng thờ, mỗi thiết kế đều mang đậm dấu ấn tinh tế, bền bỉ và ấm cúng theo thời gian.',
            'paragraphs' => [
                'Đồ Gỗ Lâm Thanh Bình hướng đến việc mang những sản phẩm đồ gỗ chất lượng vào không gian sống, nơi vẻ đẹp tự nhiên của gỗ hòa cùng phong cách nội thất hiện đại và truyền thống. Mỗi sản phẩm được lựa chọn và hoàn thiện với sự chú trọng đến chất liệu, kiểu dáng và tính ứng dụng, tạo nên những món nội thất vừa đẹp mắt vừa phù hợp với nhu cầu sử dụng thực tế.',
                'Với sự kết hợp giữa kinh nghiệm trong lĩnh vực đồ gỗ và quá trình chế tác tỉ mỉ, Lâm Thanh Bình chú trọng từng chi tiết trong mỗi sản phẩm. Từ đường nét, kết cấu đến bề mặt hoàn thiện đều được chăm chút nhằm giữ được vẻ đẹp đặc trưng của chất liệu gỗ, đồng thời mang đến cảm giác chắc chắn, hài hòa và bền đẹp khi sử dụng lâu dài.',
                'Không chỉ đơn thuần là sản phẩm nội thất, mỗi món đồ gỗ còn góp phần tạo nên dấu ấn riêng cho không gian và thể hiện gu thẩm mỹ của gia chủ. Đồ Gỗ Lâm Thanh Bình luôn hướng đến những giá trị bền vững, đề cao vẻ đẹp mộc mạc, tinh tế và đồng hành cùng khách hàng trong việc kiến tạo không gian sống ấm cúng, tiện nghi và có giá trị theo thời gian.',
            ],
        ]);
    }

    public function getSeoKeywordsSection(): array
    {
        return $this->content->get('seo', [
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
        ]);
    }

    public function getAboutStatistics(): array
    {
        return $this->content->get('about-statistics', [
            'heading' => 'NHỮNG CON SỐ ẤN TƯỢNG',
            'subtitle' => 'Kiến tạo không gian sống bền đẹp.',
            'image' => '/assets/images/conso.jpg',
            'items' => [
                ['value' => '20+', 'label' => 'Năm kinh nghiệm'],
                ['value' => '500+', 'label' => 'Sản phẩm đồ gỗ'],
                ['value' => '1000+', 'label' => 'Khách hàng tin chọn'],
            ],
        ]);
    }

    public function getAboutVision(): array
    {
        return $this->content->get('about-vision', [
            'vision' => [
                'title' => 'TẦM NHÌN',
                'description' => 'Trở thành thương hiệu đồ gỗ uy tín, mang đến những sản phẩm chất lượng, tinh tế và bền đẹp, phù hợp với nhiều không gian sống.',
            ],
            'mission' => [
                'title' => 'SỨ MỆNH',
                'description' => 'Cung cấp các sản phẩm đồ gỗ chất lượng, chú trọng từng chi tiết và đáp ứng nhu cầu thực tế, góp phần kiến tạo không gian sống đẹp, tiện nghi và bền vững.',
            ],
            'background_image' => '/assets/images/background_tamnhin.jpg',
            'curtain_image' => '/assets/images/tamnhin.jpg',
        ]);
    }

    public function getAboutValues(): array
    {
        return $this->content->get('about-values', [
            'subtitle' => 'Furniture',
            'title' => 'GIÁ TRỊ CỐT LÕI',
            'image' => '/assets/images/cotloi.jpg',
            'items' => [
                [
                    'icon' => '/assets/images/icons/check.svg',
                    'title' => 'Chất Lượng Tạo Nên Giá Trị',
                    'description' => 'Đề cao chất lượng từ khâu lựa chọn chất liệu, chế tác đến từng chi tiết hoàn thiện, đảm bảo sản phẩm đẹp và bền theo thời gian.',
                ],
                [
                    'icon' => '/assets/images/icons/healthy.svg',
                    'title' => 'Tận Tâm Trong Từng Trải Nghiệm',
                    'description' => 'Luôn lắng nghe nhu cầu, tư vấn giải pháp phù hợp và hỗ trợ khách hàng chu đáo trong suốt quá trình lựa chọn sản phẩm.',
                ],
                [
                    'icon' => '/assets/images/icons/bling.svg',
                    'title' => 'Tinh Tế Trong Từng Đường Nét',
                    'description' => 'Chú trọng kiểu dáng, đường nét và sự hài hòa, tạo nên sản phẩm đẹp, tiện dụng và phù hợp không gian.',
                ],
                [
                    'icon' => '/assets/images/icons/eye.svg',
                    'title' => 'Uy Tín Tạo Dựng Niềm Tin',
                    'description' => 'Minh bạch trong sản phẩm và dịch vụ, lấy sự hài lòng của khách hàng làm nền tảng để xây dựng mối quan hệ lâu dài.',
                ],
            ],
        ]);
    }

    public function getAboutHistory(): array
    {
        return $this->content->get('about-history', [
            'milestones' => [
                [
                    'year' => '2005',
                    'title' => 'HÀNH TRÌNH TỪ MỘT XƯỞNG MỘC NHỎ ĐẾN THƯƠNG HIỆU ĐỒ GỖ',
                    'description' => 'Đồ Gỗ Lâm Thành Bình khởi đầu từ niềm đam mê với chất liệu gỗ tự nhiên và mong muốn tạo ra những sản phẩm nội thất bền đẹp, gần gũi cho mỗi gia đình. Từ những ngày đầu còn nhiều khó khăn, từng sản phẩm đều được chăm chút tỉ mỉ với tinh thần làm nghề nghiêm túc và chữ tín đặt lên hàng đầu.',
                    'image' => '/assets/images/background_form.jpg',
                ],
                [
                    'year' => '2010',
                    'title' => 'MỞ RỘNG XƯỞNG SẢN XUẤT VÀ ĐA DẠNG MẪU MÃ',
                    'description' => 'Không ngừng học hỏi và nâng cao tay nghề, xưởng mở rộng quy mô sản xuất, đầu tư thêm máy móc hỗ trợ chế tác nhằm mang đến nhiều dòng sản phẩm phong phú hơn cho phòng khách, phòng ngủ, phòng thờ và phòng ăn.',
                    'image' => '/assets/images/about-1.jpg',
                ],
                [
                    'year' => '2015',
                    'title' => 'CHUẨN HÓA QUY TRÌNH HOÀN THIỆN VÀ BẢO HÀNH',
                    'description' => 'Thiết lập quy trình chọn lọc gỗ đầu vào nghiêm ngặt, xử lý chống cong vênh, mối mọt và hoàn thiện bề mặt sắc nét. Đồng thời xây dựng chính sách bảo hành minh bạch, đồng hành lâu dài cùng khách hàng.',
                    'image' => '/assets/images/banner.jpg',
                ],
                [
                    'year' => '2020',
                    'title' => 'KẾT HỢP NÉT ĐẸP TRUYỀN THỐNG VÀ PHONG CÁCH HIỆN ĐẠI',
                    'description' => 'Ra mắt nhiều bộ sưu tập nội thất gỗ kết hợp hài hòa giữa đường nét chạm khắc truyền thống và thiết kế tối giản hiện đại, đáp ứng xu hướng không gian sống tiện nghi của gia đình Việt.',
                    'image' => '/assets/images/background_tamnhin.jpg',
                ],
                [
                    'year' => '2025',
                    'title' => 'KHẲNG ĐỊNH VỊ THẾ THƯƠNG HIỆU ĐỒ GỖ UY TÍN',
                    'description' => 'Phục vụ hơn 1.000 khách hàng và hàng trăm công trình nội thất gỗ tại Đồng Nai và khu vực lân cận, tiếp tục giữ vững giá trị cốt lõi: Chất lượng – Tận tâm – Tinh tế – Uy tín.',
                    'image' => '/assets/images/why.jpg',
                ],
            ],
        ]);
    }
}
