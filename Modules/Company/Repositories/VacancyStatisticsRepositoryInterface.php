<?php

namespace Modules\Company\Repositories;

interface VacancyStatisticsRepositoryInterface
{
    /**
     * Get statistics for vacancies.
     *
     * @return array
     */
    public function getStatistics(): array;
}
