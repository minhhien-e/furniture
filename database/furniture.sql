-- =========================================================
-- Cơ sở dữ liệu mẫu: Đồ Gỗ Lâm Thành Bình
-- Import vào MySQL / phpMyAdmin (Laragon)
-- =========================================================

CREATE DATABASE IF NOT EXISTS `furniture`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `furniture`;

-- ---------------------------------------------------------
-- Bảng danh mục sản phẩm (categories)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(150) NOT NULL,
    `slug` VARCHAR(160) NOT NULL,
    `image` VARCHAR(255) NOT NULL DEFAULT '/assets/images/categories_1.png',
    `description` TEXT NULL,
    `banner_image` VARCHAR(255) NOT NULL DEFAULT '/assets/images/category.png',
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_categories_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Bảng sản phẩm (products)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `products` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(200) NOT NULL,
    `slug` VARCHAR(220) NOT NULL,
    `image` VARCHAR(255) NOT NULL DEFAULT '/assets/images/image.png',
    `price` BIGINT UNSIGNED NULL DEFAULT NULL,
    `is_price_public` TINYINT(1) NOT NULL DEFAULT 0,
    `is_sale` TINYINT(1) NOT NULL DEFAULT 0,
    `sale_percent` TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `tags` JSON NULL,
    `category_slug` VARCHAR(160) NOT NULL DEFAULT 'phong-khach',
    `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
    `gallery` JSON NULL,
    `short_descriptions` JSON NULL,
    `specs` JSON NULL,
    `detail_sections` JSON NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_products_slug` (`slug`),
    KEY `idx_products_category_slug` (`category_slug`),
    KEY `idx_products_is_sale` (`is_sale`),
    KEY `idx_products_is_featured` (`is_featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Dữ liệu mẫu: Danh mục
-- ---------------------------------------------------------
INSERT INTO `categories` (`name`, `slug`, `image`, `description`, `banner_image`) VALUES
('Salon', 'salon', '/assets/images/categories_1.png', 'Không gian ấm cúng, sang trọng từ đồ gỗ tinh tế.', '/assets/images/category.png'),
('Phòng khách', 'phong-khach', '/assets/images/categories_1.png', 'Không gian ấm cúng, sang trọng từ đồ gỗ tinh tế.', '/assets/images/category.png'),
('Phòng ngủ', 'phong-ngu', '/assets/images/categories_1.png', 'Ấm áp, thư thái cho giấc ngủ trọn vẹn.', '/assets/images/category.png'),
('Phòng thờ', 'phong-tho', '/assets/images/categories_1.png', 'Trang nghiêm, chuẩn mực theo truyền thống Việt.', '/assets/images/category.png'),
('Phòng ăn', 'phong-an', '/assets/images/categories_1.png', 'Gắn kết bữa cơm gia đình bền đẹp theo năm tháng.', '/assets/images/category.png'),
('Văn phòng', 'van-phong', '/assets/images/categories_1.png', 'Tinh gọn, chuyên nghiệp và bền bỉ.', '/assets/images/category.png'),
('Đồ dùng tiện lợi', 'do-dung-tien-loi', '/assets/images/categories_1.png', 'Thiết kế tiện dụng, tinh tế cho mọi không gian sống.', '/assets/images/category.png'),
('Bàn trà', 'ban-tra', '/assets/images/categories_1.png', '', '/assets/images/category.png'),
('Kệ tivi', 'ke-tivi', '/assets/images/categories_1.png', '', '/assets/images/category.png'),
('Tủ quần áo', 'tu-quan-ao', '/assets/images/categories_1.png', '', '/assets/images/category.png'),
('Giường gỗ', 'giuong-go', '/assets/images/categories_1.png', '', '/assets/images/category.png'),
('Bàn trang điểm', 'ban-trang-diem', '/assets/images/categories_1.png', '', '/assets/images/category.png')
AS new_category
ON DUPLICATE KEY UPDATE `name` = new_category.`name`;

-- ---------------------------------------------------------
-- Dữ liệu mẫu: Sản phẩm
-- ---------------------------------------------------------
INSERT INTO `products` (
    `name`, `slug`, `image`, `price`, `is_price_public`, `is_sale`, `sale_percent`,
    `tags`, `category_slug`, `is_featured`, `gallery`, `short_descriptions`, `specs`, `detail_sections`
) VALUES
(
    'Bộ Bàn Trà Gỗ Đỏ 2 Ghế',
    'bo-ban-tra-go-do-2-ghe-1',
    '/assets/images/image.png',
    15000000, 0, 1, 20,
    '["Phòng khách","Bàn trà"]',
    'phong-khach', 1,
    '["/assets/images/image.png","/assets/images/categories_1.png","/assets/images/about-1.png","/assets/images/category.png"]',
    '["Bộ bàn trà gỗ đỏ 2 ghế sở hữu thiết kế tinh tế với đường nét uốn cong mềm mại, kết hợp màu sắc và vân gỗ tự nhiên nổi bật.","Với kiểu dáng tiện dụng và kết cấu chắc chắn, sản phẩm phù hợp bài trí tại phòng khách, phòng trà hoặc không gian tiếp khách gia đình."]',
    '[{"label":"Tên sản phẩm","value":"Bộ bàn trà gỗ đỏ 2 ghế"},{"label":"Chất liệu","value":"Gỗ đỏ tự nhiên"},{"label":"Số lượng","value":"01 bàn + 02 ghế"},{"label":"Kích thước","value":"Liên hệ"}]',
    '[{"id":"thiet-ke-hai-hoa","title":"Thiết kế hài hòa, tiện dụng","content":"Kích thước gọn gàng giúp sản phẩm dễ sắp xếp trong nhiều diện tích phòng khác nhau.","image":"/assets/images/image.png"}]'
),
(
    'Bộ Salon Gỗ Hương Đá 6 Món',
    'bo-salon-go-huong-da-6-mon',
    '/assets/images/image.png',
    42000000, 1, 1, 15,
    '["Phòng khách","Salon"]',
    'phong-khach', 1,
    '["/assets/images/image.png","/assets/images/about-1.png"]',
    '["Bộ salon gỗ hương đá 6 món chạm khắc sắc nét, vân gỗ tự nhiên sang trọng cho phòng khách rộng."]',
    '[{"label":"Chất liệu","value":"Gỗ hương đá"},{"label":"Số lượng","value":"06 món"}]',
    '[]'
),
(
    'Giường Ngủ Gỗ Gõ Đỏ Hiện Đại',
    'giuong-ngu-go-go-do-hien-dai',
    '/assets/images/image.png',
    24500000, 1, 0, 0,
    '["Phòng ngủ","Giường gỗ"]',
    'phong-ngu', 1,
    '["/assets/images/image.png"]',
    '["Giường ngủ gỗ gõ đỏ nguyên khối chắc chắn, thiết kế tối giản sang trọng."]',
    '[{"label":"Chất liệu","value":"Gỗ gõ đỏ"},{"label":"Kích thước","value":"1m8 x 2m"}]',
    '[]'
),
(
    'Bàn Thờ Gia Tiên Gỗ Gụ Chạm Sen',
    'ban-tho-gia-tien-go-gu-cham-sen',
    '/assets/images/image.png',
    18500000, 0, 1, 10,
    '["Phòng thờ"]',
    'phong-tho', 1,
    '["/assets/images/image.png"]',
    '["Bàn thờ gỗ gụ chạm hoa sen tinh xảo, tôn nghiêm và bền đẹp theo năm tháng."]',
    '[{"label":"Chất liệu","value":"Gỗ gụ tự nhiên"}]',
    '[]'
),
(
    'Bộ Bàn Ăn Gỗ Sồi 6 Ghế',
    'bo-ban-an-go-soi-6-ghe',
    '/assets/images/image.png',
    16000000, 1, 1, 20,
    '["Phòng ăn","Bàn ăn gỗ"]',
    'phong-an', 1,
    '["/assets/images/image.png"]',
    '["Bộ bàn ăn 6 ghế gỗ sồi tự nhiên ấm cúng, phù hợp gia đình hiện đại."]',
    '[{"label":"Chất liệu","value":"Gỗ sồi"},{"label":"Số lượng","value":"01 bàn + 06 ghế"}]',
    '[]'
),
(
    'Bàn Làm Việc Gỗ Óc Chó Cao Cấp',
    'ban-lam-viec-go-oc-cho-cao-cap',
    '/assets/images/image.png',
    12500000, 1, 0, 0,
    '["Văn phòng"]',
    'van-phong', 1,
    '["/assets/images/image.png"]',
    '["Bàn làm việc gỗ óc chó thiết kế tinh gọn, mặt bàn rộng rãi và bền bỉ."]',
    '[{"label":"Chất liệu","value":"Gỗ óc chó"}]',
    '[]'
)
AS new_product
ON DUPLICATE KEY UPDATE `name` = new_product.`name`;

-- ---------------------------------------------------------
-- Bảng tin tức (news)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `news` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(220) NOT NULL,
    `slug` VARCHAR(240) NOT NULL,
    `image` VARCHAR(255) NOT NULL DEFAULT '/assets/images/about-1.png',
    `description` TEXT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_news_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Bảng đánh giá khách hàng (reviews)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `reviews` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(120) NOT NULL,
    `content` TEXT NOT NULL,
    `avatar` VARCHAR(255) NOT NULL DEFAULT '/assets/images/logo.png',
    `rating` TINYINT UNSIGNED NOT NULL DEFAULT 5,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------
-- Dữ liệu mẫu: Tin tức
-- ---------------------------------------------------------
INSERT INTO `news` (`title`, `slug`, `image`, `description`) VALUES
('Cách lựa chọn đồ gỗ phù hợp cho không gian sống', 'cach-lua-chon-do-go-phu-hop-cho-khong-gian-song', '/assets/images/about-1.png', 'Gợi ý cách lựa chọn chất liệu, kiểu dáng và kích thước đồ gỗ phù hợp với diện tích, phong cách và nhu cầu sử dụng của từng không gian.'),
('Những yếu tố quan trọng tạo nên một sản phẩm đồ gỗ chất lượng và bền đẹp', 'nhung-yeu-to-quan-trong-tao-nen-san-pham-do-go-chat-luong', '/assets/images/categories_1.png', 'Tìm hiểu quy trình chọn gỗ, xử lý tẩm sấy và hoàn thiện bề mặt giúp nội thất gỗ bền đẹp qua nhiều thế hệ.'),
('Bí quyết sử dụng và bảo quản đồ gỗ đúng cách để luôn bền đẹp theo thời gian', 'bi-quyet-su-dung-va-bao-quan-do-go-dung-cach', '/assets/images/image.png', 'Những lưu ý đơn giản khi vệ sinh, tránh ẩm mốc và giữ độ bóng tự nhiên cho bàn ghế, tủ kệ gỗ.'),
('Những xu hướng nội thất gỗ được yêu thích cho không gian sống hiện đại', 'nhung-xu-huong-noi-that-go-duoc-yeu-thich', '/assets/images/banner.png', 'Cập nhật các phong cách bài trí nội thất gỗ tối giản, ấm cúng và tinh tế nhất hiện nay.'),
('Vẻ đẹp tự nhiên và giá trị bền vững của nội thất gỗ trong không gian sống', 've-dep-tu-nhien-va-gia-tri-ben-vung-cua-noi-that-go', '/assets/images/why.png', 'Vì sao nội thất gỗ tự nhiên luôn giữ được sức hút và giá trị sử dụng lâu dài trong gia đình Việt.')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- ---------------------------------------------------------
-- Dữ liệu mẫu: Đánh giá khách hàng
-- ---------------------------------------------------------
INSERT INTO `reviews` (`name`, `content`, `avatar`, `rating`) VALUES
('Nguyễn Minh Anh', 'Sản phẩm đẹp, gỗ chắc chắn và hoàn thiện khá kỹ. Đội ngũ tư vấn nhiệt tình, hỗ trợ nhanh và sản phẩm thực tế đúng như mong đợi.', '/assets/images/logo.png', 5),
('Trần Hoàng Nam', 'Mình đặt bộ bàn trà gỗ đỏ cho phòng khách, vân gỗ rất sắc nét và giao hàng đúng hẹn. Rất hài lòng với chất lượng của xưởng.', '/assets/images/logo.png', 5),
('Lê Thị Thu Hà', 'Nội thất làm kỹ từng chi tiết, nước sơn mịn và mùi gỗ tự nhiên dễ chịu. Sẽ tiếp tục ủng hộ Lâm Thành Bình cho phòng ngủ.', '/assets/images/logo.png', 5);

-- ---------------------------------------------------------
-- Bảng cấu hình nội dung & cài đặt chung website (site_settings)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `site_settings` (
    `setting_key` VARCHAR(100) NOT NULL,
    `setting_value` LONGTEXT NOT NULL,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
