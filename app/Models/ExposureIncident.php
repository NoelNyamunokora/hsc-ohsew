<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExposureIncident extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'exposure_number',
        'incident_id',
        'facility_id',
        'department_id',
        'exposed_user_id',
        'exposed_first_name',
        'exposed_last_name',
        'exposure_type',
        'description',
        'exposure_date',
        'exposure_time',
        'source_patient_name',
        'source_patient_id',
        'source_hiv_status',
        'source_hbv_status',
        'source_hcv_status',
        'immediate_action_taken',
        'pep_initiated',
        'pep_start_date',
        'status',
        // TB fields
        'tb_screening_date',
        'tb_screening_method',
        'tb_screening_result',
        'chest_xray_date',
        'chest_xray_result',
        'sputum_test_date',
        'sputum_result',
        'culture_test_date',
        'culture_result',
        'tb_treatment_start',
        'tb_treatment_end',
        'tb_treatment_regimen',
        'tb_clearance_date',
        'tb_clearance_status',
    ];

    protected $casts = [
        'exposure_date' => 'date',
        'exposure_time' => 'datetime',
        'pep_initiated' => 'boolean',
        'pep_start_date' => 'date',
        // TB dates
        'tb_screening_date' => 'date',
        'chest_xray_date' => 'date',
        'sputum_test_date' => 'date',
        'culture_test_date' => 'date',
        'tb_treatment_start' => 'date',
        'tb_treatment_end' => 'date',
        'tb_clearance_date' => 'date',
    ];

    // relationships remain unchanged...
    public function incident()
    {
        return $this->belongsTo(Incident::class);
    }

    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function exposedUser()
    {
        return $this->belongsTo(User::class, 'exposed_user_id');
    }

    public function pepTracking()
    {
        return $this->hasMany(PepTracking::class);
    }
}