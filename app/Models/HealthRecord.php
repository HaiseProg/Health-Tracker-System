<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HealthRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'record_date', 'steps', 'calories', 'water_glasses', 'sleep_hours'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
