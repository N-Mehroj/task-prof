<?php

namespace App\Models\Vacancy;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class VacancyView extends Model
{
    protected $fillable = [
        'vacancy_id',
        'user_id',
        'viewed_at',
    ];

    public function vacancy()
    {
        return $this->belongsTo(Vacancy::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
