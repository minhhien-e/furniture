<?php

require_once __DIR__ . '/../Repositories/ProductRepository.php';
require_once __DIR__ . '/AbstractSluggableService.php';

class ProductService extends AbstractSluggableService
{
    private ProductRepository $productRepo;

    public function __construct(ProductRepository $productRepo)
    {
        parent::__construct($productRepo);
        $this->productRepo = $productRepo;
    }

    public function getSaleProducts(int $limit = 8): array
    {
        return $this->productRepo->getSaleProducts($limit);
    }

    public function getFeaturedProducts(int $limit = 8): array
    {
        return $this->productRepo->getFeaturedProducts($limit);
    }

    public function getByCategory(string $categorySlug, ?int $limit = 6): array
    {
        return $this->productRepo->getByCategory($categorySlug, $limit);
    }

    public function paginate(?string $categorySlug = null, int $offset = 0, int $limit = 12): array
    {
        return $this->productRepo->paginate($categorySlug, $offset, $limit);
    }
}
