<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Product.php';
require_once __DIR__ . '/Interfaces/SluggableRepositoryInterface.php';

class ProductRepository implements SluggableRepositoryInterface
{
    public function getAll(): array
    {
        $pdo = Database::requireConnection();
        $rows = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();

        return array_map([$this, 'mapRow'], $rows);
    }

    public function findById(int $id): ?Product
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->mapRow($row) : null;
    }

    public function findBySlug(string $slug): ?Product
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return $row ? $this->mapRow($row) : null;
    }

    public function getSaleProducts(int $limit = 8): array
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE is_sale = 1 AND sale_percent > 0 ORDER BY id DESC LIMIT :limit');
        $stmt->bindValue('limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return array_map([$this, 'mapRow'], $stmt->fetchAll());
    }

    public function getFeaturedProducts(int $limit = 8): array
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE is_featured = 1 ORDER BY id DESC LIMIT :limit');
        $stmt->bindValue('limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->execute();

        return array_map([$this, 'mapRow'], $stmt->fetchAll());
    }

    public function getByCategory(string $categorySlug, ?int $limit = 6): array
    {
        $pdo = Database::requireConnection();

        if ($limit === null) {
            $stmt = $pdo->prepare('SELECT * FROM products WHERE category_slug = :slug ORDER BY id DESC');
            $stmt->execute(['slug' => $categorySlug]);
        } else {
            $stmt = $pdo->prepare('SELECT * FROM products WHERE category_slug = :slug ORDER BY id DESC LIMIT :limit');
            $stmt->bindValue('slug', $categorySlug, PDO::PARAM_STR);
            $stmt->bindValue('limit', max(1, $limit), PDO::PARAM_INT);
            $stmt->execute();
        }

        return array_map([$this, 'mapRow'], $stmt->fetchAll());
    }

    public function paginate(?string $categorySlug = null, int $offset = 0, int $limit = 12): array
    {
        $pdo = Database::requireConnection();
        $offset = max(0, $offset);
        $limit = max(1, min(48, $limit));

        if ($categorySlug !== null) {
            $countStmt = $pdo->prepare('SELECT COUNT(*) FROM products WHERE category_slug = :slug');
            $countStmt->execute(['slug' => $categorySlug]);
            $total = (int) $countStmt->fetchColumn();

            $stmt = $pdo->prepare('SELECT * FROM products WHERE category_slug = :slug ORDER BY id DESC LIMIT :limit OFFSET :offset');
            $stmt->bindValue('slug', $categorySlug, PDO::PARAM_STR);
        } else {
            $total = (int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
            $stmt = $pdo->prepare('SELECT * FROM products ORDER BY id DESC LIMIT :limit OFFSET :offset');
        }

        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue('offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $items = array_map([$this, 'mapRow'], $stmt->fetchAll());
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

    public function create(array $data): int
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO products (
                name, slug, image, price, is_price_public, is_sale, sale_percent,
                tags, category_slug, is_featured, gallery, short_descriptions, specs, detail_sections
             ) VALUES (
                :name, :slug, :image, :price, :is_price_public, :is_sale, :sale_percent,
                :tags, :category_slug, :is_featured, :gallery, :short_descriptions, :specs, :detail_sections
             )'
        );
        $stmt->execute([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'image' => $data['image'] ?: '/assets/images/image.png',
            'price' => $data['price'],
            'is_price_public' => !empty($data['is_price_public']) ? 1 : 0,
            'is_sale' => !empty($data['is_sale']) ? 1 : 0,
            'sale_percent' => max(0, min(100, (int) ($data['sale_percent'] ?? 0))),
            'tags' => json_encode($data['tags'] ?? [], JSON_UNESCAPED_UNICODE),
            'category_slug' => $data['category_slug'] ?: 'phong-khach',
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'gallery' => json_encode($data['gallery'] ?? [$data['image'] ?: '/assets/images/image.png'], JSON_UNESCAPED_UNICODE),
            'short_descriptions' => json_encode($data['short_descriptions'] ?? [], JSON_UNESCAPED_UNICODE),
            'specs' => json_encode($data['specs'] ?? [], JSON_UNESCAPED_UNICODE),
            'detail_sections' => json_encode($data['detail_sections'] ?? [], JSON_UNESCAPED_UNICODE),
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'UPDATE products
             SET name = :name, slug = :slug, image = :image, price = :price,
                 is_price_public = :is_price_public, is_sale = :is_sale, sale_percent = :sale_percent,
                 tags = :tags, category_slug = :category_slug, is_featured = :is_featured,
                 short_descriptions = :short_descriptions
             WHERE id = :id'
        );

        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'slug' => $data['slug'],
            'image' => $data['image'] ?: '/assets/images/image.png',
            'price' => $data['price'],
            'is_price_public' => !empty($data['is_price_public']) ? 1 : 0,
            'is_sale' => !empty($data['is_sale']) ? 1 : 0,
            'sale_percent' => max(0, min(100, (int) ($data['sale_percent'] ?? 0))),
            'tags' => json_encode($data['tags'] ?? [], JSON_UNESCAPED_UNICODE),
            'category_slug' => $data['category_slug'] ?: 'phong-khach',
            'is_featured' => !empty($data['is_featured']) ? 1 : 0,
            'short_descriptions' => json_encode($data['short_descriptions'] ?? [], JSON_UNESCAPED_UNICODE),
        ]);
    }

    public function delete(int $id): bool
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function mapRow(array $row): Product
    {
        return new Product(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['slug'],
            (string) ($row['image'] ?? '/assets/images/image.png'),
            $row['price'] !== null ? (int) $row['price'] : null,
            (bool) ($row['is_price_public'] ?? false),
            (bool) ($row['is_sale'] ?? false),
            (int) ($row['sale_percent'] ?? 0),
            $this->decodeJson($row['tags'] ?? null),
            (string) ($row['category_slug'] ?? 'phong-khach'),
            (bool) ($row['is_featured'] ?? false),
            $this->decodeJson($row['gallery'] ?? null),
            $this->decodeJson($row['short_descriptions'] ?? null),
            $this->decodeJson($row['specs'] ?? null),
            $this->decodeJson($row['detail_sections'] ?? null)
        );
    }

    private function decodeJson(?string $raw): array
    {
        if (!$raw) {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}
