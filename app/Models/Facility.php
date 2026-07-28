<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = [
        'facility_type_id',
        'province_id',
        'district_id',
        'parent_facility_id',
        'name',
        'code',
        'address',
        'city',
        'phone',
        'email',
        'ownership',
        'level',
        'location_details',
        'latitude',
        'longitude',
        'is_active',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_active' => 'boolean',
    ];

    /**
     * A facility belongs to a type (Central, Clinic, etc.).
     */
    public function facilityType()
    {
        return $this->belongsTo(FacilityType::class);
    }

    /**
     * A facility may be in a province (null for Central Hospitals that report directly to MoHCC).
     */
    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    /**
     * A facility may be in a district (null for Central/Provincial).
     */
    public function district()
    {
        return $this->belongsTo(District::class);
    }

    /**
     * A facility may have a parent facility (e.g., a clinic under a district hospital).
     */
    public function parentFacility()
    {
        return $this->belongsTo(Facility::class, 'parent_facility_id');
    }

    /**
     * A facility may have child facilities (e.g., clinics attached to a hospital).
     */
    public function childFacilities()
    {
        return $this->hasMany(Facility::class, 'parent_facility_id');
    }

    /**
     * A facility has many users (employees working there).
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * A facility has many incidents reported at it.
     */
    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    /**
     * A facility has many hazards logged in its register.
     */
    public function hazardRegisters()
    {
        return $this->hasMany(HazardRegister::class);
    }

    /**
     * A facility has many department supervisors (who supervise specific departments in this facility).
     */
    public function departmentSupervisors()
    {
        return $this->hasMany(DepartmentSupervisor::class);
    }
}