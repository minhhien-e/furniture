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
}
