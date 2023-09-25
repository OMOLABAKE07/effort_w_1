<?php

namespace App\Tenant\Admission;

use Illuminate\Database\Eloquent\Model;

class AdmissionBatch extends Model
{
    protected $table = "adm_admission_batches";

    protected $fillable = [
        'admission_id', 'batchname', 'use_assessment', 'require_payment',
        'assessment_passmark', 'status', 'penalty_fee', 'admission_instruction',
        'admission_letter', 'assessment_id'
    ];
    public function admission()
    {
        return $this->belongsTo(Admission::class);
    }
}
