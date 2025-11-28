<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Vacancy;
use App\Models\VacancyView;
use Illuminate\Database\Eloquent\Factories\Factory;

class VacancyViewFactory extends Factory
{
    protected $model = VacancyView::class;

    public function definition()
    {
        return [
            'vacancy_id' => Vacancy::factory(),
            'user_id' => User::factory(),
            'viewed_at' => $this->faker->dateTimeThisMonth(),
        ];
    }
}
