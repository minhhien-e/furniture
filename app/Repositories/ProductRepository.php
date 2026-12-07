<?php

require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/Interfaces/SluggableRepositoryInterface.php';

class ProductRepository implements SluggableRepositoryInterface
{
    public function getAll(): array
    {
        $products = [];

        $defaultGallery = [
            '/assets/images/image.jpg',
            '/assets/images/categories_1.jpg',
            '/assets/images/about-1.jpg',
            '/assets/images/category.jpg',
        ];

        $defaultShortDescriptions = [
            'Bộ bàn trà gỗ đỏ 2 ghế sở hữu thiết kế tinh tế với đường nét uốn cong mềm mại, kết hợp màu sắc và vân gỗ tự nhiên nổi bật. Bộ sản phẩm gồm 1 bàn trà tròn mặt tròn và 2 ghế tựa lưng được chạm khắc tỉ mỉ, tạo nên tổng thể hài hòa, mang vẻ đẹp mộc mạc nhưng không kém phần sang trọng. Các chi tiết được chế tác đồng bộ, góp phần tôn lên nét đẹp truyền thống và sự ấm áp của nội thất gỗ.',
            'Với kiểu dáng tiện dụng và kết cấu chắc chắn, sản phẩm phù hợp bài trí tại phòng khách, phòng trà hoặc không gian tiếp khách gia đình. Bộ bàn ghế đáp ứng nhu cầu thưởng trà, trò chuyện và thư giãn, đồng thời tạo điểm nhấn thẩm mỹ cho nhiều phong cách bài trí. Sự kết hợp giữa chất liệu gỗ tự nhiên và thiết kế tinh gọn giúp không gian thêm gần gũi, sang trọng, mang lại cảm giác thoải mái và thể hiện gu thẩm mỹ riêng của gia chủ.',
        ];

        $defaultSpecs = [
            ['label' => 'Tên sản phẩm', 'value' => 'Bộ bàn trà gỗ đỏ 2 ghế'],
            ['label' => 'Loại sản phẩm', 'value' => 'Bàn trà / bộ ghế phòng khách'],
            ['label' => 'Số lượng', 'value' => '01 bàn + 02 ghế'],
            ['label' => 'Chất liệu', 'value' => 'Gỗ đỏ'],
            ['label' => 'Màu sắc', 'value' => 'Màu gỗ tự nhiên'],
            ['label' => 'Phong cách', 'value' => 'Hài hòa, sang trọng'],
            ['label' => 'Không gian sử dụng', 'value' => 'Phòng khách, phòng trà, phòng tiếp khách'],
            ['label' => 'Kiểu dáng', 'value' => 'Thiết kế đồng bộ bàn và ghế'],
            ['label' => 'Bề mặt', 'value' => 'Hoàn thiện, nổi bật vân gỗ'],
            ['label' => 'Công năng', 'value' => 'Uống trà, tiếp khách, thư giãn'],
            ['label' => 'Kích thước', 'value' => 'Liên hệ'],
        ];

        $defaultDetailSections = [
            [
                'id' => 'thiet-ke-hai-hoa',
                'title' => 'Thiết kế hài hòa, tiện dụng',
                'content' => 'Bộ sản phẩm gồm bàn trà và 2 ghế thích hợp sử dụng tại nhiều không gian khác nhau trong ngôi nhà. Kích thước gọn gàng giúp sản phẩm dễ sắp xếp và sử dụng trong nhiều diện tích phòng khác nhau.',
                'image' => '/assets/images/image.jpg',
            ],
            [
                'id' => 've-dep-tu-nhien',
                'title' => 'Vẻ đẹp tự nhiên của chất liệu gỗ',
                'content' => 'Bề mặt gỗ giữ được màu sắc và đường vân tự nhiên, tạo cảm giác ấm áp và gần gũi. Các chi tiết được hoàn thiện chỉn chu, góp phần tăng thêm thẩm mỹ và giá trị sử dụng của sản phẩm.',
                'image' => '/assets/images/about-1.jpg',
            ],
            [
                'id' => 'bao-quan-va-su-dung',
                'title' => 'Hướng dẫn sử dụng và bảo quản',
                'content' => 'Đặt sản phẩm ở nơi khô ráo, tránh ánh nắng trực tiếp kéo dài và lau chùi định kỳ bằng khăn mềm khô để giữ bề mặt gỗ luôn sáng bóng, bền đẹp theo thời gian.',
                'image' => '/assets/images/categories_1.jpg',
            ],
        ];

        for ($i = 1; $i <= 28; $i++) {
            $isPricePublic = ($i % 3 === 0);
            $isSale = ($i % 4 !== 0);
            $salePercent = $isSale ? 20 : 0;

            $products[] = new Product(
                $i,
                'Bộ Bàn Trà Gỗ Đỏ 2 Ghế',
                'bo-ban-tra-go-do-2-ghe-' . $i,
                '/assets/images/image.jpg',
                15000000,
                $isPricePublic,
                $isSale,
                $salePercent,
                ['Phòng khách', 'Bàn trà'],
                'phong-khach',
                true,
                $defaultGallery,
                $defaultShortDescriptions,
                $defaultSpecs,
                $defaultDetailSections
            );
        }

        return $products;
    }

    public function findById(int $id): ?Product
    {
        foreach ($this->getAll() as $product) {
            if ($product->getId() === $id) {
                return $product;
            }
        }
        return null;
    }

    public function findBySlug(string $slug): ?Product
    {
        foreach ($this->getAll() as $product) {
            if ($product->getSlug() === $slug) {
                return $product;
            }
        }
        return null;
    }

    public function getSaleProducts(int $limit = 8): array
    {
        $result = array_values(array_filter(
            $this->getAll(),
            fn($product) => $product->isSale()
        ));

        return array_slice($result, 0, $limit);
    }

    public function getFeaturedProducts(int $limit = 8): array
    {
        $result = array_values(array_filter(
            $this->getAll(),
            fn($product) => $product->isFeatured()
        ));

        return array_slice($result, 0, $limit);
    }

    public function getByCategory(string $categorySlug, ?int $limit = 6): array
    {
        $result = array_values(array_filter(
            $this->getAll(),
            fn($product) => $product->getCategorySlug() === $categorySlug
        ));

        if (empty($result)) {
            $result = $this->getAll();
        }

        return $limit === null ? $result : array_slice($result, 0, $limit);
    }

    public function paginate(?string $categorySlug = null, int $offset = 0, int $limit = 12): array
    {
        $offset = max(0, $offset);
        $limit = max(1, min(48, $limit));

        $all = $categorySlug !== null
            ? $this->getByCategory($categorySlug, null)
            : $this->getAll();

        $total = count($all);
        $items = array_slice($all, $offset, $limit);
        $nextOffset = $offset + count($items);

        return [
            'items' => $items,
            'total' => $total,
            'offset' => $offset,
            'limit' => $limit,
            'nextOffset' => $nextOffset,
            'remaining' => max(0, $total - $nextOffset),
        ];
    }
}
