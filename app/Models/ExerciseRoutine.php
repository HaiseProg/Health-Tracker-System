<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExerciseRoutine extends Model
{
    protected $fillable = [
        'user_id', 'exercise_date', 'exercise_type', 'duration_minutes', 'calories_burned', 'notes'
    ];

    protected $casts = [
        'exercise_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
