<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class Curriculum extends Model
{
    protected $table = "curriculums";
    protected $guarded = [];

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function subSchool()
    {
        return $this->belongsTo(SubSchool::class);
    }
}
