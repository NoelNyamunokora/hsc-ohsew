<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HazardRegister extends Model
{
    use SoftDeletes;

    protected $table = 'hazard_register';

    /**
     * Hazard belongs to a facility.
     */
    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * Hazard was reported by a user (optional for anonymous).
     */
    public function reportedBy()
    {
        return $this->belongsTo(User::class, 'reported_by_user_id');
    }
}