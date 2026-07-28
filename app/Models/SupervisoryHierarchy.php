<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupervisoryHierarchy extends Model
{
    protected $fillable = [
        'designation_id',
        'superior_designation_id',
        'department_id',
    ];

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function superiorDesignation()
    {
        return $this->belongsTo(Designation::class, 'superior_designation_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}