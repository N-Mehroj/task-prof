<?php

namespace Modules\Company\Http\Controllers\Vacancy;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Models\Vacancy\Vacancy;

// use App\Models\Vacancy;

class VacancyController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'company_id' => 'required|integer|exists:companies,id',
        ]);

        $vacancy = Vacancy::create($data);

        return response()->json(['success' => true, 'vacancy' => $vacancy], 201);
    }
}
