<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class ProgrammeSubject extends Model
{
    protected $table = "programme_subject";
    protected $fillable = [
        'programme_id', 'subject_id', 'status', 'created_at', 'updated_at','unit','pass_mark'
    ];
    public function subject_detail()
    {
        return $this->belongsTo(Subject::class);
    }
}
