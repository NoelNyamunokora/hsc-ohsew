<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    /**
     * A department has many users assigned to it.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * A department can have many supervisor designations (via pivot).
     * Example: Nursing department can have Matron, Sister-in-Charge as valid supervisors.
     */
    public function designations()
    {
        return $this->belongsToMany(Designation::class)
                    ->withTimestamps();
    }

    /**
     * A department has many incidents reported under it.
     */
    public function incidents()
    {
        return $this->hasMany(Incident::class);
    }

    /**
     * A department has many supervisors assigned to it across different facilities.
     */
    public function supervisors()
    {
        return $this->hasMany(DepartmentSupervisor::class);
    }
}