<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WellnessProgramParticipant extends Model
{
    protected $table = 'wellness_program_participants';

    protected $casts = [
        'enrollment_date' => 'date',
        'completion_date' => 'date',
    ];

    /**
     * Pivot belongs to a program.
     */
    public function program()
    {
        return $this->belongsTo(WellnessProgram::class, 'wellness_program_id');
    }

    /**
     * Pivot belongs to a user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}