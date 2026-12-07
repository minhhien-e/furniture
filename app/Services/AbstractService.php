<?php

require_once __DIR__ . '/Interfaces/ServiceInterface.php';
require_once __DIR__ . '/../Repositories/Interfaces/RepositoryInterface.php';

abstract class AbstractService implements ServiceInterface
{
    private RepositoryInterface $repository;

    public function __construct(RepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getById(int $id): ?BaseEntity
    {
        return $this->repository->findById($id);
    }
}
