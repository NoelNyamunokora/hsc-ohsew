<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounselingSession extends Model
{
    protected $fillable = [
        'user_id',
        'counselor_user_id',
        'session_date',
        'session_type',     // individual, group, crisis
        'notes',
        'outcome',
        'follow_up_needed',
        'next_session_date',
    ];

    protected $casts = [
        'session_date'      => 'datetime',
        'next_session_date' => 'date',
        'follow_up_needed'  => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function counselor()
    {
        return $this->belongsTo(User::class, 'counselor_user_id');
    }
}