<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/News.php';
require_once __DIR__ . '/Interfaces/SluggableRepositoryInterface.php';

class NewsRepository implements SluggableRepositoryInterface
{
    public function getAll(): array
    {
        $pdo = Database::requireConnection();
        $rows = $pdo->query('SELECT * FROM news ORDER BY id DESC')->fetchAll();

        return array_map([$this, 'mapRow'], $rows);
    }

    public function findById(int $id): ?News
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM news WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->mapRow($row) : null;
    }

    public function findBySlug(string $slug): ?News
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM news WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch();

        return $row ? $this->mapRow($row) : null;
    }

    public function create(array $data): int
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO news (title, slug, image, description) VALUES (:title, :slug, :image, :description)'
        );
        $stmt->execute([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'image' => $data['image'] ?: '/assets/images/about-1.png',
            'description' => $data['description'] ?? '',
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'UPDATE news SET title = :title, slug = :slug, image = :image, description = :description WHERE id = :id'
        );

        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'slug' => $data['slug'],
            'image' => $data['image'] ?: '/assets/images/about-1.png',
            'description' => $data['description'] ?? '',
        ]);
    }

    public function delete(int $id): bool
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('DELETE FROM news WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function mapRow(array $row): News
    {
        return new News(
            (int) $row['id'],
            (string) $row['title'],
            (string) $row['slug'],
            (string) ($row['image'] ?? '/assets/images/about-1.png'),
            (string) ($row['description'] ?? '')
        );
    }
}
