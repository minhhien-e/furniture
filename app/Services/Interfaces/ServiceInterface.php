<?php

require_once __DIR__ . '/../../Core/BaseEntity.php';

/**
 * Interface chung cho các Service xử lý danh sách Entity.
 */
interface ServiceInterface
{
    public function getAll(): array;

    public function getById(int $id): ?BaseEntity;
}
