<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Questionnaire extends Model
{
    protected $fillable = [
        'name',
        'category_id',
        'type',
        'weight',
        'is_active'
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'questionnaire_user')
            ->withPivot(['is_completed', 'completed_at'])
            ->withTimestamps();
    }

    public function category()
    {
        return $this->belongsTo(QuestionnaireCategory::class, 'category_id');
    }
}
