<?php

namespace Modules\Company\Services\Vacancy\Interface;

interface iVacancyStatisticsService
{
    /**
     * Calculate and return statistics for a given vacancy.
     *
     * @param int $vacancyId
     * @return array
     */
    public function getVacancyStatistics(int $vacancyId): array;

    /**
     * Calculate and return overall statistics.
     *
     * @return array
     */
    public function getOverallStatistics(): array;
}
