<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $fillable = ['name', 'code'];
    
    protected $attributes = [
        'code' => null,
    ];

    /**
     * A province has many districts.
     * Example: Harare Province has Harare District and Chitungwiza District.
     */
    public function districts()
    {
        return $this->hasMany(District::class);
    }

    /**
     * A province has many facilities directly (e.g., provincial hospitals).
     */
    public function facilities()
    {
        return $this->hasMany(Facility::class);
    }
}