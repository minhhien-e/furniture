<?php

require_once __DIR__ . '/../Repositories/NewsRepository.php';
require_once __DIR__ . '/AbstractSluggableService.php';

class NewsService extends AbstractSluggableService
{
    public function __construct(NewsRepository $newsRepo)
    {
        parent::__construct($newsRepo);
    }
}
