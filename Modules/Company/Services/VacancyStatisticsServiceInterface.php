<?php

namespace Modules\Company\Services;

interface VacancyStatisticsServiceInterface
{
    /**
     * Get statistics for vacancies.
     *
     * @return array
     */
    public function getStatistics(): array;
}
