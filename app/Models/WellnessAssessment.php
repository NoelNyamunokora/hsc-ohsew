<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WellnessAssessment extends Model
{
    protected $fillable = [
        'user_id',
        'assessment_date',
        'assessment_type',   // mental_health, stress, burnout, general
        'stress_score',
        'risk_level',        // low, moderate, high
        'notes',
        'referral_needed',
        'assessed_by_user_id',
    ];

    protected $casts = [
        'assessment_date' => 'date',
        'referral_needed' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assessedBy()
    {
        return $this->belongsTo(User::class, 'assessed_by_user_id');
    }
}