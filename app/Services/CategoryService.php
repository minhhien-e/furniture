<?php

require_once __DIR__ . '/../Repositories/CategoryRepository.php';
require_once __DIR__ . '/AbstractSluggableService.php';

class CategoryService extends AbstractSluggableService
{
    private CategoryRepository $categoryRepo;

    public function __construct(CategoryRepository $categoryRepo)
    {
        parent::__construct($categoryRepo);
        $this->categoryRepo = $categoryRepo;
    }

    public function getFooterCategories(): array
    {
        return $this->categoryRepo->getFooterCategories();
    }

    public function create(array $data): int
    {
        return $this->categoryRepo->create($data);
    }

    public function update(int $id, array $data): bool
    {
        return $this->categoryRepo->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->categoryRepo->delete($id);
    }
}
