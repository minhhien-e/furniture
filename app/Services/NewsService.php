<?php

require_once __DIR__ . '/../Repositories/NewsRepository.php';
require_once __DIR__ . '/Interfaces/SluggableServiceInterface.php';

class NewsService implements SluggableServiceInterface
{
    private NewsRepository $newsRepo;

    public function __construct(NewsRepository $newsRepo)
    {
        $this->newsRepo = $newsRepo;
    }

    public function getAll(): array
    {
        return $this->newsRepo->getAll();
    }

    public function getById(int $id): ?News
    {
        return $this->newsRepo->findById($id);
    }

    public function findBySlug(string $slug): ?News
    {
        return $this->newsRepo->findBySlug($slug);
    }

    public function create(array $data): int
    {
        return $this->newsRepo->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->newsRepo->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->newsRepo->delete($id);
    }
}
