<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WellnessProgram extends Model
{
    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'status',       // active, completed, cancelled
        'facility_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function participants()
    {
        return $this->belongsToMany(User::class, 'wellness_program_participants')
                    ->withPivot('enrollment_date', 'completion_date', 'status')
                    ->withTimestamps();
    }
}