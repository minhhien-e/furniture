<?php

require_once __DIR__ . '/RepositoryInterface.php';

/**
 * Interface mở rộng cho các Repository của Entity có slug (Category, Product...).
 */
interface SluggableRepositoryInterface extends RepositoryInterface
{
    public function findBySlug(string $slug): ?BaseEntity;
}
