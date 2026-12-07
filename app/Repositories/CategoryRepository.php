<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Category.php';
require_once __DIR__ . '/Interfaces/SluggableRepositoryInterface.php';

class CategoryRepository implements SluggableRepositoryInterface
{
    public function getAll(): array
    {
        $pdo = Database::requireConnection();
        $rows = $pdo->query('SELECT * FROM categories ORDER BY id ASC')->fetchAll();

        return array_map([$this, 'mapRow'], $rows);
    }

    public function findById(int $id): ?Category
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->mapRow($row) : null;
    }

    public function findBySlug(string $slug): ?Category
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM categories WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return $row ? $this->mapRow($row) : null;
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

        return !empty($result) ? $result : array_slice($this->getAll(), 0, 6);
    }

    public function create(array $data): int
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO categories (name, slug, image, description, banner_image)
             VALUES (:name, :slug, :image, :description, :banner_image)'
        );
        $stmt->execute([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'image' => $data['image'] ?: '/assets/images/categories_1.png',
            'description' => $data['description'] ?? '',
            'banner_image' => $data['banner_image'] ?: '/assets/images/category.png',
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'UPDATE categories
             SET name = :name, slug = :slug, image = :image, description = :description, banner_image = :banner_image
             WHERE id = :id'
        );

        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'slug' => $data['slug'],
            'image' => $data['image'] ?: '/assets/images/categories_1.png',
            'description' => $data['description'] ?? '',
            'banner_image' => $data['banner_image'] ?: '/assets/images/category.png',
        ]);
    }

    public function delete(int $id): bool
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('DELETE FROM categories WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function mapRow(array $row): Category
    {
        return new Category(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['slug'],
            (string) ($row['image'] ?? '/assets/images/categories_1.png'),
            (string) ($row['description'] ?? ''),
            (string) ($row['banner_image'] ?? '/assets/images/category.png')
        );
    }
}
