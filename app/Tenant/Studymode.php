<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;

class Studymode extends Model
{
    protected $guarded = [];
    protected $fillable = [
        'studymode_name', 'status'
    ];
    public function student()
    {
        return $this->hasMany(Student::class);
    }

}
