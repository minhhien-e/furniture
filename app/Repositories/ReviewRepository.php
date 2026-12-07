<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../Models/Review.php';
require_once __DIR__ . '/Interfaces/RepositoryInterface.php';

class ReviewRepository implements RepositoryInterface
{
    public function getAll(): array
    {
        $pdo = Database::requireConnection();
        $rows = $pdo->query('SELECT * FROM reviews ORDER BY id DESC')->fetchAll();

        return array_map([$this, 'mapRow'], $rows);
    }

    public function findById(int $id): ?Review
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('SELECT * FROM reviews WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->mapRow($row) : null;
    }

    public function create(array $data): int
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO reviews (name, content, avatar, rating) VALUES (:name, :content, :avatar, :rating)'
        );
        $stmt->execute([
            'name' => $data['name'],
            'content' => $data['content'],
            'avatar' => $data['avatar'] ?: '/assets/images/logo.png',
            'rating' => max(1, min(5, (int) ($data['rating'] ?? 5))),
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare(
            'UPDATE reviews SET name = :name, content = :content, avatar = :avatar, rating = :rating WHERE id = :id'
        );

        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'content' => $data['content'],
            'avatar' => $data['avatar'] ?: '/assets/images/logo.png',
            'rating' => max(1, min(5, (int) ($data['rating'] ?? 5))),
        ]);
    }

    public function delete(int $id): bool
    {
        $pdo = Database::requireConnection();
        $stmt = $pdo->prepare('DELETE FROM reviews WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function mapRow(array $row): Review
    {
        return new Review(
            (int) $row['id'],
            (string) $row['name'],
            (string) $row['content'],
            (string) ($row['avatar'] ?? '/assets/images/logo.png'),
            (int) ($row['rating'] ?? 5)
        );
    }
}
