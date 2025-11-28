<?php

namespace Modules\Company\Services;

use Modules\Company\Repositories\VacancyStatisticsRepositoryInterface;

class VacancyStatisticsService implements VacancyStatisticsServiceInterface
{
    protected VacancyStatisticsRepositoryInterface $repository;

    public function __construct(VacancyStatisticsRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getStatistics(): array
    {
        return $this->repository->getStatistics();
    }
}
