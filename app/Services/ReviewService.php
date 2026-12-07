<?php

require_once __DIR__ . '/../Repositories/ReviewRepository.php';
require_once __DIR__ . '/Interfaces/ServiceInterface.php';

class ReviewService implements ServiceInterface
{
    private ReviewRepository $reviewRepo;

    public function __construct(ReviewRepository $reviewRepo)
    {
        $this->reviewRepo = $reviewRepo;
    }

    public function getAll(): array
    {
        return $this->reviewRepo->getAll();
    }

    public function getById(int $id): ?Review
    {
        return $this->reviewRepo->findById($id);
    }

    public function create(array $data): int
    {
        return $this->reviewRepo->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->reviewRepo->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->reviewRepo->delete($id);
    }
}
