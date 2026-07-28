<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use Notifiable, HasRoles, SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'facility_id',
        'province_id',
        'district_id',
        'department_id',
        'designation_id',
        'professional_id',
        'organization',
        'status',
        'employee_id',
        'ec_number',
        'is_supervisor',
        'assignment_type',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_supervisor' => 'boolean',
    ];

    /**
     * Full name accessor: combines first_name and last_name.
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    /**
     * User belongs to a facility (where they work).
     */
    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * User belongs to a province (for PMD and other province-level roles).
     */
    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    /**
     * User belongs to a district (for DMO, Labour Inspector, etc.).
     */
    public function district()
    {
        return $this->belongsTo(District::class);
    }

    /**
     * User belongs to a department.
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * User holds a specific designation (Matron, DMO, etc.).
     */
    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    /**
     * Incidents reported by this user (as the reporter).
     */
    public function reportedIncidents()
    {
        return $this->hasMany(Incident::class, 'reported_by_user_id');
    }

    /**
     * Incidents assigned to this user for verification.
     */
    public function assignedIncidents()
    {
        return $this->hasMany(Incident::class, 'assigned_supervisor_id');
    }

    /**
     * Incidents verified by this user.
     */
    public function verifiedIncidents()
    {
        return $this->hasMany(Incident::class, 'verified_by_user_id');
    }

    /**
     * Medical assessments performed by this doctor.
     */
    public function medicalAssessments()
    {
        return $this->hasMany(MedicalAssessment::class, 'doctor_user_id');
    }

    /**
     * Investigations led by this user.
     */
    public function investigations()
    {
        return $this->hasMany(Investigation::class, 'investigator_user_id');
    }

    /**
     * Claims submitted by this user (typically Hospital Admin).
     */
    public function submittedClaims()
    {
        return $this->hasMany(Claim::class, 'submitted_by_user_id');
    }

    /**
     * Claims assigned to this NSSA officer.
     */
    public function assignedClaims()
    {
        return $this->hasMany(Claim::class, 'assigned_nssa_officer_id');
    }

    /**
     * Occupational health records for this worker.
     */
    public function occupationalHealthRecords()
    {
        return $this->hasMany(OccupationalHealthRecord::class);
    }

    /**
     * Vaccination records for this worker.
     */
    public function vaccinationRecords()
    {
        return $this->hasMany(VaccinationRecord::class);
    }

    /**
     * Fitness certificates issued to this worker.
     */
    public function fitnessCertificates()
    {
        return $this->hasMany(FitnessCertificate::class);
    }

    /**
     * Wellness assessments for this worker.
     */
    public function wellnessAssessments()
    {
        return $this->hasMany(WellnessAssessment::class);
    }

    /**
     * Counseling sessions attended by this worker.
     */
    public function counselingSessions()
    {
        return $this->hasMany(CounselingSession::class);
    }

    /**
     * Wellness programs this worker is enrolled in.
     */
    public function wellnessPrograms()
    {
        return $this->belongsToMany(WellnessProgram::class, 'wellness_program_participants')
                    ->withPivot('enrollment_date', 'completion_date', 'status')
                    ->withTimestamps();
    }

    /**
     * Injury leaves taken by this user.
     */
    public function injuryLeaves()
    {
        return $this->hasMany(InjuryLeave::class);
    }

    /**
     * Department supervisors assigned to this user.
     */
    public function departmentSupervisors()
    {
        return $this->hasMany(DepartmentSupervisor::class, 'supervisor_user_id');
    }

    /**
     * Claims associated with this user (if any).
     * Links via incidents using hasManyThrough relationship.
     */
    public function claims()
    {
        return $this->hasManyThrough(Claim::class, Incident::class, 'worker_id', 'incident_id');
    }
}