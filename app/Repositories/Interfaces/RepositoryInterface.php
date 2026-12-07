<?php

require_once __DIR__ . '/../../Core/BaseEntity.php';

/**
 * Interface chung cho các Repository quản lý danh sách Entity.
 */
interface RepositoryInterface
{
    public function getAll(): array;

    public function findById(int $id): ?BaseEntity;
}
