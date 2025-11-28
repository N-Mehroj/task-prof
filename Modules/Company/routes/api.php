<?php

use Illuminate\Support\Facades\Route;
use Modules\Company\Http\Controllers\CompanyController;
use Modules\Company\Http\Controllers\Vacancy\VacancyStatisticsController; // Add this line

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('companies', CompanyController::class)->names('company');

    // Vacancy Statistics Routes
    Route::get('vacancies/statistics/overall', [VacancyStatisticsController::class, 'getOverallStatistics']);
    Route::get('vacancies/{vacancyId}/statistics', [VacancyStatisticsController::class, 'getVacancyStatistics']);
});
