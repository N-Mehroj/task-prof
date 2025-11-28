<?php

namespace Modules\Company\Repositories;

use Modules\Company\Repositories\VacancyStatisticsRepositoryInterface;
use App\Models\Vacancy;
use App\Models\Company;
use Illuminate\Support\Facades\Schema;

class VacancyStatisticsRepository implements VacancyStatisticsRepositoryInterface
{
    public function getStatistics(): array
    {
        // Count all vacancies
        $total = Vacancy::count();

        // If a `status` column exists, group by status. Otherwise group by company name as a fallback.
        if (Schema::hasColumn('vacancies', 'status')) {
            $byStatus = Vacancy::query()
                ->selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();
        } else {
            $rows = Vacancy::query()
                ->selectRaw('company_id, COUNT(*) as count')
                ->groupBy('company_id')
                ->get();

            $byStatus = [];
            foreach ($rows as $row) {
                $company = Company::find($row->company_id);
                $name = $company?->name ?? 'Unknown';
                $byStatus[$name] = (int) $row->count;
            }
        }

        return [
            'total' => $total,
            'by_status' => $byStatus,
        ];
    }
}
