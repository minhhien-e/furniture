<?php

require_once __DIR__ . '/../Repositories/ReviewRepository.php';
require_once __DIR__ . '/AbstractService.php';

class ReviewService extends AbstractService
{
    public function __construct(ReviewRepository $reviewRepo)
    {
        parent::__construct($reviewRepo);
    }
}
