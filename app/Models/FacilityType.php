<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacilityType extends Model
{
    /**
     * Each facility type (Central, Provincial, District, etc.) has many facilities.
     */
    public function facilities()
    {
        return $this->hasMany(Facility::class);
    }

    /**
     * A facility type has many escalation rules defining who gets incidents at each level.
     */
    public function escalationRules()
    {
        return $this->hasMany(EscalationRule::class);
    }
}