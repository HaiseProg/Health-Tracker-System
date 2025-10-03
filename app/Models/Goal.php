<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'steps_goal', 'calories_goal', 'water_goal', 'sleep_goal'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
