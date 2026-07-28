<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Designation extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'hierarchy_level',
        'is_supervisor',
    ];

    /**
     * A designation (e.g., Matron) can supervise multiple departments.
     */
    public function departments()
    {
        return $this->belongsToMany(Department::class)
                    ->withTimestamps();
    }

    /**
     * A designation is held by many users.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * A designation appears in many escalation rules as the target.
     */
    public function escalationRules()
    {
        return $this->hasMany(EscalationRule::class);
    }
}