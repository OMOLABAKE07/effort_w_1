<?php

namespace App\Tenant\Admission;
use App\Tenant\Programme;
use Illuminate\Database\Eloquent\Model;


class Admission extends Model
{
    protected $table = "adm_admissions";

    protected $fillable = [
        'programme_id', 'session_id', 'curriculum_id', 'status', 'sub_school_id'
    ];

    public function admission_batches()
    {
        return $this->hasMany(AdmissionBatch::class, 'admission_id', 'id');
    }

    public function programmes()
    {
        return $this->hasMany(Programme::class, 'id', 'programme_id');
    }
}
