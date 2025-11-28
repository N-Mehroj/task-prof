<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;
use App\Models\VacancyView;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VacancyStatisticsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_returns_vacancy_statistics_for_a_company()
    {
        // 1. Create a company
        $company = Company::factory()->create();

        // 2. Create vacancies for that company
        $vacancy1 = Vacancy::factory()->create(['company_id' => $company->id]);
        $vacancy2 = Vacancy::factory()->create(['company_id' => $company->id]);

        // 3. Create a user
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        // 4. Create vacancy views for the vacancies and users
        VacancyView::factory()->create(['vacancy_id' => $vacancy1->id, 'user_id' => $user1->id, 'viewed_at' => now()]);
        VacancyView::factory()->create(['vacancy_id' => $vacancy1->id, 'user_id' => $user2->id, 'viewed_at' => now()]);
        VacancyView::factory()->create(['vacancy_id' => $vacancy2->id, 'user_id' => $user1->id, 'viewed_at' => now()]);

        // 5. Call the API endpoint
        $response = $this->getJson('/api/statistics/vacancy?company_id=' . $company->id);

        // 6. Assert that the response is correct
        $response->assertStatus(200);
        $response->assertJson([
            'total_views' => 3,
            'unique_views' => 2,
            'average_views_per_vacancy' => 1.5,
            'matching_score' => 100,
        ]);
    }
}
