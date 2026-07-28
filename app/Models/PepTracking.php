<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PepTracking extends Model
{
    protected $table = 'pep_tracking';

    protected $casts = [
        'dose_date' => 'date',
        'taken' => 'boolean',
    ];

    /**
     * PEP record belongs to an exposure incident.
     */
    public function exposureIncident()
    {
        return $this->belongsTo(ExposureIncident::class);
    }
}