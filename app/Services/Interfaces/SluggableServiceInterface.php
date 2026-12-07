<?php

require_once __DIR__ . '/ServiceInterface.php';

/**
 * Interface mở rộng cho các Service của Entity có slug (Category, Product...).
 */
interface SluggableServiceInterface extends ServiceInterface
{
    public function findBySlug(string $slug): ?BaseEntity;
}
