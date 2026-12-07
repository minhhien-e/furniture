<?php

require_once __DIR__ . '/../Models/Review.php';
require_once __DIR__ . '/Interfaces/RepositoryInterface.php';

class ReviewRepository implements RepositoryInterface
{
    public function getAll(): array
    {
        return [
            new Review(
                1,
                'Nguyễn Minh Anh',
                'Sản phẩm đẹp, gỗ chắc chắn và hoàn thiện khá kỹ. Đội ngũ tư vấn nhiệt tình, hỗ trợ nhanh và sản phẩm thực tế đúng như mong đợi',
                '',
                5
            ),
            new Review(
                2,
                'Trần Quốc Huy',
                'Đồ gỗ có kiểu dáng sang trọng, màu sắc đẹp và vẫn giữ được nét tự nhiên. Mình khá hài lòng với chất lượng và dịch vụ của cửa hàng',
                '',
                5
            ),
            new Review(
                3,
                'Lê Thị Thu Hà',
                'Chất lượng vượt mong đợi so với tầm giá, nhân viên tư vấn chọn kích thước rất phù hợp với không gian phòng ăn nhà mình',
                '',
                5
            ),
        ];
    }

    public function findById(int $id): ?Review
    {
        foreach ($this->getAll() as $review) {
            if ($review->getId() === $id) {
                return $review;
            }
        }
        return null;
    }
}
