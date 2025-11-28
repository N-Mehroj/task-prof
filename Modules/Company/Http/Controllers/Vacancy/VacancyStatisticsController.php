<?php

namespace Modules\Company\Http\Controllers\Vacancy;

use Illuminate\Http\JsonResponse;
use Modules\Company\Services\Vacancy\Interface\iVacancyStatisticsService; // Corrected namespace
use App\Http\Controllers\Controller;
use Illuminate\Http\Request; // Added for request validation

class VacancyStatisticsController extends Controller
{
    protected iVacancyStatisticsService $service; // Corrected type hint

    public function __construct(iVacancyStatisticsService $service) // Corrected type hint
    {
        $this->service = $service;
    }

    /**
     * Get overall vacancy statistics.
     *
     * @return JsonResponse
     */
    public function getOverallStatistics(): JsonResponse
    {
        $stats = $this->service->getOverallStatistics();
        return response()->json($stats);
    }

    /**
     * Get statistics for a specific vacancy.
     *
     * @param Request $request
     * @param int $vacancyId
     * @return JsonResponse
     */
    public function getVacancyStatistics(Request $request, int $vacancyId): JsonResponse
    {
        // Basic validation for vacancyId if needed, though route model binding might handle it.
        // For now, assuming $vacancyId comes from route, and it's valid.

        $stats = $this->service->getVacancyStatistics($vacancyId);

        if (isset($stats['error'])) {
            return response()->json(['message' => $stats['error']], 404);
        }

        return response()->json($stats);
    }
}
