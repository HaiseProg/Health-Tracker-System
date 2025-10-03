<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id', 'type', 'title', 'message', 'reminder_time', 'is_active', 'last_sent'
    ];

    protected $casts = [
        'reminder_time' => 'datetime:H:i',
        'last_sent' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
