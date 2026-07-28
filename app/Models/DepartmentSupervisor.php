<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DepartmentSupervisor extends Model
{
    protected $fillable = [
        'facility_id',
        'department_id',
        'supervisor_user_id',
        'assigned_at',
        'removed_at',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'removed_at' => 'datetime',
    ];

    // Relationships
    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_user_id');
    }

    // Scope: for a specific facility and department
    public function scopeForFacilityAndDepartment($query, $facilityId, $departmentId)
    {
        return $query->where('facility_id', $facilityId)
                     ->where('department_id', $departmentId);
    }
}
