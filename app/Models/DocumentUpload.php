<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentUpload extends Model
{
    /**
     * The polymorphic relationship to the parent model (incident, medical_assessment, etc.).
     */
    public function documentable()
    {
        return $this->morphTo();
    }

    /**
     * User who uploaded the document.
     */
    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by_user_id');
    }
}