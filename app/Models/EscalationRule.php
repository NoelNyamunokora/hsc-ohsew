<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EscalationRule extends Model
{
    protected $table = 'escalation_rules';

    /**
     * Rule belongs to a facility type.
     */
    public function facilityType()
    {
        return $this->belongsTo(FacilityType::class);
    }

    /**
     * Rule targets a specific designation (who receives the escalation).
     */
    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }
}