<?php

require_once __DIR__ . '/../Repositories/WhyRepository.php';
require_once __DIR__ . '/AbstractService.php';

class WhyService extends AbstractService
{
    public function __construct(WhyRepository $whyRepo)
    {
        parent::__construct($whyRepo);
    }
}
