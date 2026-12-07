<?php

require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/Interfaces/SluggableRepositoryInterface.php';

class CategoryRepository implements SluggableRepositoryInterface
{
    public function getAll(): array
    {
        return [
            new Category(1, 'Salon', 'salon', '/assets/images/categories_1.png', 'Không gian ấm cúng, sang trọng từ đồ gỗ tinh tế.', '/assets/images/category.png'),
            new Category(2, 'Phòng khách', 'phong-khach', '/assets/images/categories_1.png', 'Không gian ấm cúng, sang trọng từ đồ gỗ tinh tế.', '/assets/images/category.png'),
            new Category(3, 'Phòng ngủ', 'phong-ngu', '/assets/images/categories_1.png', 'Ấm áp, thư thái cho giấc ngủ trọn vẹn.', '/assets/images/category.png'),
            new Category(4, 'Phòng thờ', 'phong-tho', '/assets/images/categories_1.png', 'Trang nghiêm, chuẩn mực theo truyền thống Việt.', '/assets/images/category.png'),
            new Category(5, 'Phòng ăn', 'phong-an', '/assets/images/categories_1.png', 'Gắn kết bữa cơm gia đình bền đẹp theo năm tháng.', '/assets/images/category.png'),
            new Category(6, 'Văn phòng', 'van-phong', '/assets/images/categories_1.png', 'Tinh gọn, chuyên nghiệp và bền bỉ.', '/assets/images/category.png'),
            new Category(7, 'Đồ dùng tiện lợi', 'do-dung-tien-loi', '/assets/images/categories_1.png', 'Thiết kế tiện dụng, tinh tế cho mọi không gian sống.', '/assets/images/category.png'),
            new Category(8, 'Bàn trà', 'ban-tra', '/assets/images/categories_1.png'),
            new Category(9, 'Kệ tivi', 'ke-tivi', '/assets/images/categories_1.png'),
            new Category(10, 'Tủ quần áo', 'tu-quan-ao', '/assets/images/categories_1.png'),
            new Category(11, 'Giường gỗ', 'giuong-go', '/assets/images/categories_1.png'),
            new Category(12, 'Bàn trang điểm', 'ban-trang-diem', '/assets/images/categories_1.png'),
        ];
    }

    public function findById(int $id): ?Category
    {
        foreach ($this->getAll() as $category) {
            if ($category->getId() === $id) {
                return $category;
            }
        }
        return null;
    }

    public function findBySlug(string $slug): ?Category
    {
        foreach ($this->getAll() as $category) {
            if ($category->getSlug() === $slug) {
                return $category;
            }
        }
        return null;
    }

    public function getFooterCategories(): array
    {
        $slugs = ['phong-khach', 'phong-ngu', 'phong-tho', 'phong-an', 'van-phong', 'do-dung-tien-loi'];
        $result = [];

        foreach ($this->getAll() as $category) {
            if (in_array($category->getSlug(), $slugs, true)) {
                $result[] = $category;
            }
        }

        return $result;
    }
}
