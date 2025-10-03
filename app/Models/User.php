<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'height', 'weight', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'height' => 'decimal:2',
        'weight' => 'decimal:2',
        'role' => 'string',
    ];

    public function healthRecords()
    {
        return $this->hasMany(HealthRecord::class);
    }

    public function goal()
    {
        return $this->hasOne(Goal::class);
    }

    public function exerciseRoutines()
    {
        return $this->hasMany(ExerciseRoutine::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // BMI Calculation
    public function getBmiAttribute()
    {
        if (!$this->height || !$this->weight) {
            return null;
        }
        
        $heightInMeters = $this->height / 100;
        return round($this->weight / ($heightInMeters * $heightInMeters), 1);
    }

    // BMI Category
    public function getBmiCategoryAttribute()
    {
        $bmi = $this->bmi;
        
        if (!$bmi) return null;
        
        if ($bmi < 18.5) return 'Underweight';
        if ($bmi < 25) return 'Normal weight';
        if ($bmi < 30) return 'Overweight';
        return 'Obese';
    }

    // Admin role methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }
}
