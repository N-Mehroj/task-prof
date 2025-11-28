<?php

namespace Modules\Company\Http\Controllers\Vacancy;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Models\Vacancy\Vacancy;
use App\Models\Vacancy\VacancyApplication;

// use App\Models\Vacancy;
// use App\Models\VacancyApplication;

class VacancyApplicationController extends Controller
{
    public function store(Request $request, Vacancy $vacancy): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $data = $request->validate([
            'cover_letter' => 'nullable|string',
        ]);

        // Prevent duplicate application
        $exists = VacancyApplication::where('vacancy_id', $vacancy->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Already applied'], 409);
        }

        $application = VacancyApplication::create([
            'vacancy_id' => $vacancy->id,
            'user_id' => $user->id,
            'cover_letter' => $data['cover_letter'] ?? null,
        ]);

        return response()->json(['success' => true, 'application' => $application], 201);
    }

    public function index(Vacancy $vacancy): JsonResponse
    {
        $applications = VacancyApplication::with('user')
            ->where('vacancy_id', $vacancy->id)
            ->get();

        return response()->json(['applications' => $applications]);
    }
}
