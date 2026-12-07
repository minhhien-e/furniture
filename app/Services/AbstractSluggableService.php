<?php

require_once __DIR__ . '/AbstractService.php';
require_once __DIR__ . '/Interfaces/SluggableServiceInterface.php';
require_once __DIR__ . '/../Repositories/Interfaces/SluggableRepositoryInterface.php';

abstract class AbstractSluggableService extends AbstractService implements SluggableServiceInterface
{
    private SluggableRepositoryInterface $sluggableRepository;

    public function __construct(SluggableRepositoryInterface $repository)
    {
        parent::__construct($repository);
        $this->sluggableRepository = $repository;
    }

    public function findBySlug(string $slug): ?BaseEntity
    {
        return $this->sluggableRepository->findBySlug($slug);
    }
}
