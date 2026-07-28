<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OccupationalHealthRecord extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'record_type',           // pre_employment, periodic, exit, return_to_work
        'examination_date',
        'doctor_user_id',
        'findings',
        'fitness_status',        // fit, fit_with_restrictions, unfit
        'restrictions',
        'next_review_date',
        'document_path',
    ];

    protected $casts = [
        'examination_date' => 'date',
        'next_review_date' => 'date',
    ];

    /**
     * The health worker this record belongs to.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The doctor who performed the examination.
     */
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_user_id');
    }
}