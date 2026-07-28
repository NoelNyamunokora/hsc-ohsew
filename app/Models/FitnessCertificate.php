<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FitnessCertificate extends Model
{
    protected $fillable = [
        'user_id',
        'occupational_health_record_id',
        'certificate_number',
        'issue_date',
        'expiry_date',
        'status',           // valid, expired, revoked
        'conditions',
        'document_path',
    ];

    protected $casts = [
        'issue_date'  => 'date',
        'expiry_date' => 'date',
    ];

    /**
     * The health worker this certificate belongs to.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Optionally linked to a specific occupational health record.
     */
    public function occupationalHealthRecord()
    {
        return $this->belongsTo(OccupationalHealthRecord::class);
    }
}