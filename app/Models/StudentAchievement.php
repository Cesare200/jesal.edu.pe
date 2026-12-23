<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAchievement extends Model
{
    public const ACHIEVEMENT_TYPES = [
        'ingresante' => 'Ingresante',
        'primer_puesto' => 'Primer puesto',
        'merito_academico' => 'Mérito académico',
        'beca' => 'Beca',
        'olimpiada' => 'Premio u olimpiada',
        'otro' => 'Otro logro',
    ];

    protected $fillable = [
        'student_name',
        'career',
        'university',
        'achievement_type',
        'score',
        'cohort_year',
        'photo_path',
        'photo_url',
        'photo_alt',
        'description',
        'is_demo',
        'show_on_home',
        'is_published',
        'sort_order',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_demo' => 'boolean',
            'show_on_home' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function achievementLabel(): string
    {
        return self::ACHIEVEMENT_TYPES[$this->achievement_type] ?? $this->achievement_type;
    }
}
