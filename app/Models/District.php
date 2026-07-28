<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    protected $fillable = ['name', 'province_id'];
    
    /**
     * A district belongs to a province.
     * Example: Chiredzi District belongs to Masvingo Province.
     */
    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    /**
     * A district has many facilities (district hospitals, clinics, etc.).
     */
    public function facilities()
    {
        return $this->hasMany(Facility::class);
    }
}