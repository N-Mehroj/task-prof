<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Modules\Company\Http\Controllers\Vacancy\VacancyStatisticsController;
use Modules\Company\Http\Controllers\Vacancy\VacancyController;
use Modules\Company\Http\Controllers\Vacancy\VacancyApplicationController;
use Modules\Company\Http\Controllers\Vacancy\VacancyVoteController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::resource('companies', CompanyController::class);
});


Route::get('/statistics/vacancy', [VacancyStatisticsController::class, 'getStatistics']);

// Vacancy endpoints
Route::middleware('auth:api')->group(function () {
    // Create vacancy
    Route::post('/vacancies', [VacancyController::class, 'store']);

    // Apply to vacancy
    Route::post('/vacancies/{vacancy}/apply', [VacancyApplicationController::class, 'store']);
    Route::get('/vacancies/{vacancy}/applications', [VacancyApplicationController::class, 'index']);

    // Vote and voters
    Route::post('/vacancies/{vacancy}/vote', [VacancyVoteController::class, 'vote']);
    Route::get('/vacancies/{vacancy}/voters', [VacancyVoteController::class, 'voters']);
});
