<?php

require_once __DIR__ . '/../Models/News.php';
require_once __DIR__ . '/Interfaces/SluggableRepositoryInterface.php';

class NewsRepository implements SluggableRepositoryInterface
{
    public function getAll(): array
    {
        return [
            new News(
                1,
                'Cách lựa chọn đồ gỗ phù hợp cho không gian sống',
                'cach-lua-chon-do-go-phu-hop-cho-khong-gian-song',
                '/assets/images/why.png',
                'Gợi ý cách lựa chọn chất liệu, kiểu dáng và kích thước đồ gỗ phù hợp với diện tích, phong cách và nhu cầu sử dụng của từng không gian.'
            ),
            new News(
                2,
                'Những yếu tố quan trọng tạo nên một sản phẩm đồ gỗ chất lượng và bền đẹp',
                'nhung-yeu-to-quan-trong-tao-nen-san-pham-do-go-chat-luong',
                '/assets/images/image.png',
                'Tìm hiểu quy trình tuyển chọn gỗ, xử lý sấy và kỹ thuật mộng ghép giúp sản phẩm nội thất bền vững theo thời gian.'
            ),
            new News(
                3,
                'Bí quyết sử dụng và bảo quản đồ gỗ đúng cách để luôn bền đẹp theo thời gian',
                'bi-quyet-su-dung-va-bao-quan-do-go-dung-cach',
                '/assets/images/about-1.png',
                'Hướng dẫn vệ sinh, tránh ẩm mốc và giữ độ bóng tự nhiên cho các sản phẩm đồ gỗ trong gia đình.'
            ),
            new News(
                4,
                'Những xu hướng nội thất gỗ được yêu thích cho không gian sống hiện đại hiện nay',
                'nhung-xu-huong-noi-that-go-duoc-yeu-thich-hien-nay',
                '/assets/images/why.png',
                'Cập nhật các phong cách thiết kế đồ gỗ tinh giản, ấm cúng đang được nhiều gia chủ lựa chọn.'
            ),
            new News(
                5,
                'Vẻ đẹp tự nhiên và giá trị bền vững của nội thất gỗ trong không gian sống',
                've-dep-tu-nhien-va-gia-tri-ben-vung-cua-noi-that-go',
                '/assets/images/category.png',
                'Khám phá lý do đồ gỗ tự nhiên luôn mang lại sự sang trọng, ấm áp và bền bỉ qua nhiều thế hệ.'
            ),
        ];
    }

    public function findById(int $id): ?News
    {
        foreach ($this->getAll() as $news) {
            if ($news->getId() === $id) {
                return $news;
            }
        }
        return null;
    }

    public function findBySlug(string $slug): ?News
    {
        foreach ($this->getAll() as $news) {
            if ($news->getSlug() === $slug) {
                return $news;
            }
        }
        return null;
    }
}
