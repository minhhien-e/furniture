<?php

require_once __DIR__ . '/../Models/WhyItem.php';
require_once __DIR__ . '/Interfaces/RepositoryInterface.php';

class WhyRepository implements RepositoryInterface
{
    public function getAll(): array
    {
        return [
            new WhyItem(1, '01', 'Chất Liệu Chọn Lọc', 'Gỗ chất lượng, giữ vẻ đẹp và độ bền cao'),
            new WhyItem(2, '02', 'Chế Tác Tỉ Mỉ', 'Chăm chút từng chi tiết, sản phẩm đẹp'),
            new WhyItem(3, '03', 'Mẫu Mã Tinh Tế', 'Thiết kế đa dạng, hài hòa không gian'),
            new WhyItem(4, '04', 'Tư Vấn Tận Tâm', 'Hỗ trợ nhanh, phù hợp nhu cầu'),
        ];
    }

    public function findById(int $id): ?WhyItem
    {
        foreach ($this->getAll() as $item) {
            if ($item->getId() === $id) {
                return $item;
            }
        }
        return null;
    }
}
