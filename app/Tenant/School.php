<?php

namespace App\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Traits\LogsActivity;

class School extends Model
{
    // protected $guarded = [];

    protected $fillable = [
        'sch_name', 'sch_title',
        'sch_email', 'sch_phone',
        'sch_address', 'sch_type',
        'image', 'lga_id ',
        'country',
        'incorp',
    ];



    public function lgas()
    {
        return $this->hasOne(StateLga::class, 'id', 'lga_id');
    }

    public function subSchools()
    {
        return $this->hasMany(SubSchool::class);
    }
}
