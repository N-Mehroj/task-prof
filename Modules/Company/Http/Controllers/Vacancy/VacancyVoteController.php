<?php

namespace Modules\Company\Http\Controllers\Vacancy;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Models\Vacancy\Vacancy;
use App\Models\Vacancy\VacancyVote;

// use App\Models\Vacancy;
// use App\Models\VacancyVote;

class VacancyVoteController extends Controller
{
    public function vote(Request $request, Vacancy $vacancy): JsonResponse
    {
        $user = $request->user();
        if (! $user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $data = $request->validate([
            'value' => 'integer|in:1,-1',
        ]);

        $value = $data['value'] ?? 1;

        // Upsert vote (prevent duplicates)
        $vote = VacancyVote::updateOrCreate(
            ['vacancy_id' => $vacancy->id, 'user_id' => $user->id],
            ['value' => $value]
        );

        return response()->json(['success' => true, 'vote' => $vote]);
    }

    public function voters(Vacancy $vacancy): JsonResponse
    {
        $voters = VacancyVote::with('user')
            ->where('vacancy_id', $vacancy->id)
            ->get()
            ->map(function ($vote) {
                return [
                    'user' => $vote->user ? [
                        'id' => $vote->user->id,
                        'name' => $vote->user->name,
                        'email' => $vote->user->email,
                    ] : null,
                    'value' => $vote->value,
                    'voted_at' => $vote->created_at->toDateTimeString(),
                ];
            });

        return response()->json(['voters' => $voters]);
    }
}
