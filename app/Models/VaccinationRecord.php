<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaccinationRecord extends Model
{
    protected $fillable = [
        'user_id',
        'vaccine_name',
        'date_administered',
        'dose_number',
        'next_due_date',
        'administered_by',
        'batch_number',
        'notes',
    ];

    protected $casts = [
        'date_administered' => 'date',
        'next_due_date' => 'date',
    ];

    /**
     * Vaccination record belongs to a health worker.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}